# Veritabanı ER Diyagramı (Final v1.1) — AlSepete

Bu doküman, AlSepete çok satıcılı e-ticaret pazaryeri platformunun son sürüm (`v1.1`) veritabanı varlık-ilişki (ER) diyagramını içerir. DBML kaynak dosyası için [`er-diagram.dbml`](er-diagram.dbml) dosyasına bakabilirsiniz.

## Görsel ER Diyagramı

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : "sahiptir"
    USERS ||--o| SELLERS : "magaza acar"
    USERS ||--o{ ORDERS : "siparis verir"
    USERS ||--o| CARTS : "sepeti vardir"
    USERS ||--o{ FAVORITES : "favoriler"
    USERS ||--o{ REVIEWS : "yorum yazar"
    USERS ||--o{ PRODUCT_QUESTIONS : "soru sorar"
    USERS ||--o{ POINT_TRANSACTIONS : "puan hareketi"
    USERS ||--o{ WHEEL_SPINS : "cark cevirir"
    USERS ||--o{ MINI_GAME_PLAYS : "oyun oynar"
    USERS ||--o{ SELLER_FOLLOWERS : "magaza takip eder"
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "API token"

    SELLERS ||--o{ PRODUCTS : "urun listeler"
    SELLERS ||--o{ SUB_ORDERS : "alt siparis yonetir"
    SELLERS ||--o{ SELLER_PAYOUTS : "hakedis alir"
    SELLERS ||--o{ SELLER_FOLLOWERS : "takipci"
    SELLERS ||--o{ PRODUCT_QUESTIONS : "cevaplar"

    CATEGORIES ||--o{ CATEGORIES : "alt kategori"
    CATEGORIES ||--o{ PRODUCTS : "kategorilendirir"
    BRANDS ||--o{ PRODUCTS : "marka"

    PRODUCTS ||--o{ PRODUCT_VARIANTS : "varyantlar"
    PRODUCTS ||--o{ FAVORITES : "favorilenir"
    PRODUCTS ||--o{ REVIEWS : "degerlendirilir"
    PRODUCTS ||--o{ PRODUCT_QUESTIONS : "sorular"

    CARTS ||--o{ CART_ITEMS : "kalemler"
    PRODUCT_VARIANTS ||--o{ CART_ITEMS : "sepette"
    PRODUCT_VARIANTS ||--o{ ORDER_ITEMS : "sipariste"

    ORDERS ||--o{ SUB_ORDERS : "satici bazli bolunur"
    ORDERS ||--o{ PAYMENTS : "iyzico odeme"
    ORDERS ||--o{ POINT_TRANSACTIONS : "puan kazan/harca"

    SUB_ORDERS ||--o{ ORDER_ITEMS : "siparis kalemleri"
    ORDER_ITEMS ||--o| RETURNS : "14 gunluk iade"
    ORDER_ITEMS ||--o| REVIEWS : "dogrulanmis yorum"

    USERS {
        bigint id PK
        string name
        string email UK
        decimal loyalty_points
    }
    SELLERS {
        bigint id PK
        bigint user_id FK
        string store_name
        string slug UK
        string status
        decimal commission_rate
    }
    PRODUCTS {
        bigint id PK
        bigint seller_id FK
        bigint category_id FK
        bigint brand_id FK
        string name
        string slug UK
        string status
    }
    PRODUCT_VARIANTS {
        bigint id PK
        bigint product_id FK
        string sku UK
        decimal price
        decimal discount_price
        int stock
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number UK
        json address
        decimal subtotal
        decimal discount
        decimal points_used
        decimal shipping
        decimal total
        decimal points_earned
        boolean is_gift
        boolean hide_prices_on_invoice
        string payment_status
    }
    SUB_ORDERS {
        bigint id PK
        bigint order_id FK
        bigint seller_id FK
        string status
        string cargo_company
        string tracking_number
        timestamp delivered_at
        decimal commission_amount
    }
    POINT_TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint order_id FK
        string type
        decimal amount
    }
    WHEEL_SPINS {
        bigint id PK
        bigint user_id FK
        string prize_type
        string coupon_code
        date spun_date
    }
    MINI_GAME_PLAYS {
        bigint id PK
        bigint user_id FK
        string game_key
        int score
        string prize_type
        date played_date
    }
```

## Temel Veri Tasarımı Kuralları

1. **Hassas Para (`decimal(10,2)`):** Tüm fiyat, indirim, komisyon, puan ve ödeme kolonları `decimal(10,2)` tipindedir (`float` kullanılmaz).
2. **Snapshot Güvencesi:** Sipariş anındaki teslimat adresi (`orders.address`), ürün adı (`order_items.product_name`) ve birim fiyat (`order_items.price`) sabitlenerek saklanır.
3. **Stok Bütünlüğü:** Stok yalnızca `product_variants.stock` üzerinde tutulur ve sipariş anında `DB::transaction()` + `lockForUpdate()` ile kilitlenir.
4. **Performans İndeksleri:** `products`, `product_variants`, `orders`, `sub_orders`, `reviews` ve `point_transactions` tablolarında bileşik indeksler tanımlıdır.
