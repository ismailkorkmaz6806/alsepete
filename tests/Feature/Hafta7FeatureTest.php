<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Notifications\SubOrderStatusNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Hafta7FeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected User $otherCustomer;

    protected User $sellerUser1;

    protected User $sellerUser2;

    protected Seller $seller1;

    protected Seller $seller2;

    protected Product $product1;

    protected ProductVariant $variant1;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'seller']);
        Role::firstOrCreate(['name' => 'admin']);

        // Müşteriler
        $this->customer = User::factory()->create(['name' => 'Müşteri 1', 'email' => 'musteri1@alsepete.com']);
        $this->customer->assignRole('customer');

        $this->otherCustomer = User::factory()->create(['name' => 'Müşteri 2', 'email' => 'musteri2@alsepete.com']);
        $this->otherCustomer->assignRole('customer');

        // Satıcı 1
        $this->sellerUser1 = User::factory()->create(['name' => 'Satıcı 1 Kullanıcı', 'email' => 'satici1@alsepete.com']);
        $this->sellerUser1->assignRole('seller');
        $this->seller1 = Seller::create([
            'user_id' => $this->sellerUser1->id,
            'store_name' => 'Teknoloji Dünyası',
            'slug' => 'teknoloji-dunyasi',
            'tax_number' => '1111111111',
            'iban' => 'TR110006100511123456789001',
            'status' => 'onayli',
        ]);

        // Satıcı 2
        $this->sellerUser2 = User::factory()->create(['name' => 'Satıcı 2 Kullanıcı', 'email' => 'satici2@alsepete.com']);
        $this->sellerUser2->assignRole('seller');
        $this->seller2 = Seller::create([
            'user_id' => $this->sellerUser2->id,
            'store_name' => 'Moda Butik',
            'slug' => 'moda-butik',
            'tax_number' => '2222222222',
            'iban' => 'TR220006100511123456789002',
            'status' => 'onayli',
        ]);

        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'commission_rate' => 12.00,
        ]);

        $brand = Brand::create([
            'name' => 'Sony',
            'slug' => 'sony',
        ]);

        $this->product1 = Product::create([
            'seller_id' => $this->seller1->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Sony Kulaklık WH-1000XM5',
            'slug' => 'sony-kulaklik-wh-1000xm5',
            'description' => 'Gürültü engelleyici kablosuz kulaklık',
            'status' => 'aktif',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product1->id,
            'sku' => 'SNY-WH5-BLK',
            'price' => 1000.00,
            'stock' => 20,
            'color' => 'Siyah',
        ]);
    }

    /**
     * Yardımcı metot: Sipariş, Alt Sipariş ve Sipariş Kalemi üretir.
     */
    protected function createOrderStructure(string $subOrderStatus = 'onay_bekliyor', ?\DateTimeInterface $deliveredAt = null): array
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-TEST-'.uniqid().'-'.rand(1000, 9999),
            'address' => [
                'title' => 'Evim',
                'full_address' => 'Bağdat Cad. No:10',
                'district' => 'Kadıköy',
                'city' => 'İstanbul',
            ],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'shipping' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'odendi',
        ]);

        $subOrder = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => $subOrderStatus,
            'delivered_at' => $deliveredAt,
            'commission_amount' => 120.00,
        ]);

        $orderItem = OrderItem::create([
            'sub_order_id' => $subOrder->id,
            'variant_id' => $this->variant1->id,
            'product_name' => $this->product1->name,
            'price' => 1000.00,
            'quantity' => 1,
        ]);

        return [$order, $subOrder, $orderItem];
    }

    /**
     * 1. Test: Satıcı sadece kendi alt siparişlerini görebilir ve yönetebilir (Yetkisiz satıcı 403 alır).
     */
    public function test_satici_sadece_kendi_alt_siparislerini_gorur_ve_yonetir_baskasi_403_alir(): void
    {
        [$order, $subOrder, $orderItem] = $this->createOrderStructure();

        // Satıcı 1 kendi alt siparişini görebilir (200 OK)
        $this->actingAs($this->sellerUser1)
            ->get(route('seller.orders.show', $subOrder->id))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Sony Kulaklık WH-1000XM5');

        // Satıcı 2, Satıcı 1'in alt siparişini açmaya çalışırsa 403 Forbidden alır
        $this->actingAs($this->sellerUser2)
            ->get(route('seller.orders.show', $subOrder->id))
            ->assertStatus(403);

        // Satıcı 2, Satıcı 1'in sipariş durumunu değiştirmeye çalışırsa 403 Forbidden alır
        $this->actingAs($this->sellerUser2)
            ->patch(route('seller.orders.status', $subOrder->id), [
                'status' => 'hazirlaniyor',
            ])
            ->assertStatus(403);
    }

    /**
     * 2. Test: Alt sipariş durum makinesi ve kargoya verildi durumunda kargo bilgisi validasyonu.
     */
    public function test_alt_siparis_durum_makinesi_ve_kargo_validasyonu(): void
    {
        [$order, $subOrder, $orderItem] = $this->createOrderStructure('onay_bekliyor');

        // Adım 1: Onay Bekliyor -> Hazırlanıyor
        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder->id), [
                'status' => 'hazirlaniyor',
            ])
            ->assertRedirect();
        $this->assertEquals('hazirlaniyor', $subOrder->fresh()->status);

        // Adım 2: Kargo bilgisi olmadan 'kargoya_verildi' yapmaya çalışırsa validation hatası almalı
        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder->id), [
                'status' => 'kargoya_verildi',
                'cargo_company' => '',
                'tracking_number' => '',
            ])
            ->assertSessionHasErrors(['cargo_company', 'tracking_number']);

        // Adım 3: Kargo bilgisiyle 'kargoya_verildi' başarılı olmalı
        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder->id), [
                'status' => 'kargoya_verildi',
                'cargo_company' => 'Yurtiçi Kargo',
                'tracking_number' => 'YK-987654321',
            ])
            ->assertRedirect();

        $freshSubOrder = $subOrder->fresh();
        $this->assertEquals('kargoya_verildi', $freshSubOrder->status);
        $this->assertEquals('Yurtiçi Kargo', $freshSubOrder->cargo_company);
        $this->assertEquals('YK-987654321', $freshSubOrder->tracking_number);

        // Adım 4: Teslim edildi yapıldığında delivered_at otomatik atanmalı
        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder->id), [
                'status' => 'teslim_edildi',
            ])
            ->assertRedirect();

        $deliveredSubOrder = $subOrder->fresh();
        $this->assertEquals('teslim_edildi', $deliveredSubOrder->status);
        $this->assertNotNull($deliveredSubOrder->delivered_at);
    }

    /**
     * 3. Test: Sipariş durumu değiştiğinde müşteriye bildirim (Notification) gönderilir.
     */
    public function test_siparis_durumu_degistiginde_musteriye_bildirim_gonderilir(): void
    {
        [$order, $subOrder, $orderItem] = $this->createOrderStructure('hazirlaniyor');

        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.orders.status', $subOrder->id), [
                'status' => 'kargoya_verildi',
                'cargo_company' => 'Aras Kargo',
                'tracking_number' => 'ARAS-12345',
            ]);

        // Müşterinin bildirim tablosunda kayıt olmalı
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->customer->id,
            'notifiable_type' => User::class,
            'type' => SubOrderStatusNotification::class,
        ]);

        // Müşteri bildirimler sayfasında kargo bilgisini görmeli
        $this->actingAs($this->customer)
            ->get(route('notifications.index'))
            ->assertStatus(200)
            ->assertSee('Teknoloji Dünyası')
            ->assertSee('ARAS-12345');

        // Bildirime tıklandığında okundu olmalı ve siparişe yönlendirmeli
        $notification = $this->customer->notifications()->first();
        $this->actingAs($this->customer)
            ->get(route('notifications.show', $notification->id))
            ->assertRedirect(route('orders.show', $order->order_number));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    /**
     * 4. Test: 14 Günlük İade Talep Kuralı.
     */
    public function test_14_gunluk_iade_talep_kurali(): void
    {
        // Durum 1: Henüz teslim edilmemiş siparişe iade açılamaz (403)
        [$order1, $subOrder1, $item1] = $this->createOrderStructure('kargoya_verildi');
        $this->actingAs($this->customer)
            ->get(route('returns.create', $item1->id))
            ->assertStatus(403);

        // Durum 2: Başka kullanıcının siparişine iade açılamaz (403)
        [$order2, $subOrder2, $item2] = $this->createOrderStructure('teslim_edildi', now());
        $this->actingAs($this->otherCustomer)
            ->get(route('returns.create', $item2->id))
            ->assertStatus(403);

        // Durum 3: Teslimat üzerinden 15 gün geçmişse iade açılamaz (403 yasal süre)
        [$order3, $subOrder3, $item3] = $this->createOrderStructure('teslim_edildi', now()->subDays(15));
        $this->actingAs($this->customer)
            ->get(route('returns.create', $item3->id))
            ->assertStatus(403);

        // Durum 4: 14 gün içinde teslim edilmiş siparişe başarıyla iade açılır
        [$order4, $subOrder4, $item4] = $this->createOrderStructure('teslim_edildi', now()->subDays(5));
        $this->actingAs($this->customer)
            ->get(route('returns.create', $item4->id))
            ->assertStatus(200);

        $this->actingAs($this->customer)
            ->post(route('returns.store', $item4->id), [
                'reason' => 'Kulaklığın ses kalitesini beğenmedim, iade etmek istiyorum.',
            ])
            ->assertRedirect(route('orders.show', $order4->order_number));

        $this->assertDatabaseHas('returns', [
            'order_item_id' => $item4->id,
            'status' => 'beklemede',
            'refund_amount' => 1000.00,
        ]);

        // Durum 5: Aynı kaleme mükerrer iade talebi açılamaz (403)
        $this->actingAs($this->customer)
            ->get(route('returns.create', $item4->id))
            ->assertStatus(403);
    }

    /**
     * 5. Test: Satıcı kendi mağazasına gelen iade talebini onaylayabilir veya reddedebilir.
     */
    public function test_satici_iade_talebini_onaylayabilir(): void
    {
        [$order, $subOrder, $item] = $this->createOrderStructure('teslim_edildi', now());
        $return = OrderReturn::create([
            'order_item_id' => $item->id,
            'reason' => 'Ürün kutusu hasarlı ulaştı.',
            'status' => 'beklemede',
            'refund_amount' => 1000.00,
        ]);

        // Satıcı 1 iade listesinde bu talebi görür
        $this->actingAs($this->sellerUser1)
            ->get(route('seller.returns.index'))
            ->assertStatus(200)
            ->assertSee('Ürün kutusu hasarlı ulaştı.')
            ->assertSee('1.000,00 TL');

        // Satıcı 2 bu talebi onaylamaya çalışırsa 403 alır
        $this->actingAs($this->sellerUser2)
            ->patch(route('seller.returns.update', $return->id), [
                'status' => 'onaylandi',
            ])
            ->assertStatus(403);

        // Satıcı 1 iadeyi onaylar
        $this->actingAs($this->sellerUser1)
            ->patch(route('seller.returns.update', $return->id), [
                'status' => 'onaylandi',
            ])
            ->assertRedirect();

        $this->assertEquals('onaylandi', $return->fresh()->status);
        $this->assertEquals('iade', $subOrder->fresh()->status);
    }

    /**
     * 6. Test: Yalnızca teslim edilen ürünü alan müşteriler puan ve yorum yazabilir.
     */
    public function test_yalnizca_teslim_edilen_urunu_alan_musteri_yorum_ve_puan_verebilir(): void
    {
        // 1. Ürünü hiç satın almamış kullanıcı yorum sayfasına girmeye çalışırsa 403 alır
        [$order1, $subOrder1, $item1] = $this->createOrderStructure('teslim_edildi', now());
        $this->actingAs($this->otherCustomer)
            ->get(route('reviews.create', $item1->id))
            ->assertStatus(403);

        // 2. Ürünü satın almış ama henüz teslim edilmemiş müşteri 403 alır
        [$order2, $subOrder2, $item2] = $this->createOrderStructure('hazirlaniyor');
        $this->actingAs($this->customer)
            ->get(route('reviews.create', $item2->id))
            ->assertStatus(403);

        // 3. Ürünü satın almış ve teslim edilmiş müşteri başarılı yorum yazar
        [$order3, $subOrder3, $item3] = $this->createOrderStructure('teslim_edildi', now());
        $this->actingAs($this->customer)
            ->get(route('reviews.create', $item3->id))
            ->assertStatus(200)
            ->assertSee('Sony Kulaklık WH-1000XM5');

        $this->actingAs($this->customer)
            ->post(route('reviews.store', $item3->id), [
                'rating' => 5,
                'comment' => 'Harika bir kulaklık, ses kalitesi ve ANC mükemmel!',
            ])
            ->assertRedirect(route('orders.show', $order3->order_number));

        $this->assertDatabaseHas('reviews', [
            'user_id' => $this->customer->id,
            'product_id' => $this->product1->id,
            'order_item_id' => $item3->id,
            'rating' => 5,
            'comment' => 'Harika bir kulaklık, ses kalitesi ve ANC mükemmel!',
            'is_approved' => true,
        ]);

        // 4. Aynı sipariş kalemine ikinci kez yorum yapılamaz (403)
        $this->actingAs($this->customer)
            ->get(route('reviews.create', $item3->id))
            ->assertStatus(403);

        // 5. Ürün detay sayfasında yorum ve yıldız görüntülenir
        $this->get(route('products.show', $this->product1->slug))
            ->assertStatus(200)
            ->assertSee('Harika bir kulaklık, ses kalitesi ve ANC mükemmel!')
            ->assertSee('Doğrulanmış Alıcı');
    }
}
