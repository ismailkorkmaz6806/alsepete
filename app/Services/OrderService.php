<?php

namespace App\Services;

use App\Events\NewSubOrderReceived;
use App\Exceptions\InsufficientStockException;
use App\Jobs\SendOrderConfirmationEmail;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PointTransaction;
use App\Models\ProductVariant;
use App\Models\SubOrder;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        protected CartService $cartService,
        protected CouponService $couponService
    ) {}

    /**
     * Sepetteki ürünlerden tek bir DB Transaction içinde çok satıcılı sipariş oluşturur.
     *
     * @param  User  $user  Siparişi veren müşteri
     * @param  int  $addressId  Teslimat adresi ID'si
     * @param  array  $paymentResult  İyzico ödeme sonucu
     * @param  string|null  $idempotencyKey  Çift sipariş engelleme anahtarı
     *
     * @throws InsufficientStockException|Exception
     */
    public function createOrderFromCart(
        User $user,
        int $addressId,
        array $paymentResult,
        ?string $idempotencyKey = null,
        bool $usePoints = false,
        array $giftOptions = []
    ): Order {
        // Idempotency kontrolü: Aynı anahtarla daha önce sipariş oluşturulmuş mu?
        if ($idempotencyKey && Cache::has('order_lock_'.$idempotencyKey)) {
            $existingOrderId = Cache::get('order_lock_'.$idempotencyKey);
            $existingOrder = Order::find($existingOrderId);
            if ($existingOrder) {
                return $existingOrder;
            }
            throw new Exception(__('Bu sipariş işlemi zaten işleme alındı.'));
        }

        // Teslimat adresi kontrolü ve snapshot kopyası
        $address = $user->addresses()->where('id', $addressId)->first();
        if (! $address) {
            throw new Exception(__('Geçerli bir teslimat adresi seçilmelidir.'));
        }

        $addressSnapshot = [
            'title' => $address->title,
            'city' => $address->city,
            'district' => $address->district,
            'full_address' => $address->full_address,
            'recipient_name' => $user->name,
        ];

        // Sepet verilerini al
        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cartData = $this->cartService->getCartData($userCart);

        if (empty($cartData['groups']) || $cartData['count'] === 0) {
            throw new Exception(__('Sepetinizde ürün bulunmamaktadır.'));
        }

        return DB::transaction(function () use ($user, $userCart, $addressSnapshot, $cartData, $paymentResult, $idempotencyKey, $usePoints, $giftOptions) {
            // 1. Sepetteki tüm varyant ID'lerini topla ve lockForUpdate ile kilitle (Yarış koşulu koruması)
            $variantIds = [];
            foreach ($cartData['groups'] as $group) {
                foreach ($group['items'] as $item) {
                    $variantIds[] = $item->variant_id;
                }
            }

            $lockedVariants = ProductVariant::with(['product.category'])
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 2. Stok yeterlilik kontrolü
            foreach ($cartData['groups'] as $group) {
                foreach ($group['items'] as $item) {
                    $variant = $lockedVariants->get($item->variant_id);
                    if (! $variant || $variant->stock < $item->quantity) {
                        $prodTitle = $variant && $variant->product ? $variant->product->name : __('Ürün');
                        $currentStock = $variant ? $variant->stock : 0;
                        throw new InsufficientStockException(
                            __("Yetersiz stok: ':product' için talep edilen adet (:qty) mevcut stoğu (:stock) aşıyor.", [
                                'product' => $prodTitle,
                                'qty' => $item->quantity,
                                'stock' => $currentStock,
                            ])
                        );
                    }
                }
            }

            // 3. Benzersiz sipariş numarası üret (ORD-YYYYMMDD-XXXXXX)
            $orderNumber = 'ORD-'.date('Ymd').'-'.strtoupper(Str::random(6));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = 'ORD-'.date('Ymd').'-'.strtoupper(Str::random(6));
            }

            // 4. AlSepete Puan kullanımı & kazanımı hesapla
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();
            $grandTotal = (float) $cartData['totals']['grand_total'];
            $pointsUsed = 0.00;

            if ($usePoints && $lockedUser && (float) $lockedUser->loyalty_points > 0) {
                $pointsUsed = round(min((float) $lockedUser->loyalty_points, $grandTotal), 2);
            }

            $finalTotal = max(0.00, round($grandTotal - $pointsUsed, 2));
            $pointsEarned = round($finalTotal * 0.02, 2);

            // Ana Sipariş (orders) kaydını oluştur
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'address' => $addressSnapshot,
                'subtotal' => $cartData['totals']['subtotal'],
                'discount' => $cartData['totals']['discount'],
                'points_used' => $pointsUsed,
                'shipping' => $cartData['totals']['total_shipping'],
                'total' => $finalTotal,
                'points_earned' => $pointsEarned,
                'payment_status' => 'odendi',
                'is_gift' => (bool) ($giftOptions['is_gift'] ?? false),
                'gift_note' => ! empty($giftOptions['is_gift']) ? ($giftOptions['gift_note'] ?? null) : null,
                'hide_prices_on_invoice' => ! empty($giftOptions['is_gift']) && (bool) ($giftOptions['hide_prices_on_invoice'] ?? false),
            ]);

            if ($lockedUser && $pointsUsed > 0) {
                $lockedUser->decrement('loyalty_points', $pointsUsed);
                PointTransaction::create([
                    'user_id' => $lockedUser->id,
                    'order_id' => $order->id,
                    'type' => 'spent',
                    'amount' => $pointsUsed,
                    'description' => "{$orderNumber} numaralı siparişte AlSepete Puan kullanıldı.",
                ]);
            }

            if ($lockedUser && $pointsEarned > 0) {
                $lockedUser->increment('loyalty_points', $pointsEarned);
                PointTransaction::create([
                    'user_id' => $lockedUser->id,
                    'order_id' => $order->id,
                    'type' => 'earned',
                    'amount' => $pointsEarned,
                    'description' => "{$orderNumber} numaralı siparişten %2 AlSepete Puan kazanıldı.",
                ]);
            }

            // 5. Her satıcı için bir Alt Sipariş (sub_orders) ve Sipariş Kalemleri (order_items) oluştur
            foreach ($cartData['groups'] as $group) {
                $sellerId = $group['seller']['id'];

                // Kategori bazlı komisyon hesaplama (CommissionService)
                $commissionService = app(CommissionService::class);
                $commissionAmount = 0.00;
                foreach ($group['items'] as $item) {
                    $variant = $lockedVariants->get($item->variant_id);
                    $itemPrice = (float) ($variant->final_price ?? $variant->price);
                    $calc = $commissionService->calculateLine(
                        $itemPrice,
                        (int) $item->quantity,
                        $variant->product?->category,
                        $variant->product?->seller
                    );
                    $commissionAmount = round($commissionAmount + $calc['commission_amount'], 2);
                }

                $subOrder = SubOrder::create([
                    'order_id' => $order->id,
                    'seller_id' => $sellerId,
                    'status' => 'onay_bekliyor',
                    'commission_amount' => $commissionAmount,
                ]);

                // Order items oluştur ve stok düş
                foreach ($group['items'] as $item) {
                    $variant = $lockedVariants->get($item->variant_id);
                    $itemPrice = (float) ($variant->final_price ?? $variant->price);
                    $productName = $variant->product->name ?? __('Ürün');

                    $attributes = array_filter([$variant->color, $variant->size]);
                    if (! empty($attributes)) {
                        $productName .= ' ('.implode(', ', $attributes).')';
                    }

                    OrderItem::create([
                        'sub_order_id' => $subOrder->id,
                        'variant_id' => $variant->id,
                        'product_name' => $productName,
                        'price' => $itemPrice,
                        'quantity' => $item->quantity,
                    ]);

                    // Stoğu güvenle düş
                    $variant->decrement('stock', $item->quantity);
                }
            }

            // 6. Kupon kullanıldıysa işaretle ve oturumdan temizle
            if (! empty($cartData['totals']['coupon'])) {
                $this->couponService->markAsUsed($cartData['totals']['coupon']->code);
            }

            // 7. Sepeti tamamen boşalt
            $userCart->items()->delete();

            // 8. Ödeme kaydını oluştur
            Payment::create([
                'order_id' => $order->id,
                'provider' => 'iyzico',
                'transaction_id' => $paymentResult['transaction_id'] ?? ('IYZI-'.Str::random(12)),
                'amount' => $order->total,
                'status' => 'success',
                'raw_response' => $paymentResult['raw_response'] ?? [],
            ]);

            // 9. Idempotency kilidini kaydet
            if ($idempotencyKey) {
                Cache::put('order_lock_'.$idempotencyKey, $order->id, now()->addMinutes(15));
            }

            // 10. Sipariş onay e-postasını kuyruğa at
            SendOrderConfirmationEmail::dispatch($order->id);

            // 11. Satıcılara canlı yeni sipariş bildirimi yayınla (Transaction commit sonrası)
            $order->load('subOrders');
            DB::afterCommit(function () use ($order) {
                foreach ($order->subOrders as $subOrder) {
                    event(new NewSubOrderReceived($subOrder));
                }
            });

            return $order;
        });
    }
}
