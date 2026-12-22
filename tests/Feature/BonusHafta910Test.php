<?php

namespace Tests\Feature;

use App\Events\NewSubOrderReceived;
use App\Livewire\SellerOrderNotifier;
use App\Mail\PriceDropNotificationMail;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BonusHafta910Test extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected User $otherCustomer;

    protected User $sellerUser1;

    protected User $sellerUser2;

    protected Seller $seller1;

    protected Seller $seller2;

    protected Product $product;

    protected ProductVariant $variant;

    protected Address $address;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'seller']);

        $this->customer = User::factory()->create(['email' => 'musteri@alsepete.com']);
        $this->customer->assignRole('customer');

        $this->otherCustomer = User::factory()->create(['email' => 'diger@alsepete.com']);
        $this->otherCustomer->assignRole('customer');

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

        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik', 'commission_rate' => 10]);
        $brand = Brand::create(['name' => 'Sony', 'slug' => 'sony']);

        $this->product = Product::create([
            'seller_id' => $this->seller1->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Sony WH-1000XM5 Kulaklık',
            'slug' => 'sony-wh-1000xm5',
            'status' => 'aktif',
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'SNY-XM5',
            'price' => 10000.00,
            'stock' => 10,
            'color' => 'Siyah',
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

    public function test_bonus_fiyat_dusunce_favoriye_ekleyene_eposta_kuyruga_atilir(): void
    {
        Mail::fake();

        // Müşteri 1 ürünü favoriye ekledi, diğer müşteri eklemedi
        $this->customer->favorites()->attach($this->product->id);

        // Fiyat yükselirse e-posta gitmemeli
        $this->variant->update(['price' => 11000.00]);
        Mail::assertNothingQueued();

        // Fiyat düşerse yalnızca favoriye ekleyen müşteriye e-posta kuyruğa atılmalı
        $this->variant->update(['discount_price' => 8999.00]);

        Mail::assertQueued(PriceDropNotificationMail::class, function ($mail) {
            return $mail->hasTo($this->customer->email)
                && $mail->oldPrice == 11000.00
                && $mail->newPrice == 8999.00;
        });

        Mail::assertNotQueued(PriceDropNotificationMail::class, fn ($mail) => $mail->hasTo($this->otherCustomer->email));
    }

    public function test_bonus_satici_ve_musteri_pdf_fatura_uretebilir_yetkisiz_403_alir(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-PDF-001',
            'address' => ['title' => 'Ev', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Moda'],
            'subtotal' => 10000,
            'discount' => 0,
            'shipping' => 0,
            'total' => 10000,
            'payment_status' => 'odendi',
        ]);

        $subOrder = SubOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller1->id,
            'status' => 'hazirlaniyor',
            'commission_amount' => 1000,
        ]);

        OrderItem::create([
            'sub_order_id' => $subOrder->id,
            'variant_id' => $this->variant->id,
            'product_name' => $this->product->name,
            'price' => 10000,
            'quantity' => 1,
        ]);

        // Satıcı 1 kendi PDF faturasını indirebilir
        $sellerPdf = $this->actingAs($this->sellerUser1)->get(route('seller.orders.invoice', $subOrder->id));
        $sellerPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $sellerPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $sellerPdf->getContent());

        // Satıcı 2 yetkisiz olduğu için 403 alır
        $this->actingAs($this->sellerUser2)->get(route('seller.orders.invoice', $subOrder->id))->assertStatus(403);

        // Müşteri kendi sipariş PDF faturasını indirebilir
        $customerPdf = $this->actingAs($this->customer)->get(route('orders.invoice', $order->order_number));
        $customerPdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $customerPdf->getContent());

        // Başka müşteri 403 alır
        $this->actingAs($this->otherCustomer)->get(route('orders.invoice', $order->order_number))->assertStatus(403);
    }

    public function test_bonus_yeni_siparis_saticiya_canli_bildirim_eventi_ve_bileseni(): void
    {
        Event::fake([NewSubOrderReceived::class]);
        Mail::fake();

        $cart = Cart::create(['user_id' => $this->customer->id]);
        $cart->items()->create(['variant_id' => $this->variant->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrderFromCart(
            $this->customer,
            $this->address->id,
            ['success' => true, 'transaction_id' => 'TX-LIVE-1', 'raw_response' => []],
            'idem-live-'.uniqid()
        );

        Event::assertDispatched(NewSubOrderReceived::class, function ($event) use ($order) {
            return $event->subOrder->seller_id === $this->seller1->id
                && $event->subOrder->order_id === $order->id;
        });

        // Satıcı panelindeki canlı bildirim Livewire bileşeni bekleyen sayısını gösterir
        $this->actingAs($this->sellerUser1);
        Livewire::test(SellerOrderNotifier::class)
            ->assertSee('Yeni Siparişler')
            ->assertSee('1')
            ->call('toggle')
            ->assertSee($order->order_number);
    }
}
