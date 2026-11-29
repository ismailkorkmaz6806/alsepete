<?php

namespace Tests\Feature;

use App\Exceptions\InsufficientStockException;
use App\Jobs\SendOrderConfirmationEmail;
use App\Livewire\CheckoutPage;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Services\CartService;
use App\Services\IyzicoPaymentService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Hafta6FeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected User $otherCustomer;

    protected Address $address;

    protected Seller $seller1;

    protected Seller $seller2;

    protected Product $product1;

    protected Product $product2;

    protected ProductVariant $variant1;

    protected ProductVariant $variant2;

    protected CartService $cartService;

    protected OrderService $orderService;

    protected IyzicoPaymentService $iyzico;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);

        $this->cartService = app(CartService::class);
        $this->orderService = app(OrderService::class);
        $this->iyzico = app(IyzicoPaymentService::class);

        // Müşteri
        $this->customer = User::factory()->create(['name' => 'Test Alıcı', 'email' => 'alici@test.com']);
        $this->customer->assignRole('customer');

        // İkinci müşteri
        $this->otherCustomer = User::factory()->create(['name' => 'Diğer Alıcı', 'email' => 'diger@test.com']);
        $this->otherCustomer->assignRole('customer');

        // Teslimat Adresi
        $this->address = Address::create([
            'user_id' => $this->customer->id,
            'title' => 'Evim',
            'city' => 'İstanbul',
            'district' => 'Kadıköy',
            'full_address' => 'Moda Caddesi No: 42 Daire: 5',
            'is_default' => true,
        ]);

        // Satıcı 1
        $sellerUser1 = User::factory()->create();
        $this->seller1 = Seller::create([
            'user_id' => $sellerUser1->id,
            'store_name' => 'Teknoloji Dünyası',
            'slug' => 'teknoloji-dunyasi',
            'tax_number' => '1234567890',
            'iban' => 'TR123456789012345678901234',
            'status' => 'onayli',
        ]);

        // Satıcı 2
        $sellerUser2 = User::factory()->create();
        $this->seller2 = Seller::create([
            'user_id' => $sellerUser2->id,
            'store_name' => 'Moda Butik',
            'slug' => 'moda-butik',
            'tax_number' => '9876543210',
            'iban' => 'TR987654321098765432109876',
            'status' => 'onayli',
        ]);

        $category = Category::create([
            'name' => 'Genel Kategori',
            'slug' => 'genel-kategori',
            'commission_rate' => 12.00,
        ]);

        $brand = Brand::create([
            'name' => 'Örnek Marka',
            'slug' => 'ornek-marka',
        ]);

        // Satıcı 1'in Ürünü
        $this->product1 = Product::create([
            'seller_id' => $this->seller1->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Kablosuz Kulaklık',
            'slug' => 'kablosuz-kulaklik',
            'status' => 'aktif',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product1->id,
            'sku' => 'SKU-KULAKLIK-1',
            'price' => 500.00,
            'stock' => 10,
        ]);

        // Satıcı 2'nin Ürünü
        $this->product2 = Product::create([
            'seller_id' => $this->seller2->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Deri Ceket',
            'slug' => 'deri-ceket',
            'status' => 'aktif',
        ]);

        $this->variant2 = ProductVariant::create([
            'product_id' => $this->product2->id,
            'sku' => 'SKU-CEKET-1',
            'price' => 1500.00,
            'stock' => 10,
        ]);
    }

    /**
     * Hafta 6 Kabul Kriteri 1:
     * 2 farklı satıcıdan ürün içeren bir sepet ödenince 1 sipariş ve 2 alt sipariş oluşur.
     */
    public function test_kabul_kriteri_1_iki_farkli_saticidan_bir_siparis_ve_iki_alt_siparis_olusur(): void
    {
        Queue::fake();

        // 1. Müşterinin sepetine 2 farklı satıcıdan ürün ekle
        $cart = Cart::create(['user_id' => $this->customer->id]);
        $this->cartService->addItem($this->variant1->id, 1, $cart); // Satıcı 1 (Teknoloji)
        $this->cartService->addItem($this->variant2->id, 1, $cart); // Satıcı 2 (Moda)

        $paymentResult = [
            'success' => true,
            'transaction_id' => 'IYZI-TEST-12345',
            'raw_response' => ['status' => 'success'],
        ];

        // 2. Siparişi oluştur
        $order = $this->orderService->createOrderFromCart(
            $this->customer,
            $this->address->id,
            $paymentResult
        );

        // 3. Doğrulamalar:
        // 1 ana sipariş kaydı oluşmalı
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $this->customer->id,
            'order_number' => $order->order_number,
            'payment_status' => 'odendi',
        ]);

        // Tam olarak 2 adet alt sipariş oluşmalı
        $this->assertEquals(2, $order->subOrders()->count());
        $this->assertDatabaseHas('sub_orders', [
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => 'onay_bekliyor',
        ]);
        $this->assertDatabaseHas('sub_orders', [
            'order_id' => $order->id,
            'seller_id' => $this->seller2->id,
            'status' => 'onay_bekliyor',
        ]);

        // Her alt siparişin sipariş kalemi ve snapshot adı olmalı
        $subOrder1 = $order->subOrders()->where('seller_id', $this->seller1->id)->first();
        $this->assertCount(1, $subOrder1->items);
        $this->assertEquals('Kablosuz Kulaklık', $subOrder1->items->first()->product_name);
        $this->assertEquals('500.00', $subOrder1->items->first()->price);

        $subOrder2 = $order->subOrders()->where('seller_id', $this->seller2->id)->first();
        $this->assertCount(1, $subOrder2->items);
        $this->assertEquals('Deri Ceket', $subOrder2->items->first()->product_name);
        $this->assertEquals('1500.00', $subOrder2->items->first()->price);

        // Stoklar güvenle 1'er adet düşmeli
        $this->assertEquals(9, $this->variant1->fresh()->stock);
        $this->assertEquals(9, $this->variant2->fresh()->stock);

        // Sepet tamamen boşalmış olmalı
        $this->assertEquals(0, $cart->items()->count());

        // Sipariş onay e-postası kuyruğa atılmış olmalı
        Queue::assertPushed(SendOrderConfirmationEmail::class, function ($job) use ($order) {
            return $job->orderId === $order->id;
        });
    }

    /**
     * Hafta 6 Kabul Kriteri 2:
     * Son 1 stoklu ürünü iki kullanıcı aynı anda alamaz (lockForUpdate & InsufficientStockException).
     */
    public function test_kabul_kriteri_2_son_bir_stoklu_urunu_iki_kullanici_ayni_anda_alamaz(): void
    {
        // Varyant 1'in stoğunu sadece 1 yap
        $this->variant1->update(['stock' => 1]);

        // Kullanıcı 1 sepetine ekler
        $cart1 = Cart::create(['user_id' => $this->customer->id]);
        $this->cartService->addItem($this->variant1->id, 1, $cart1);

        // Kullanıcı 2 de aynı ürünü sepetine ekler
        $cart2 = Cart::create(['user_id' => $this->otherCustomer->id]);
        $this->cartService->addItem($this->variant1->id, 1, $cart2);

        $paymentResult = [
            'success' => true,
            'transaction_id' => 'IYZI-TEST-STOCK',
            'raw_response' => ['status' => 'success'],
        ];

        // 1. Kullanıcı 1 siparişi başarıyla tamamlar
        $order1 = $this->orderService->createOrderFromCart(
            $this->customer,
            $this->address->id,
            $paymentResult
        );
        $this->assertNotNull($order1);
        $this->assertEquals(0, $this->variant1->fresh()->stock);

        // 2. Kullanıcı 2 aynı anda tamamlamaya çalıştığında stok kalmadığı için InsufficientStockException fırlatılır
        $address2 = Address::create([
            'user_id' => $this->otherCustomer->id,
            'title' => 'İş Yeri',
            'city' => 'Ankara',
            'district' => 'Çankaya',
            'full_address' => 'Kızılay Meydanı No: 1',
        ]);

        $this->expectException(InsufficientStockException::class);
        $this->orderService->createOrderFromCart(
            $this->otherCustomer,
            $address2->id,
            $paymentResult
        );
    }

    /**
     * Hafta 6: Ödeme başarısız olduğunda DB Transaction rollback eder, hiçbir sipariş oluşmaz ve stok değişmez.
     */
    public function test_odeme_basarisiz_olursa_hicbir_kayit_degismez(): void
    {
        $cart = Cart::create(['user_id' => $this->customer->id]);
        $this->cartService->addItem($this->variant1->id, 2, $cart);

        $initialStock = $this->variant1->stock;

        // İyzico limit yetersiz test kartı ile CheckoutPage üzerinden işlem yap
        Livewire::actingAs($this->customer)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $this->address->id)
            ->set('agreementAccepted', true)
            ->call('fillTestCard', 'fail') // Limit yetersiz kart: ...0002
            ->call('submitOrder')
            ->assertSet('errorMessage', 'Kart bakiyesi yetersiz veya işlem bankanız tarafından onaylanmadı (Hata Kodu: 51 - Yetersiz Bakiye).');

        // Hiçbir sipariş oluşmamış olmalı
        $this->assertEquals(0, Order::count());
        $this->assertEquals(0, SubOrder::count());

        // Stok değişmemiş olmalı
        $this->assertEquals($initialStock, $this->variant1->fresh()->stock);

        // Sepetteki ürünler silinmemiş olmalı
        $this->assertEquals(2, $cart->items()->first()->quantity);
    }

    /**
     * Hafta 6: Idempotency koruması aynı işlem iki kez gönderildiğinde mükerrer sipariş oluşturmaz.
     */
    public function test_ayni_idempotency_anahtari_ile_cift_siparis_olusmaz(): void
    {
        $cart = Cart::create(['user_id' => $this->customer->id]);
        $this->cartService->addItem($this->variant1->id, 1, $cart);

        $paymentResult = [
            'success' => true,
            'transaction_id' => 'IYZI-IDEMPOTENT',
            'raw_response' => ['status' => 'success'],
        ];

        $idempotencyKey = 'unique-key-12345';

        // 1. İlk sipariş başarıyla oluşur
        $order1 = $this->orderService->createOrderFromCart(
            $this->customer,
            $this->address->id,
            $paymentResult,
            $idempotencyKey
        );

        $this->assertEquals(1, Order::count());

        // 2. Aynı anahtarla tekrar istek atılırsa var olan sipariş döner, yeni sipariş açılmaz
        $order2 = $this->orderService->createOrderFromCart(
            $this->customer,
            $this->address->id,
            $paymentResult,
            $idempotencyKey
        );

        $this->assertEquals(1, Order::count());
        $this->assertEquals($order1->id, $order2->id);
    }

    /**
     * Hafta 6: 3D Secure akışı SMS OTP kodu doğrulandıktan sonra siparişi tamamlar.
     */
    public function test_3d_secure_sms_otp_ile_siparis_tamamlanir(): void
    {
        $cart = Cart::create(['user_id' => $this->customer->id]);
        $this->cartService->addItem($this->variant1->id, 1, $cart);

        Livewire::actingAs($this->customer)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $this->address->id)
            ->set('agreementAccepted', true)
            ->call('fillTestCard', '3d') // ...0003 kartı 3D Secure ister
            ->call('submitOrder')
            ->assertSet('show3DModal', true)
            ->set('otpCode', '123456') // Geçerli test OTP
            ->call('confirm3DSecure')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertEquals(1, Order::count());
        $this->assertEquals('odendi', Order::first()->payment_status);
    }

    /**
     * Hafta 6: OrderPolicy başka kullanıcının sipariş detayına erişimini engeller (403 Forbidden).
     */
    public function test_baska_kullanici_siparis_detayina_erisemez_403_alir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-GIZLI-001',
            'address' => [
                'title' => 'Evim',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'full_address' => 'Gizli Sokak',
            ],
            'subtotal' => 100.00,
            'discount' => 0.00,
            'shipping' => 49.90,
            'total' => 149.90,
            'payment_status' => 'odendi',
        ]);

        // Sipariş sahibi 200 alır
        $this->actingAs($this->customer)
            ->get(route('orders.show', $order->order_number))
            ->assertStatus(200)
            ->assertSee('ORD-GIZLI-001');

        // Başka müşteri 403 Forbidden alır
        $this->actingAs($this->otherCustomer)
            ->get(route('orders.show', $order->order_number))
            ->assertStatus(403);
    }

    /**
     * Hafta 6: Siparişlerim listesi ve Sipariş Detay sayfaları doğru şekilde render edilir.
     */
    public function test_siparislerim_ve_detay_sayfalari_goruntulenir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-TEST-002',
            'address' => [
                'title' => 'Ev',
                'city' => 'İzmir',
                'district' => 'Konak',
                'full_address' => 'Alsancak Kordon',
            ],
            'subtotal' => 200.00,
            'discount' => 0.00,
            'shipping' => 0.00,
            'total' => 200.00,
            'payment_status' => 'odendi',
        ]);

        $subOrder = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => 'hazirlaniyor',
            'commission_amount' => 24.00,
        ]);

        $this->actingAs($this->customer)
            ->get(route('orders.index'))
            ->assertStatus(200)
            ->assertSee('ORD-TEST-002')
            ->assertSee('Teknoloji Dünyası');

        $this->actingAs($this->customer)
            ->get(route('orders.show', $order->order_number))
            ->assertStatus(200)
            ->assertSee('ORD-TEST-002')
            ->assertSee('Alsancak Kordon');
    }

    /**
     * Sipariş numarası ile arama ve filtreleme çalışır.
     */
    public function test_siparis_no_ile_sorgulama_ve_filtreleme_calisir(): void
    {
        $order1 = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-SEARCH-AAA',
            'address' => ['title' => 'Ev', 'city' => 'İzmir', 'district' => 'Konak', 'full_address' => 'Alsancak'],
            'subtotal' => 100.00,
            'discount' => 0.00,
            'shipping' => 0.00,
            'total' => 100.00,
            'payment_status' => 'odendi',
        ]);

        $order2 = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-SEARCH-BBB',
            'address' => ['title' => 'İş', 'city' => 'Ankara', 'district' => 'Çankaya', 'full_address' => 'Kızılay'],
            'subtotal' => 300.00,
            'discount' => 0.00,
            'shipping' => 0.00,
            'total' => 300.00,
            'payment_status' => 'odendi',
        ]);

        // Arama yapıldığında sadece eşleşen sipariş listelenir
        $this->actingAs($this->customer)
            ->get(route('orders.index', ['search' => 'SEARCH-AAA']))
            ->assertStatus(200)
            ->assertSee('ORD-SEARCH-AAA')
            ->assertDontSee('ORD-SEARCH-BBB');

        // Eşleşmeyen arama için bulunamadı mesajı gösterilir
        $this->actingAs($this->customer)
            ->get(route('orders.index', ['search' => 'ORD-YOK']))
            ->assertStatus(200)
            ->assertSee('Sipariş Bulunamadı');
    }
}
