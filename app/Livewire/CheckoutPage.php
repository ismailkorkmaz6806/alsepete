<?php

namespace App\Livewire;

use App\Exceptions\InsufficientStockException;
use App\Models\Cart;
use App\Services\CartService;
use App\Services\InstallmentService;
use App\Services\IyzicoPaymentService;
use App\Services\LocationService;
use App\Services\OrderService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Ödeme ve Sipariş - AlSepete')]
class CheckoutPage extends Component
{
    public ?int $selectedAddressId = null;

    public bool $agreementAccepted = false;

    // Kredi kartı form alanları
    public string $cardHolderName = '';

    public string $cardNumber = '';

    public string $expireMonth = '';

    public string $expireYear = '';

    public string $cvv = '';

    public int $selectedInstallment = 1;

    // 3D Secure Modal
    public bool $show3DModal = false;

    public string $otpCode = '';

    public float $pendingAmount = 0.0;

    public ?string $pendingTransactionId = null;

    // Mesafeli Satış Sözleşmesi Modalı
    public bool $showContractModal = false;

    // Yeni Adres Modalı
    public bool $showAddressModal = false;

    public string $newTitle = '';

    public string $newCity = '';

    public string $newDistrict = '';

    public string $newFullAddress = '';

    public array $districts = [];

    // Idempotency
    public string $idempotencyKey = '';

    public ?string $errorMessage = null;

    // AlSepete Puan (Cüzdan) kullanımı
    public bool $usePoints = false;

    // Hediye Paketi & Fiyatsız Fatura
    public bool $isGift = false;

    public string $giftNote = '';

    public bool $hidePricesOnInvoice = false;

    public function mount(CartService $cartService): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        $user = Auth::user();
        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cartData = $cartService->getCartData($userCart);

        if (empty($cartData['groups']) || $cartData['count'] === 0) {
            $this->redirect(route('cart.index'));

            return;
        }

        // Kullanıcının varsayılan adresini seç
        $defaultAddress = $user->addresses()->where('is_default', true)->first()
            ?? $user->addresses()->first();

        if ($defaultAddress) {
            $this->selectedAddressId = $defaultAddress->id;
        }

        $this->idempotencyKey = (string) Str::uuid();
    }

    public function updatedNewCity(string $city, LocationService $locationService): void
    {
        $this->districts = $locationService->getDistricts($city);
        $this->newDistrict = '';
    }

    public function saveNewAddress(): void
    {
        $this->validate([
            'newTitle' => 'required|string|max:50',
            'newCity' => 'required|string',
            'newDistrict' => 'required|string',
            'newFullAddress' => 'required|string|min:10|max:500',
        ], [
            'newTitle.required' => 'Adres başlığı zorunludur.',
            'newCity.required' => 'Lütfen il seçiniz.',
            'newDistrict.required' => 'Lütfen ilçe seçiniz.',
            'newFullAddress.required' => 'Açık adres zorunludur.',
            'newFullAddress.min' => 'Açık adres en az 10 karakter olmalıdır.',
        ]);

        $address = Auth::user()->addresses()->create([
            'title' => $this->newTitle,
            'city' => $this->newCity,
            'district' => $this->newDistrict,
            'full_address' => $this->newFullAddress,
            'is_default' => Auth::user()->addresses()->count() === 0,
        ]);

        $this->selectedAddressId = $address->id;
        $this->showAddressModal = false;
        $this->reset(['newTitle', 'newCity', 'newDistrict', 'newFullAddress', 'districts']);
    }

    /**
     * Demo Test Kartı Doldurma Kolaylığı
     */
    public function fillTestCard(string $type): void
    {
        $this->cardHolderName = Auth::user()->name;
        $this->expireMonth = '12';
        $this->expireYear = (string) ((int) date('y') + 3);
        $this->cvv = '321';

        if ($type === 'success') {
            $this->cardNumber = '5890 0400 0000 0001';
        } elseif ($type === 'fail') {
            $this->cardNumber = '5890 0400 0000 0002';
        } elseif ($type === '3d') {
            $this->cardNumber = '5890 0400 0000 0003';
        }
    }

    public function submitOrder(
        CartService $cartService,
        OrderService $orderService,
        IyzicoPaymentService $iyzico
    ) {
        $this->errorMessage = null;

        $this->validate([
            'selectedAddressId' => 'required|exists:addresses,id',
            'agreementAccepted' => 'accepted',
            'cardHolderName' => 'required|string|min:3',
            'cardNumber' => 'required|string|min:15',
            'expireMonth' => 'required|numeric|between:1,12',
            'expireYear' => 'required|numeric',
            'cvv' => 'required|numeric|digits_between:3,4',
        ], [
            'selectedAddressId.required' => 'Lütfen bir teslimat adresi seçiniz.',
            'selectedAddressId.exists' => 'Seçilen teslimat adresi geçerli değil.',
            'agreementAccepted.accepted' => 'Devam etmek için Mesafeli Satış Sözleşmesi\'ni onaylamalısınız.',
            'cardHolderName.required' => 'Kart üzerindeki isim zorunludur.',
            'cardNumber.required' => 'Kart numarası zorunludur.',
            'expireMonth.required' => 'Son kullanma ayı zorunludur.',
            'expireYear.required' => 'Son kullanma yılı zorunludur.',
            'cvv.required' => 'CVV güvenlik kodu zorunludur.',
        ]);

        $userCart = Cart::where('user_id', Auth::id())->first();
        $cartData = $cartService->getCartData($userCart);
        $grandTotal = (float) $cartData['totals']['grand_total'];
        $availablePoints = (float) (Auth::user()->loyalty_points ?? 0);
        $pointsDiscount = $this->usePoints ? round(min($availablePoints, $grandTotal), 2) : 0.00;
        $totalAmount = max(0.00, round($grandTotal - $pointsDiscount, 2));

        $paymentResult = $iyzico->processPayment([
            'card_holder_name' => $this->cardHolderName,
            'card_number' => $this->cardNumber,
            'expire_month' => $this->expireMonth,
            'expire_year' => $this->expireYear,
            'cvv' => $this->cvv,
            'installment' => $this->selectedInstallment,
        ], $totalAmount, [
            'basket_id' => 'BSK-'.$userCart->id,
        ]);

        // 3D Secure Gerekiyorsa Modalı Aç
        if ($paymentResult['requires_3d']) {
            $this->pendingAmount = $totalAmount;
            $this->pendingTransactionId = $paymentResult['transaction_id'];
            $this->otpCode = '123456'; // Kolay test için doldur
            $this->show3DModal = true;

            return;
        }

        // Ödeme Başarısız ise
        if (! $paymentResult['success']) {
            $this->errorMessage = $paymentResult['message'];

            return;
        }

        // Ödeme Başarılı -> DB Transaction ile Siparişi Oluştur
        try {
            $order = $orderService->createOrderFromCart(
                Auth::user(),
                $this->selectedAddressId,
                $paymentResult,
                $this->idempotencyKey,
                $this->usePoints,
                [
                    'is_gift' => $this->isGift,
                    'gift_note' => $this->giftNote,
                    'hide_prices_on_invoice' => $this->hidePricesOnInvoice,
                ]
            );

            session()->flash('success', __('Siparişiniz başarıyla alındı! Numara: :num', ['num' => $order->order_number]));

            return $this->redirect(route('orders.show', $order->order_number));
        } catch (InsufficientStockException $e) {
            $this->errorMessage = $e->getMessage();
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirm3DSecure(
        OrderService $orderService,
        IyzicoPaymentService $iyzico
    ) {
        $verify = $iyzico->verify3DSecure($this->otpCode, $this->pendingAmount);

        if (! $verify['success']) {
            $this->errorMessage = $verify['message'];

            return;
        }

        $this->show3DModal = false;

        try {
            $order = $orderService->createOrderFromCart(
                Auth::user(),
                $this->selectedAddressId,
                $verify,
                $this->idempotencyKey,
                $this->usePoints,
                [
                    'is_gift' => $this->isGift,
                    'gift_note' => $this->giftNote,
                    'hide_prices_on_invoice' => $this->hidePricesOnInvoice,
                ]
            );

            session()->flash('success', __('3D Secure doğrulamasıyla siparişiniz başarıyla alındı! Numara: :num', ['num' => $order->order_number]));

            return $this->redirect(route('orders.show', $order->order_number));
        } catch (InsufficientStockException $e) {
            $this->errorMessage = $e->getMessage();
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(CartService $cartService, InstallmentService $installmentService, LocationService $locationService)
    {
        $user = Auth::user();
        $userCart = Cart::where('user_id', $user->id)->first();
        $cartData = $cartService->getCartData($userCart);
        $addresses = $user->addresses()->latest()->get();
        $provinces = $locationService->getProvinces();

        $grandTotal = (float) $cartData['totals']['grand_total'];
        $availablePoints = (float) ($user->loyalty_points ?? 0);
        $pointsDiscount = $this->usePoints ? round(min($availablePoints, $grandTotal), 2) : 0.00;
        $payableTotal = max(0.00, round($grandTotal - $pointsDiscount, 2));
        $estimatedEarnedPoints = round($payableTotal * 0.02, 2);

        $installmentPlans = $installmentService->getInstallmentPlans($payableTotal);

        return view('livewire.checkout-page', compact(
            'cartData',
            'addresses',
            'provinces',
            'installmentPlans',
            'availablePoints',
            'pointsDiscount',
            'payableTotal',
            'estimatedEarnedPoints'
        ));
    }
}
