<?php

namespace Tests\Feature;

use App\Mail\SellerApplicationStatusMail;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Hafta8FeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $customer;

    protected User $sellerUser1;

    protected User $sellerUser2;

    protected Seller $seller1;

    protected Seller $seller2;

    protected Category $category;

    protected Product $product1;

    protected ProductVariant $variant1;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'seller']);
        Role::firstOrCreate(['name' => 'customer']);

        $this->admin = User::factory()->create(['name' => 'Admin', 'email' => 'admin@alsepete.com']);
        $this->admin->assignRole('admin');

        $this->customer = User::factory()->create(['name' => 'Müşteri 1', 'email' => 'musteri1@alsepete.com']);
        $this->customer->assignRole('customer');

        $this->sellerUser1 = User::factory()->create(['name' => 'Satıcı 1', 'email' => 'satici1@alsepete.com']);
        $this->sellerUser1->assignRole('seller');
        $this->seller1 = Seller::create([
            'user_id' => $this->sellerUser1->id,
            'store_name' => 'TeknoMarket',
            'slug' => 'teknomarket',
            'tax_number' => '1111111111',
            'iban' => 'TR110006100511123456789001',
            'commission_rate' => 10.00,
            'status' => 'onayli',
        ]);

        $this->sellerUser2 = User::factory()->create(['name' => 'Satıcı 2', 'email' => 'satici2@alsepete.com']);
        $this->sellerUser2->assignRole('seller');
        $this->seller2 = Seller::create([
            'user_id' => $this->sellerUser2->id,
            'store_name' => 'ModaButik',
            'slug' => 'modabutik',
            'tax_number' => '2222222222',
            'iban' => 'TR220006100511123456789002',
            'commission_rate' => 10.00,
            'status' => 'onayli',
        ]);

        $this->category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'commission_rate' => 12.00,
        ]);

        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->product1 = Product::create([
            'seller_id' => $this->seller1->id,
            'category_id' => $this->category->id,
            'brand_id' => $brand->id,
            'name' => 'AirPods Pro 2',
            'slug' => 'airpods-pro-2',
            'description' => 'Kablosuz kulaklık',
            'status' => 'aktif',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product1->id,
            'sku' => 'APP-PRO-2',
            'price' => 1000.00,
            'stock' => 20,
            'color' => 'Beyaz',
        ]);
    }

    public function test_filament_admin_paneline_sadece_admin_erisebilir(): void
    {
        // Admin erişebilir (200 OK)
        $this->actingAs($this->admin)
            ->get('/yonetim')
            ->assertStatus(200)
            ->assertSee('AlSepete');

        // Müşteri 403 alır
        $this->actingAs($this->customer)
            ->get('/yonetim')
            ->assertStatus(403);

        // Satıcı 403 alır
        $this->actingAs($this->sellerUser1)
            ->get('/yonetim')
            ->assertStatus(403);
    }

    public function test_filament_kaynaklari_admin_icin_basariyla_acilir(): void
    {
        $this->actingAs($this->admin)->get('/yonetim/sellers')->assertStatus(200);
        $this->actingAs($this->admin)->get('/yonetim/categories')->assertStatus(200);
        $this->actingAs($this->admin)->get('/yonetim/products')->assertStatus(200);
        $this->actingAs($this->admin)->get('/yonetim/orders')->assertStatus(200);
        $this->actingAs($this->admin)->get('/yonetim/users')->assertStatus(200);
    }

    public function test_satici_basvurusu_onaylaninca_ve_reddedilince_eposta_bildirimi_gonderilir(): void
    {
        Mail::fake();

        $applicant = User::factory()->create(['email' => 'aday@alsepete.com']);
        $applicant->assignRole('customer');

        $pendingSeller = Seller::create([
            'user_id' => $applicant->id,
            'store_name' => 'Yeni Mağaza',
            'slug' => 'yeni-magaza',
            'tax_number' => '9999999999',
            'iban' => 'TR990006100511123456789099',
            'status' => 'beklemede',
        ]);

        // Onayla
        $this->actingAs($this->admin)
            ->post(route('admin.sellers.approve', $pendingSeller))
            ->assertRedirect();

        $this->assertEquals('onayli', $pendingSeller->fresh()->status);
        $this->assertTrue($applicant->fresh()->hasRole('seller'));

        Mail::assertSent(SellerApplicationStatusMail::class, function ($mail) use ($applicant) {
            return $mail->hasTo($applicant->email) && $mail->decision === 'onayli';
        });

        // Reddet
        $this->actingAs($this->admin)
            ->post(route('admin.sellers.reject', $pendingSeller), ['reason' => 'Vergi levhası eksik'])
            ->assertRedirect();

        $this->assertEquals('reddedildi', $pendingSeller->fresh()->status);

        Mail::assertSent(SellerApplicationStatusMail::class, function ($mail) use ($applicant) {
            return $mail->hasTo($applicant->email)
                && $mail->decision === 'reddedildi'
                && $mail->reason === 'Vergi levhası eksik';
        });
    }

    public function test_satici_hakedis_ve_komisyon_raporlari_dogru_hesaplanir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-H8-001',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 2000.00,
            'discount' => 0.00,
            'shipping' => 0.00,
            'total' => 2000.00,
            'payment_status' => 'odendi',
        ]);

        // 2000 TL brüt, %12 elektronik komisyon = 240 TL komisyon, 1760 TL net hakediş
        $subOrder = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => 'teslim_edildi',
            'delivered_at' => now(),
            'commission_amount' => 240.00,
        ]);

        OrderItem::create([
            'sub_order_id' => $subOrder->id,
            'variant_id' => $this->variant1->id,
            'product_name' => 'AirPods Pro 2',
            'price' => 1000.00,
            'quantity' => 2,
        ]);

        $this->actingAs($this->sellerUser1)
            ->get(route('seller.reports.index'))
            ->assertStatus(200)
            ->assertSee('2.000,00 TL')
            ->assertSee('240,00 TL')
            ->assertSee('1.760,00 TL')
            ->assertSee('Elektronik');
    }

    public function test_admin_ve_satici_siparis_csv_ciktisi_indirebilir_ve_veri_izolasyonu_korunur(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-CSV-100',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 1500.00,
            'discount' => 0.00,
            'shipping' => 0.00,
            'total' => 1500.00,
            'payment_status' => 'odendi',
        ]);

        $sub1 = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => 'hazirlaniyor',
            'commission_amount' => 120.00,
        ]);
        OrderItem::create([
            'sub_order_id' => $sub1->id,
            'variant_id' => $this->variant1->id,
            'product_name' => 'AirPods Pro 2',
            'price' => 1000.00,
            'quantity' => 1,
        ]);

        $sub2 = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller2->id,
            'status' => 'onay_bekliyor',
            'commission_amount' => 50.00,
        ]);
        OrderItem::create([
            'sub_order_id' => $sub2->id,
            'variant_id' => $this->variant1->id,
            'product_name' => 'ModaButik Özel Ürün',
            'price' => 500.00,
            'quantity' => 1,
        ]);

        // Admin CSV ihracatı her iki satıcıyı da içerir
        $adminResponse = $this->actingAs($this->admin)->get(route('admin.orders.export'));
        $adminResponse->assertStatus(200);
        $adminCsv = $adminResponse->streamedContent();
        $this->assertStringContainsString('ORD-CSV-100', $adminCsv);
        $this->assertStringContainsString('TeknoMarket', $adminCsv);
        $this->assertStringContainsString('ModaButik', $adminCsv);

        // Satıcı 1 CSV ihracatı yalnızca kendi ürününü içerir, Satıcı 2'nin ürününü içermez
        $sellerResponse = $this->actingAs($this->sellerUser1)->get(route('seller.orders.export'));
        $sellerResponse->assertStatus(200);
        $sellerCsv = $sellerResponse->streamedContent();
        $this->assertStringContainsString('ORD-CSV-100', $sellerCsv);
        $this->assertStringContainsString('AirPods Pro 2', $sellerCsv);
        $this->assertStringNotContainsString('ModaButik Özel Ürün', $sellerCsv);

        // Müşteri admin export'a erişemez (403)
        $this->actingAs($this->customer)
            ->get(route('admin.orders.export'))
            ->assertStatus(403);
    }
}
