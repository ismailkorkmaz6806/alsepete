<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Services\MarketplaceCacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Hafta9ApiAndPerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected User $otherCustomer;

    protected Seller $seller;

    protected Category $category;

    protected Product $product;

    protected ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'seller']);

        $this->customer = User::factory()->create([
            'email' => 'api-musteri@alsepete.com',
            'password' => 'password123',
        ]);
        $this->customer->assignRole('customer');

        $this->otherCustomer = User::factory()->create([
            'email' => 'diger-musteri@alsepete.com',
        ]);
        $this->otherCustomer->assignRole('customer');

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

        $this->category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'commission_rate' => 10.00,
        ]);

        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->product = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $this->category->id,
            'brand_id' => $brand->id,
            'name' => 'Apple iPhone 15 Pro Max',
            'slug' => 'apple-iphone-15-pro-max',
            'description' => 'Titanium akıllı telefon',
            'status' => 'aktif',
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'IP15PM-256',
            'price' => 75000.00,
            'stock' => 5,
            'color' => 'Titanyum',
            'size' => '256GB',
        ]);
    }

    public function test_sanctum_api_tam_akis_login_urun_sepet_siparis_logout(): void
    {
        // 1. Login -> Bearer token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'api-musteri@alsepete.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['success', 'token', 'user' => ['id', 'name', 'email', 'roles']]);

        $token = $loginResponse->json('token');
        $headers = ['Authorization' => "Bearer {$token}"];

        // 2. Ürün listesi ve kategoriler
        $this->getJson('/api/v1/categories')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'elektronik']);

        $this->getJson('/api/v1/products')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'apple-iphone-15-pro-max']);

        // 3. Sepete ürün ekle ve sepeti görüntüle
        $this->withHeaders($headers)->postJson('/api/v1/cart/items', [
            'variant_id' => $this->variant->id,
            'quantity' => 1,
        ])->assertStatus(201)->assertJsonPath('data.count', 1);

        $this->withHeaders($headers)->getJson('/api/v1/cart')
            ->assertStatus(200)
            ->assertJsonPath('data.totals.subtotal', 75000);

        // 4. Sipariş listesi
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-API-001',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 75000,
            'discount' => 0,
            'shipping' => 0,
            'total' => 75000,
            'payment_status' => 'odendi',
        ]);
        SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'status' => 'onay_bekliyor',
            'commission_amount' => 7500,
        ]);

        $this->withHeaders($headers)->getJson('/api/v1/orders')
            ->assertStatus(200)
            ->assertJsonFragment(['order_number' => 'ORD-API-001']);

        // 5. Logout -> token iptal edilir
        $this->withHeaders($headers)->postJson('/api/v1/auth/logout')
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_api_standart_hata_kodlari_401_403_404(): void
    {
        // 401: Token olmadan korumalı endpoint
        $this->getJson('/api/v1/orders')
            ->assertStatus(401)
            ->assertJsonPath('success', false);

        // 404: Olmayan ürün
        $this->getJson('/api/v1/products/olmayan-urun-slug')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        // 403: Başka müşterinin siparişi
        $otherOrder = Order::create([
            'user_id' => $this->otherCustomer->id,
            'order_number' => 'ORD-OTHER-999',
            'address' => ['title' => 'Ev', 'city' => 'Ankara', 'district' => 'Çankaya', 'full_address' => 'Kızılay'],
            'subtotal' => 100,
            'discount' => 0,
            'shipping' => 0,
            'total' => 100,
            'payment_status' => 'odendi',
        ]);

        $token = $this->customer->createToken('test')->plainTextToken;
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/orders/'.$otherOrder->order_number)
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_yazim_hatasina_toleransli_scout_arama_calisir(): void
    {
        $this->getJson('/api/v1/products?q=ipone')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'apple-iphone-15-pro-max']);

        $this->get('/arama?q=ipone')
            ->assertStatus(200)
            ->assertSee('Apple iPhone 15 Pro Max');
    }

    public function test_cache_ve_urun_degisince_otomatik_cache_temizleme(): void
    {
        MarketplaceCacheService::getHomeBestsellers();
        $this->assertTrue(Cache::has(MarketplaceCacheService::KEY_HOME_BESTSELLERS));

        // Ürün güncellendiğinde observer önbelleği temizler
        $this->product->update(['name' => 'Apple iPhone 15 Pro Max Güncel']);
        $this->assertFalse(Cache::has(MarketplaceCacheService::KEY_HOME_BESTSELLERS));
    }

    public function test_ana_sayfa_cache_sonrasi_15ten_az_sorgu_ile_acilir(): void
    {
        // İlk istek önbelleği ısıtır
        $this->get('/')->assertStatus(200);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get('/')->assertStatus(200);

        $queryCount = count(DB::getQueryLog());
        $this->assertLessThan(15, $queryCount, "Ana sayfa 15'ten az sorgu ile açılmalı, gerçekleşen: {$queryCount}");
    }
}
