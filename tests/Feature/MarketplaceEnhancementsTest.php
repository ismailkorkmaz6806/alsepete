<?php

namespace Tests\Feature;

use App\Livewire\CompareButton;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\User;
use App\Services\CompareService;
use App\Services\MarketplaceCacheService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MarketplaceEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected Seller $seller;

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

        Cache::flush();

        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'seller']);

        $this->customer = User::factory()->create(['email' => 'puan-musteri@alsepete.com']);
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

        $this->category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'commission_rate' => 10.00,
        ]);

        $this->brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->product1 = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'iPhone 15 Pro',
            'slug' => 'iphone-15-pro',
            'status' => 'aktif',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product1->id,
            'sku' => 'IP15P',
            'price' => 1000.00,
            'discount_price' => 800.00,
            'stock' => 5,
            'color' => 'Siyah',
        ]);

        $this->product2 = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'Samsung Galaxy S24',
            'slug' => 'samsung-galaxy-s24',
            'status' => 'aktif',
        ]);

        $this->variant2 = ProductVariant::create([
            'product_id' => $this->product2->id,
            'sku' => 'S24-BLK',
            'price' => 1200.00,
            'stock' => 8,
            'color' => 'Gri',
        ]);

        $this->address = Address::create([
            'user_id' => $this->customer->id,
            'title' => 'Ev',
            'city' => 'İstanbul',
            'district' => 'Kadıköy',
            'full_address' => 'Moda Cad. No:5',
            'is_default' => true,
        ]);
    }

    public function test_urun_karsilastirma_ekleme_sayfa_ve_temizleme(): void
    {
        Livewire::test(CompareButton::class, ['productId' => $this->product1->id])
            ->call('toggle')
            ->assertSet('inCompare', true);

        Livewire::test(CompareButton::class, ['productId' => $this->product2->id])
            ->call('toggle')
            ->assertSet('inCompare', true);

        $this->assertCount(2, CompareService::getIds());

        $this->get(route('compare.index'))
            ->assertStatus(200)
            ->assertSee('iPhone 15 Pro')
            ->assertSee('Samsung Galaxy S24')
            ->assertSee('En Uygun Fiyat');

        $this->delete(route('compare.remove', $this->product1->id))
            ->assertRedirect(route('compare.index'));

        $this->assertCount(1, CompareService::getIds());

        $this->delete(route('compare.clear'))
            ->assertRedirect(route('compare.index'));

        $this->assertCount(0, CompareService::getIds());
    }

    public function test_flas_firsatlar_ana_sayfada_cache_ile_gosterilir(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Günün Flaş Fırsatları')
            ->assertSee('iPhone 15 Pro')
            ->assertSee('Son 5 adet!');

        $this->assertTrue(Cache::has(MarketplaceCacheService::KEY_HOME_FLASH_DEALS));
    }

    public function test_son_gezilen_urunler_oturumda_kaydedilir_ve_gosterilir(): void
    {
        $this->get(route('products.show', $this->product1->slug))->assertStatus(200);

        $this->get(route('products.show', $this->product2->slug))
            ->assertStatus(200)
            ->assertSee('En Son İncelediklerin')
            ->assertSee('iPhone 15 Pro');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('En Son İncelediklerin');
    }

    public function test_alsepete_puan_kazanma_harcama_ve_cuzdan_sayfasi(): void
    {
        Mail::fake();

        // 1. İlk sipariş: 800 TL -> %2 = 16.00 TL puan kazanılır
        $cart = Cart::create(['user_id' => $this->customer->id]);
        $cart->items()->create(['variant_id' => $this->variant1->id, 'quantity' => 1]);

        $order1 = app(OrderService::class)->createOrderFromCart(
            $this->customer,
            $this->address->id,
            ['success' => true, 'transaction_id' => 'TX-PTS-1', 'raw_response' => []],
            'idem-pts-1'
        );

        $this->assertEquals(16.00, (float) $order1->points_earned);
        $this->assertEquals(16.00, (float) $this->customer->fresh()->loyalty_points);

        // 2. İkinci sipariş: 1200 TL - 16 TL puan = 1184 TL ödenir, %2 = 23.68 TL yeni puan kazanılır
        $cart->items()->create(['variant_id' => $this->variant2->id, 'quantity' => 1]);

        $order2 = app(OrderService::class)->createOrderFromCart(
            $this->customer->fresh(),
            $this->address->id,
            ['success' => true, 'transaction_id' => 'TX-PTS-2', 'raw_response' => []],
            'idem-pts-2',
            true
        );

        $this->assertEquals(16.00, (float) $order2->points_used);
        $this->assertEquals(1184.00, (float) $order2->total);
        $this->assertEquals(23.68, (float) $order2->points_earned);
        $this->assertEquals(23.68, (float) $this->customer->fresh()->loyalty_points);
        $this->assertEquals(3, PointTransaction::where('user_id', $this->customer->id)->count());

        // 3. Cüzdan sayfası (/hesabim/puanlarim)
        $this->actingAs($this->customer->fresh())
            ->get(route('points.index'))
            ->assertStatus(200)
            ->assertSee('AlSepete Puan Cüzdanı')
            ->assertSee('23,68');
    }
}
