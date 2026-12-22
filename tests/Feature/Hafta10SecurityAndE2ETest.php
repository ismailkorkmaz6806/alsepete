<?php

namespace Tests\Feature;

use App\Enums\SubOrderStatus;
use App\Filament\Widgets\MarketplaceStatsOverview;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Hafta10SecurityAndE2ETest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $customer;

    protected User $sellerUser1;

    protected User $sellerUser2;

    protected Seller $seller1;

    protected Seller $seller2;

    protected Category $category;

    protected Brand $brand;

    protected Product $product1;

    protected Product $product2;

    protected ProductVariant $variant1;

    protected ProductVariant $variant2;

    protected Address $address;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'seller']);
        Role::firstOrCreate(['name' => 'customer']);

        $this->admin = User::factory()->create(['email' => 'admin-e2e@alsepete.com']);
        $this->admin->assignRole('admin');

        $this->customer = User::factory()->create([
            'email' => 'musteri-e2e@alsepete.com',
            'password' => 'password123',
        ]);
        $this->customer->assignRole('customer');

        $this->sellerUser1 = User::factory()->create();
        $this->sellerUser1->assignRole('seller');
        $this->seller1 = Seller::create([
            'user_id' => $this->sellerUser1->id,
            'store_name' => 'TeknoMarket',
            'slug' => 'teknomarket',
            'tax_number' => '1111111111',
            'iban' => 'TR110006100511123456789001',
            'status' => 'onayli',
        ]);

        $this->sellerUser2 = User::factory()->create();
        $this->sellerUser2->assignRole('seller');
        $this->seller2 = Seller::create([
            'user_id' => $this->sellerUser2->id,
            'store_name' => 'ModaButik',
            'slug' => 'modabutik',
            'tax_number' => '2222222222',
            'iban' => 'TR220006100511123456789002',
            'status' => 'onayli',
        ]);

        $this->category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'commission_rate' => 10.00,
        ]);

        $this->brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->product1 = Product::create([
            'seller_id' => $this->seller1->id,
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'Apple AirPods Pro',
            'slug' => 'apple-airpods-pro',
            'status' => 'aktif',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product1->id,
            'sku' => 'APP-PRO-1',
            'price' => 8000.00,
            'stock' => 10,
        ]);

        $this->product2 = Product::create([
            'seller_id' => $this->seller2->id,
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'Apple Watch Ultra',
            'slug' => 'apple-watch-ultra',
            'status' => 'aktif',
        ]);

        $this->variant2 = ProductVariant::create([
            'product_id' => $this->product2->id,
            'sku' => 'AWU-1',
            'price' => 12000.00,
            'stock' => 5,
        ]);

        $this->address = Address::create([
            'user_id' => $this->customer->id,
            'title' => 'Ev',
            'city' => 'İstanbul',
            'district' => 'Kadıköy',
            'full_address' => 'Bağdat Cad. No:10',
            'is_default' => true,
        ]);
    }

    public function test_e2e_kayit_giris_cok_saticili_siparis_kargo_teslim_ve_admin_ciro_uyumu(): void
    {
        Mail::fake();

        // 1. Yeni müşteri kaydı ve giriş
        $registerResponse = $this->post('/register', [
            'name' => 'E2E Müşteri',
            'email' => 'yeni-e2e@alsepete.com',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ]);
        $registerResponse->assertRedirect();
        $user = User::where('email', 'yeni-e2e@alsepete.com')->firstOrFail();

        $address = Address::create([
            'user_id' => $user->id,
            'title' => 'Ev',
            'city' => 'Ankara',
            'district' => 'Çankaya',
            'full_address' => 'Atatürk Bulvarı No:1',
            'is_default' => true,
        ]);

        // 2. İki farklı satıcıdan ürün sepete ekle ve sipariş oluştur
        $cart = Cart::create(['user_id' => $user->id]);
        $cart->items()->create(['variant_id' => $this->variant1->id, 'quantity' => 1]);
        $cart->items()->create(['variant_id' => $this->variant2->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrderFromCart(
            $user,
            $address->id,
            ['success' => true, 'transaction_id' => 'TX-E2E-1', 'raw_response' => []],
            'idem-e2e-'.uniqid()
        );

        $this->assertEquals(1, Order::where('user_id', $user->id)->count());
        $this->assertEquals(2, SubOrder::where('order_id', $order->id)->count());
        $this->assertEquals(9, $this->variant1->fresh()->stock);
        $this->assertEquals(4, $this->variant2->fresh()->stock);

        // 3. Satıcı 1 alt siparişini hazırlar, kargolar ve teslim eder
        $subOrder1 = SubOrder::where('order_id', $order->id)->where('seller_id', $this->seller1->id)->firstOrFail();

        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder1), ['status' => 'hazirlaniyor'])
            ->assertRedirect();

        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder1), [
                'status' => 'kargoya_verildi',
                'cargo_company' => 'Yurtiçi Kargo',
                'tracking_number' => 'YK999888777',
            ])
            ->assertRedirect();

        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder1), ['status' => 'teslim_edildi'])
            ->assertRedirect();

        $this->assertEquals('teslim_edildi', $subOrder1->fresh()->status);
        $this->assertNotNull($subOrder1->fresh()->delivered_at);

        // 4. Admin panelindeki toplam ciro, DB'deki ödenmiş sipariş toplamı ile birebir eşleşir
        $expectedRevenue = number_format((float) Order::where('payment_status', 'odendi')->sum('total'), 2, ',', '.').' TL';
        $this->actingAs($this->admin);
        Livewire::test(MarketplaceStatsOverview::class)
            ->assertSee($expectedRevenue);
    }

    public function test_gecersiz_alt_siparis_durum_gecisi_reddedilir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-ENUM-001',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 8000,
            'discount' => 0,
            'shipping' => 0,
            'total' => 8000,
            'payment_status' => 'odendi',
        ]);

        $subOrder = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => SubOrderStatus::TESLIM_EDILDI->value,
            'delivered_at' => now(),
            'commission_amount' => 800,
        ]);

        // Enum kural doğrulaması
        $this->assertFalse(SubOrderStatus::TESLIM_EDILDI->canTransitionTo(SubOrderStatus::HAZIRLANIYOR));
        $this->assertTrue(SubOrderStatus::HAZIRLANIYOR->canTransitionTo(SubOrderStatus::KARGOYA_VERILDI));

        // Controller üzerinden teslim_edildi -> hazirlaniyor reddedilir
        $response = $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder), [
                'status' => 'hazirlaniyor',
            ]);

        $response->assertSessionHasErrors('status');
        $this->assertEquals('teslim_edildi', $subOrder->fresh()->status);
    }

    public function test_guvenlik_xss_yorumda_escape_edilir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-XSS-001',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 8000,
            'discount' => 0,
            'shipping' => 0,
            'total' => 8000,
            'payment_status' => 'odendi',
        ]);

        $subOrder = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => 'teslim_edildi',
            'delivered_at' => now(),
            'commission_amount' => 800,
        ]);

        $orderItem = OrderItem::create([
            'sub_order_id' => $subOrder->id,
            'variant_id' => $this->variant1->id,
            'product_name' => $this->product1->name,
            'price' => 8000,
            'quantity' => 1,
        ]);

        $payload = '<script>alert("xss")</script>Harika ürün';

        Review::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product1->id,
            'order_item_id' => $orderItem->id,
            'rating' => 5,
            'comment' => $payload,
            'is_approved' => true,
        ]);

        $response = $this->get(route('products.show', $this->product1->slug));
        $response->assertStatus(200);
        $response->assertDontSee($payload, false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;Harika ürün', false);
    }

    public function test_guvenlik_sqli_arama_parametreli_calisir(): void
    {
        $response = $this->get('/arama?q='.urlencode("' OR '1'='1' --"));
        $response->assertStatus(200);

        $apiResponse = $this->getJson('/api/v1/products?q='.urlencode("' UNION SELECT * FROM users --"));
        $apiResponse->assertStatus(200);
        $this->assertEquals(0, Product::where('name', "' UNION SELECT * FROM users --")->count());
    }

    public function test_guvenlik_dosya_yukleme_tur_ve_boyut_denetimi(): void
    {
        Storage::fake('public');

        // Geçersiz MIME türü (php/txt) reddedilir
        $badFile = UploadedFile::fake()->create('shell.php', 50, 'text/x-php');
        $this->actingAs($this->sellerUser1)
            ->post(route('seller.products.store'), [
                'name' => 'Test Ürün MIME',
                'category_id' => $this->category->id,
                'brand_id' => $this->brand->id,
                'price' => 500,
                'stock' => 5,
                'image_file' => $badFile,
            ])
            ->assertSessionHasErrors('image_file');

        // 2 MB üstü görsel reddedilir
        $oversizedFile = UploadedFile::fake()->image('buyuk.jpg')->size(3072);
        $this->actingAs($this->sellerUser1)
            ->post(route('seller.products.store'), [
                'name' => 'Test Ürün Boyut',
                'category_id' => $this->category->id,
                'brand_id' => $this->brand->id,
                'price' => 500,
                'stock' => 5,
                'image_file' => $oversizedFile,
            ])
            ->assertSessionHasErrors('image_file');
    }

    public function test_guvenlik_mass_assignment_korumasi(): void
    {
        $user = User::create([
            'name' => 'Normal Kullanıcı',
            'email' => 'mass@alsepete.com',
            'password' => 'password123',
            'is_admin' => true,
            'role' => 'admin',
        ]);

        $this->assertFalse($user->hasRole('admin'));
        $this->assertNotContains('is_admin', $user->getFillable());
        $this->assertNotContains('role', $user->getFillable());
    }

    public function test_guvenlik_login_rate_limit_aktif(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'musteri-e2e@alsepete.com',
                'password' => 'yanlis-sifre',
            ])->assertSessionHasErrors('email');
        }

        // 6. denemede throttle devreye girer
        $response = $this->post('/login', [
            'email' => 'musteri-e2e@alsepete.com',
            'password' => 'yanlis-sifre',
        ]);

        $response->assertSessionHasErrors('email');
        $errorMessage = session('errors')->first('email');
        $this->assertMatchesRegularExpression('/(saniye|seconds|fazla|many)/i', $errorMessage);
    }
}
