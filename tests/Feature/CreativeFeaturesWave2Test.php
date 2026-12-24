<?php

namespace Tests\Feature;

use App\Livewire\BundlePurchase;
use App\Livewire\FollowStoreButton;
use App\Livewire\LuckyWheel;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Models\WheelSpin;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CreativeFeaturesWave2Test extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected Seller $seller;

    protected Product $product1;

    protected Product $product2;

    protected ProductVariant $variant1;

    protected ProductVariant $variant2;

    protected Address $address;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'seller']);

        $this->customer = User::factory()->create(['email' => 'wave2@alsepete.com']);
        $this->customer->assignRole('customer');

        $sellerUser = User::factory()->create();
        $sellerUser->assignRole('seller');
        $this->seller = Seller::create([
            'user_id' => $sellerUser->id,
            'store_name' => 'TeknoMarket',
            'slug' => 'teknomarket',
            'tax_number' => '1234567890',
            'iban' => 'TR120006100511123456789012',
            'status' => 'onayli',
        ]);

        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik', 'commission_rate' => 10]);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->product1 = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'AirPods Pro',
            'slug' => 'airpods-pro',
            'status' => 'aktif',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product1->id,
            'sku' => 'APP-1',
            'price' => 5000,
            'stock' => 10,
        ]);

        $this->product2 = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'MagSafe Şarj',
            'slug' => 'magsafe-sarj',
            'status' => 'aktif',
        ]);

        $this->variant2 = ProductVariant::create([
            'product_id' => $this->product2->id,
            'sku' => 'MS-1',
            'price' => 1500,
            'stock' => 10,
        ]);

        $this->address = Address::create([
            'user_id' => $this->customer->id,
            'title' => 'Ev',
            'city' => 'İstanbul',
            'district' => 'Kadıköy',
            'full_address' => 'Moda Cad. No:1',
            'is_default' => true,
        ]);
    }

    public function test_gunluk_sans_carki_odul_verir_ve_gunde_bir_kez_calisir(): void
    {
        $this->actingAs($this->customer);

        Livewire::test(LuckyWheel::class)
            ->call('openModal')
            ->assertSet('alreadySpunToday', false)
            ->call('spin')
            ->assertSet('alreadySpunToday', true);

        $spin = WheelSpin::where('user_id', $this->customer->id)->first();
        $this->assertNotNull($spin);

        if ($spin->prize_type === 'coupon') {
            $this->assertTrue(Coupon::where('code', $spin->coupon_code)->exists());
        } else {
            $this->assertGreaterThan(0, (float) $this->customer->fresh()->loyalty_points);
        }

        // Aynı gün ikinci çevirme yeni kayıt oluşturmaz
        Livewire::test(LuckyWheel::class)
            ->call('openModal')
            ->call('spin');

        $this->assertEquals(1, WheelSpin::where('user_id', $this->customer->id)->count());

        // Kupon ödülü yolunu da kesin olarak doğrula
        $couponUser = User::factory()->create(['email' => 'kupon-cark@alsepete.com']);
        $couponUser->assignRole('customer');
        $this->actingAs($couponUser);

        Livewire::test(LuckyWheel::class)
            ->set('prizes', [
                ['label' => '%15 İndirim Kuponu', 'title' => '%15', 'sub' => 'KUPON', 'type' => 'coupon', 'value' => 15, 'from' => '#4f46e5', 'to' => '#312e81'],
            ])
            ->call('openModal')
            ->call('spin')
            ->assertSet('alreadySpunToday', true);

        $couponSpin = WheelSpin::where('user_id', $couponUser->id)->firstOrFail();
        $coupon = Coupon::where('code', $couponSpin->coupon_code)->firstOrFail();
        $this->assertEquals('yuzde', $coupon->type);
        $this->assertTrue($coupon->isValid(250.00));
    }

    public function test_hediye_paketi_notu_ve_fiyatsiz_pdf_hediye_fisi(): void
    {
        Mail::fake();

        $cart = Cart::create(['user_id' => $this->customer->id]);
        $cart->items()->create(['variant_id' => $this->variant1->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrderFromCart(
            $this->customer,
            $this->address->id,
            ['success' => true, 'transaction_id' => 'TX-GIFT-1', 'raw_response' => []],
            'idem-gift-1',
            false,
            [
                'is_gift' => true,
                'gift_note' => 'Mutlu yıllar dostum!',
                'hide_prices_on_invoice' => true,
            ]
        );

        $this->assertTrue($order->is_gift);
        $this->assertTrue($order->hide_prices_on_invoice);
        $this->assertEquals('Mutlu yıllar dostum!', $order->gift_note);

        // Sipariş detayında hediye notu görünür
        $this->actingAs($this->customer)
            ->get(route('orders.show', $order->order_number))
            ->assertStatus(200)
            ->assertSee('Hediye Paketi Siparişi')
            ->assertSee('Mutlu yıllar dostum!');

        // PDF faturası fiyatsız hediye fişi olarak üretilir
        $pdf = $this->actingAs($this->customer)
            ->get(route('orders.invoice', $order->order_number))
            ->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
    }

    public function test_ai_yorum_ozeti_urun_detayinda_gorunur(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-REV-SUM',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 5000,
            'discount' => 0,
            'shipping' => 0,
            'total' => 5000,
            'payment_status' => 'odendi',
        ]);
        $sub = SubOrder::create(['order_id' => $order->id, 'seller_id' => $this->seller->id, 'status' => 'teslim_edildi', 'commission_amount' => 500]);
        $item = OrderItem::create(['sub_order_id' => $sub->id, 'variant_id' => $this->variant1->id, 'product_name' => 'AirPods Pro', 'price' => 5000, 'quantity' => 1]);

        Review::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product1->id,
            'order_item_id' => $item->id,
            'rating' => 5,
            'comment' => 'Kargo çok hızlı geldi, malzeme kalitesi harika ve fiyatı uygun!',
            'is_approved' => true,
        ]);

        $this->get(route('products.show', $this->product1->slug))
            ->assertStatus(200)
            ->assertSee('Alıcılar Ne Diyor? (AI Yorum Özeti)')
            ->assertSee('%100 Olumlu')
            ->assertSee('Hızlı Kargo & Teslimat');
    }

    public function test_birlikte_al_paket_sepet_tek_tikla_ekler(): void
    {
        $this->actingAs($this->customer);

        Livewire::test(BundlePurchase::class, [
            'product' => $this->product1,
            'relatedProducts' => collect([$this->product2]),
        ])
            ->call('addBundleToCart')
            ->assertSet('addedBundle', true)
            ->assertDispatched('cart-updated');

        $cart = Cart::where('user_id', $this->customer->id)->first();
        $this->assertNotNull($cart);
        $this->assertEquals(2, $cart->items()->count());
    }

    public function test_gorsel_siparis_takip_giris_yapmadan_sorgulanabilir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-TRACK-777',
            'address' => ['title' => 'Ev', 'city' => 'Ankara', 'district' => 'Çankaya', 'full_address' => 'Kızılay'],
            'subtotal' => 5000,
            'discount' => 0,
            'shipping' => 0,
            'total' => 5000,
            'payment_status' => 'odendi',
        ]);
        SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'status' => 'kargoya_verildi',
            'cargo_company' => 'Yurtiçi Kargo',
            'tracking_number' => 'YK777888999',
            'commission_amount' => 500,
        ]);

        $this->get(route('orders.track', ['order_number' => 'ORD-TRACK-777', 'email' => 'wave2@alsepete.com']))
            ->assertStatus(200)
            ->assertSee('ORD-TRACK-777')
            ->assertSee('Yurtiçi Kargo')
            ->assertSee('YK777888999');

        $this->get(route('orders.track', ['order_number' => 'ORD-TRACK-777', 'email' => 'yanlis@eposta.com']))
            ->assertStatus(200)
            ->assertSee('Sipariş bulunamadı');
    }

    public function test_magaza_takip_et_ve_satici_performans_karnesi(): void
    {
        $this->actingAs($this->customer);

        Livewire::test(FollowStoreButton::class, ['sellerId' => $this->seller->id])
            ->assertSet('isFollowing', false)
            ->assertSet('followersCount', 0)
            ->call('toggle')
            ->assertSet('isFollowing', true)
            ->assertSet('followersCount', 1);

        $this->get(route('stores.show', $this->seller->slug))
            ->assertStatus(200)
            ->assertSee('Mağaza Puanı')
            ->assertSee('Başarılı Teslimat')
            ->assertSee('Takipçi Sayısı');
    }
}
