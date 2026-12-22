# 🛍️ AlSepete - Çok Satıcılı E-Ticaret Pazaryeri Platformu

Amazon ve Hepsiburada iş modeline dayalı; modern, yüksek performanslı ve tam teşekküllü bir Laravel e-ticaret pazaryeri projesi.

[![Laravel Version](https://img.shields.io/badge/Laravel-11%20%2F%2012-red?logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%20%2F%208.3-blue?logo=php)](https://php.net)
[![Livewire 3](https://img.shields.io/badge/Livewire-3.x-fb70a9?logo=livewire)](https://livewire.laravel.com)
[![Tests](https://img.shields.io/badge/Tests-141%20Passing%20(554%20Assertions)-brightgreen?logo=pest)](https://pestphp.com)
[![Code Style](https://img.shields.io/badge/Code%20Style-PSR--12%20(Pint)-success)](https://laravel.com/docs/pint)
[![AI Engine](https://img.shields.io/badge/AI-Google%20Gemini%203.5-orange?logo=google)](https://ai.google.dev)
[![Release](https://img.shields.io/badge/Release-v1.0%20(Final%20%E2%80%94%2010%2F10%20Hafta%20%2B%20Bonus)-indigo)](https://github.com/ismailkorkmaz6806/alsepete)

---

## 📌 Proje Özeti ve Çekirdek Mimari

- **Çok Satıcılı Mimari (Multi-Vendor):** Satıcılar mağaza açar (`sellers`), ürün listeler ve kendi siparişlerini bağımsız yönetir.
- **Sepet ve Sipariş Bölme Mantığı (Sub-Orders):** Müşteri tek sepette 3 farklı satıcıdan ürün aldığında; sistem **1 ana sipariş (`orders`)** ve satıcı başına **1 alt sipariş (`sub_orders`)** oluşturur. Her satıcı yalnızca kendi alt siparişini görür ve kargolar.
- **Dinamik Komisyon Modeli:** Kategori (`categories.commission_rate`) ve satıcı bazlı komisyon otomatik hesaplanır.
- **3 Zorunlu Tasarım Kuralı:**
  1. **Hassas Para:** Fiyatlar `decimal(10,2)` olarak saklanır (asla float kullanılmaz).
  2. **Snapshot Güvenliği:** Sipariş anındaki ürün adı, fiyat ve teslimat adresi sipariş tablolarına kopyalanır (`snapshot`).
  3. **Stok Güvenliği:** Stok `product_variants` tablosundadır ve `DB::transaction` + `lockForUpdate()` ile yarış koşullarına (race condition) karşı korunur.

---

## 🌟 Hafta 10 (v1.0 - Final) Teslim Edilen Modüller & Kabul Kriterleri

- **E2E & Güvenlik Test Kapsamı:** **141 passing test (554 assertion)** — `Hafta10SecurityAndE2ETest` ile kayıt ➔ giriş ➔ çok satıcılı sipariş ➔ kargo ➔ teslim ➔ admin ciro doğrulaması, `SubOrderStatus` geçersiz geçiş reddi (`teslim_edildi` ➔ `hazirlaniyor`), XSS escape, SQLi parametreli sorgu, dosya MIME/boyut doğrulaması (`2 MB`), Mass Assignment koruması ve giriş rate limit testi.
- **Güvenlik Kontrol Listesi:** [docs/guvenlik-kontrol-listesi.md](docs/guvenlik-kontrol-listesi.md)
- **GitHub Actions CI/CD:** `.github/workflows/ci.yml` (`push` ve `pull_request` üzerinde Pint + otomatik testler)
- **Canlı Yayın Yapılandırması:** `.env.production.example` (`APP_DEBUG=false`, HTTPS/Secure Cookie), `deploy/nginx-alsepete.conf` (TLS 1.2/1.3, HSTS, güvenlik başlıkları), `deploy/supervisor-alsepete-worker.conf` (kuyruk çalıştırıcı), `routes/console.php` (`queue:prune-batches` & `model:prune` günlük cron).
- **Final Sunum & Demo Rehberi:** [docs/final-sunum-rehberi.md](docs/final-sunum-rehberi.md)

---

## 🌟 Hafta 9 (v0.9) Teslim Edilen Modüller & Kabul Kriterleri

- **Laravel Sanctum REST API (`/api/v1`):** `register`, `login`, `me`, `logout`, `categories`, `products`, `cart`, `orders` endpoint'leri; API Resource sınıfları, sayfalama, `throttle:api` (60/dk) & `throttle:api-auth` (10/dk) ve standart JSON `401/403/404/422/429` yanıtları.
- **API Dokümantasyonu & Postman Koleksiyonu:** [docs/api-documentation.md](docs/api-documentation.md) ve [docs/AlSepete-API.postman_collection.json](docs/AlSepete-API.postman_collection.json).
- **Önbellekleme (Cache) & Otomatik Temizleme:** `MarketplaceCacheService` (kategori ağacı, çok satanlar, yeni gelenler, bannerlar) + `ProductObserver`, `CategoryObserver`, `BannerObserver`. Kabul kriteri: ana sayfa önbellek sonrası **< 15 DB sorgusu** ile açılır.
- **Laravel Scout & Yazım Hatasına Toleranslı Arama:** `ProductSearchService` (Scout database driver + marka LIKE + Levenshtein/similar_text fallback, ör. `?q=ipone` ➔ `iPhone`).
- **Veritabanı Performans İndeksleri:** `products`, `product_variants`, `orders`, `sub_orders` ve `reviews` tablolarında bileşik indeksler (`2026_12_22_000001_add_performance_indexes_to_marketplace_tables.php`).

---

## ⭐ Tamamlanan Bonus Görevler

- **Fiyat Düşüşü E-posta Bildirimi (+2 Puan):** `ProductVariantObserver` + `PriceDropNotificationMail` (kuyruklu) — ürünün efektif fiyatı düştüğünde favoriye ekleyen müşterilere otomatik e-posta.
- **Satıcı Canlı Sipariş Bildirimi (+2 Puan):** `NewSubOrderReceived` event (Reverb / `PrivateChannel`) + `OrderService` `DB::afterCommit` yayını + `SellerOrderNotifier` Livewire bileşeni.
- **PDF Fatura Üretimi (+2 Puan):** `InvoiceController` + DomPDF (`DejaVu Sans`, Türkçe karakter uyumlu) ile `/hesabim/siparisler/{order_number}/fatura` ve `/satici/siparisler/{subOrder}/fatura` (Policy 403 korumalı).
- **Önceki Haftalardan Tamamlananlar:** Satıcıya Soru-Cevap (`+2`), "Bu ürünü alanlar bunları da aldı" (`+2`), TR/EN Çoklu Dil (`+2`), iyzico Taksit Tablosu (`+2`).

---

## 🌟 Hafta 8 (v0.8) Teslim Edilen Modüller & Kabul Kriterleri

Hafta 8 şartnamesi ve Kanban yol haritasında yer alan **Filament Admin Paneli, Komisyon Motoru ve Finansal Raporlar** eksiksiz tamamlanmıştır:

### 1. Filament v3 Admin Paneli & Kaynaklar (`/yonetim`)
- **Kurulum & Yetkilendirme:** `FilamentUser` arayüzü ile yalnızca `admin` rolüne sahip kullanıcılar `/yonetim` paneline erişebilir (müşteri ve satıcılar `403 Forbidden` alır).
- **Filament Resources:** `SellerResource`, `CategoryResource`, `ProductResource`, `OrderResource` ve `UserResource` kaynakları arama, filtreleme ve rozet destekli tablolarla tanımlanmıştır.

### 2. Satıcı Başvuru Onay/Red Ekranı & E-Posta Bildirimi (`SellerApplicationStatusMail`)
- Hem Filament `SellerResource` üzerinden hem de `/admin/saticilar` panelinden bekleyen satıcı başvuruları onaylanabilir veya gerekçe girilerek reddedilebilir.
- Onay/red işleminde satıcı adayına otomatik HTML bilgilendirme e-postası gönderilir ve onaylanan kullanıcıya `seller` rolü tanımlanır.

### 3. Kategori Bazlı Komisyon Hesaplama Motoru & Birim Testleri (`CommissionService`)
- **Hiyerarşik Oran Çözümleme:** Alt kategori oranı ➔ Üst kategori oranı ➔ Satıcı özel oranı ➔ Varsayılan `%10.00` kuralı ile iki ondalık hassasiyetli hesaplama.
- `OrderService` bu motora entegre edilmiş ve `tests/Unit/CommissionCalculationTest.php` altında **6 adet birim test** ile güvence altına alınmıştır.

### 4. Admin Dashboard Grafikleri & KPI Widget'ları
- **Filament Widget'ları:** `MarketplaceStatsOverview` (Toplam Ciro, Toplam Sipariş, Platform Komisyonu, Bekleyen Satıcılar), `RevenueOrdersChart` (Son 7 Günlük Ciro & Sipariş grafiği) ve `TopSellingProductsChart` (En Çok Satan Ürünler bar grafiği).
- `/admin` ana paneline canlı finansal özet kartları ve en çok satan ürünler bölümü eklenmiştir.

### 5. Satıcı Dashboard: Hakediş ve Komisyon Raporları (`/satici/raporlar`)
- Tarih aralığı filtreli **Brüt Satış Cirosu**, **Platform Komisyon Kesintisi**, **Toplam Net Hakediş** ve **Bekleyen Hakediş** KPI kartları.
- Kategori bazlı komisyon dağılım tablosu, sipariş bazlı hakediş dökümü ve geçmiş hakediş ödemeleri (`seller_payouts`).

### 6. Siparişlerin Excel / CSV Çıktısı (`OrderExportService`)
- UTF-8 BOM destekli (Türkçe karakter uyumlu) Excel/CSV dışa aktarım servisi.
- Admin tüm siparişleri `/admin/siparisler/export` veya Filament `OrderResource` üzerinden; satıcılar ise yalnızca kendi mağazalarına ait siparişleri `/satici/siparisler/export` üzerinden indirebilir.

---

## 🌟 Hafta 7 (v0.7) Teslim Edilen Modüller & Kabul Kriterleri

Hafta 7 şartnamesi ve Kanban yol haritasında yer alan **Sipariş Yönetimi, Kargo Takibi, İade Sistemi ve Doğrulanmış Yorumlar** eksiksiz tamamlanmıştır:

### 1. Alt Sipariş Durum Makinesi & Satıcı Paneli (`Seller\OrderController`)
- **Durum Geçişleri:** `onay_bekliyor` ➔ `hazirlaniyor` ➔ `kargoya_verildi` ➔ `teslim_edildi` (veya `iptal`).
- **Satıcı Sipariş Yönetimi (`/satici/siparisler`):** Satıcılar kendi siparişlerini Tümü, Onay Bekliyor, Hazırlanıyor, Kargoda, Teslim Edildi ve İptal sekmeleriyle filtreleyebilir veya sipariş no ile arayabilir.
- **Satıcı Sipariş Detayı (`/satici/siparisler/{subOrder}`):** Müşteri adres snapshot'ı, ürün kalemleri, kategori komisyon kesintisi ve net mağaza hakedişi dökümü.
- **Yetkilendirme Politikası (`SubOrderPolicy`):** Satıcı A, Satıcı B'nin alt siparişini görüntüleyemez veya durumunu güncelleyemez (`403 Forbidden`).

### 2. Kargo Firması ve Takip Numarası Girişi
- **Kargo Giriş Zorunluluğu:** Alt sipariş durumu `"kargoya_verildi"` yapılırken `cargo_company` (Yurtiçi, Aras, MNG, Sürat vb.) ve `tracking_number` girilmesi zorunlu kılınmıştır.
- **Otomatik Teslim Tarihi Damgası:** Sipariş durumu `"teslim_edildi"` olduğunda veritabanında `delivered_at` kolonu otomatik atanır.
- **Müşteri Kargo Takibi:** `/siparisler/{order}` ekranında ve sipariş dökümünde kargo takip bilgileri anlık gösterilir.

### 3. Müşteri Sipariş Bildirimleri (Laravel Notifications)
- **Veritabanı Bildirimleri (`SubOrderStatusNotification`):** Alt sipariş durumu her değiştiğinde müşteriye anlık bildirim düşer.
- **Navbar Bildirim Zili:** Giriş yapan müşteriler için canlı kırmızı rozetli okunmamış bildirim sayacı.
- **Bildirimler Sayfası (`/bildirimler`):** Bildirim listesi, tek tıkla sipariş detayına gitme ve "Tümünü Okundu Say" aksiyonu.

### 4. 14 Günlük Yasal İade Talep Sistemi (`ReturnController` & `OrderReturnPolicy`)
- **Yasal Cayma Hakkı Kuralı:** İade talebi yalnızca durumu `"teslim_edildi"` olan ve teslimat üzerinden **14 gün geçmemiş** sipariş kalemleri için açılabilir.
- **Müşteri İade Ekranı (`/siparisler/iade/{orderItem}`):** İade gerekçesi seçimi, açıklama metni ve iade tutarı önizlemesi.
- **Satıcı İade Yönetimi (`/satici/iadeler`):** Satıcı gelen iade taleplerini tek tıkla onaylayabilir (`onaylandi`) veya reddedebilir (`reddedildi`). Onaylandığında sipariş durumu `"iade"`ye çekilir.

### 5. Doğrulanmış Alıcı Yorum & Puanlama Sistemi (`ReviewController` & `ReviewPolicy`)
- **Doğrulanmış Alıcı Kuralı:** Bir ürüne yalnızca o ürünü satın almış VE teslim almış (`teslim_edildi`) müşteriler yorum ve 1-5 yıldız puan verebilir.
- Satın almayan veya siparişi henüz teslim edilmemiş müşteriler yorum yapamaz (`403 Forbidden`).
- Her sipariş kalemine en fazla 1 adet yorum yapılabilir (mükerrer yorum engeli).
- **Ürün Detayında Gösterim (`/urun/{slug}`):** Ortalama puan (ör. 4.8 / 5), "Doğrulanmış Alıcı" rozetli yorumlar ve yıldız dökümü.

---

## 🌟 Hafta 6 (v0.6 - Ara Demo 2) Teslim Edilen Modüller & Kabul Kriterleri

Hafta 6 şartnamesi ve Kanban yol haritasında yer alan projenin en kritik dönüm noktası **Ödeme ve Sipariş Oluşturma** eksiksiz tamamlanmıştır:

### 1. Canlı Checkout Ekranı (`/checkout` & Livewire 3)
- **Adres Seçimi & Hızlı Ekleme:** Müşterinin kayıtlı teslimat adresleri arasından seçim yapabilmesi veya modal üzerinden 81 il/ilçe destekli anında yeni adres oluşturabilmesi.
- **Sipariş Özeti:** Çok satıcılı satıcı mağaza kartları, ürün adedi/fiyatları, kargo dökümü ve kupon indirimi.
- **Mesafeli Satış Sözleşmesi:** Tıklanınca açılan modal ile Ön Bilgilendirme Formu ve Mesafeli Satış Sözleşmesi onay kutusu (zorunlu onay).
- **iyzico Test Kartları Desteği:** Tek tıkla demo test kartlarını (Başarılı, 3D Secure, Yetersiz Bakiye) form alanlarına doldurma kolaylığı.

### 2. iyzico Sandbox & 3D Secure Doğrulama Akışı (`IyzicoPaymentService`)
- **Sandbox Entegrasyonu:** Test kartlarıyla güvenli ödeme alma, hata durumunda uygun Türkçe hata mesajları üretme.
- **3D Secure SMS OTP Simülasyonu:** 3D Secure gerektiren kartlarda SMS onay modalı (`123456`) ile çift adımlı doğrulama.
- **Başarısız Ödeme Güvenliği:** Kart bakiyesi yetersiz olduğunda veya işlem reddedildiğinde hiçbir kayıt değişmez, stoklar korunur ve kullanıcıya hata bildirilir.

### 3. Çok Satıcılı DB Transaction & Sipariş Bölme Mimarisi (`OrderService`)
- Tek bir atomik `DB::transaction()` içinde:
  1. **1 Ana Sipariş (`orders`):** Benzersiz `order_number` (ORD-YYYYMMDD-XXXXXX), teslimat adresi JSON snapshot'ı, finansal toplamlar ve `payment_status` ('odendi').
  2. **Satıcı Başına 1 Alt Sipariş (`sub_orders`):** Sepetteki her satıcı için bağımsız alt sipariş kaydı, kategori bazlı komisyon tutarı ve başlangıç durumu (`onay_bekliyor`).
  3. **Sipariş Kalemleri (`order_items`):** Ürün adı snapshot'ı, birim fiyat snapshot'ı ve varyant ID'si.
  4. **Kupon Kullanımı:** Kupon kullanılmışsa `used_count` 1 artırılır ve oturumdan temizlenir.
  5. **Sepet Boşaltma:** Kullanıcının sepeti temizlenir.
  6. **Ödeme Kaydı (`payments`):** İşlem numarası (`transaction_id`) ve tutar ile iyzico ödeme kaydı açılır.

### 4. Eşzamanlı Stok Koruması (lockForUpdate & Kabul Kriteri)
- **Zorunlu Kabul Kriteri:** *Son 1 stoklu ürünü iki kullanıcı aynı anda alamaz.*
- Sipariş anında varyant stoğu `ProductVariant::whereIn('id', ...)->lockForUpdate()` ile satır bazında kilitlenir. Yetersiz stok varsa `InsufficientStockException` fırlatılarak tüm işlem anında geri alınır (`rollback`).

### 5. Idempotency & Mükerrer Sipariş Önleme
- Sayfa ilk açıldığında üretilen `idempotency_key` anahtarı ile çift tıklama veya istek tekrarlarında aynı sepet için iki ayrı sipariş açılması önlenir.

### 6. Kuyruklu Sipariş Onay E-postası (Queue)
- Sipariş tamamlandığında müşteriye asenkron kuyruk (`Queue`) üzerinden `OrderConfirmationMail` e-postası iletilir (`SendOrderConfirmationEmail`).

### 7. Siparişlerim ve Sipariş Detay Sayfaları (`/hesabim/siparisler`)
- **Sipariş Listesi:** Müşterinin tüm geçmiş siparişlerini, tarihini, tutarını ve satıcı bazlı alt sipariş durumlarını (Onay Bekliyor, Hazırlanıyor, vb.) listeleyen sayfa.
- **Sipariş Detayı (`/hesabim/siparisler/{order_number}`):** Teslimat adresi snapshot'ı, her satıcının alt siparişi, kargo durumu ve ödeme detayları.
- **OrderPolicy (403 Forbidden):** Başka bir kullanıcının sipariş numarasına manuel istek atıldığında erişim engellenir.

---

## 🌟 Hafta 5 (v0.5) Teslim Edilen Modüller & Kabul Kriterleri

Hafta 5 şartnamesi ve Kanban yol haritasında yer alan **Sepet, Favoriler, Adres Defteri ve Kupon Motoru** eksiksiz tamamlanmıştır:

### 1. Canlı Çok Satıcılı Sepet Yönetimi (Livewire 3 & CartService)
- **Çok Satıcılı Gruplama:** Sepetteki ürünler satıcı bazında ayrıştırılarak satıcı kartları halinde listelenir.
- **Satıcı Başına Kargo Mantığı:** Her satıcı için kargo ücreti 49.90 TL olarak bağımsız hesaplanır. **300 TL ve üzeri siparişlerde satıcı bazında kargo ücretsizdir.** Kalan tutara göre dinamik kargo baremi ilerleme çubuğu gösterilir.
- **Misafir Sepeti Birleştirme:** Giriş yapmamış kullanıcıların sepeti oturumda (`session`) tutulur. Kullanıcı giriş yaptığında (`login`) veya kayıt olduğunda (`register`), misafir sepeti kullanıcının veritabanı sepetine otomatik aktarılır.
- **Sepet Özeti & Sayacı:** Navbar'da anlık güncellenen sepet sayacı badge'i (`CartCounter`) ve sipariş özeti (Ara Toplam, Satıcı Kargo Ücretleri, Kupon İndirimi, Genel Toplam).

### 2. Stok Aşımı Koruması (Kabul Kriteri)
- Ürün detayında veya sepet sayfasında varyantın mevcut stok miktarından (`ProductVariant.stock`) fazla adet eklenemez veya artırılamaz.
- Aşım durumunda kullanıcıya Türkçe uyarı mesajı verilir ve işlem engellenir.

### 3. Favoriler Sistemi (Livewire 3)
- **Kalp Butonu (`FavoriteButton`):** Ürün kartlarında ve ürün detay sayfasında interaktif kalp butonu ile tek tıkla favorilere ekleme/çıkarma.
- **Misafir Yönlendirmesi:** Giriş yapmamış kullanıcı favori butonuna tıkladığında otomatik olarak giriş yapma sayfasına yönlendirilir.
- **Müşteri Favorilerim Sayfası:** `/favorilerim` rotasında favoriye eklenen ürünler listelenir, tek tıkla sepete ekleme veya favorilerden çıkarma imkanı sunulur.

### 4. Adres Defteri Yönetimi & Yetkilendirme (AddressPolicy)
- **Adres Yönetim Arayüzü (`/hesabim/adresler`):** Modal destekli teslimat ve fatura adresi ekleme, düzenleme ve silme.
- **81 İl ve İlçe Seçimi (`LocationService`):** İl seçildiğinde ilgili ile ait ilçelerin reaktif olarak doldurulduğu dinamik açılır menü.
- **Varsayılan Adres Belirleme:** Tek tıkla varsayılan teslimat adresi seçebilme özelliği.
- **AddressPolicy Koruması:** Bir kullanıcı başka bir kullanıcının adresini görüntüleyemez, güncelleyemez veya silemez (`403 Forbidden`).

### 5. Kupon Motoru & Kabul Kriterleri (CouponService)
- **Kupon Türleri:** Yüzde (`percentage`) ve sabit tutar (`fixed`) kuponları. Sabit kupon indirimi sepet ara toplamını aşamaz.
- **Doğrulama Kuralları:** Kupon başlangıç/bitiş tarihleri, toplam kullanım limiti (`used_count < usage_limit`) ve minimum sepet tutarı kontrolü.
- **Kabul Kriteri (Zorunlu):** Sepet hesabı (ara toplam, kargo, indirim, genel toplam) için **en az 5 birim test** yazılmıştır (`tests/Unit/CartCalculationTest.php` altında 8 birim test). Süresi dolmuş kupon denendiğinde Türkçe hata mesajı döner.

---

## 🌟 Hafta 4 (v0.4 - Ara Demo 1) Teslim Edilen Modüller & Kabul Kriterleri

Hafta 4 şartnamesi ve Kanban yol haritasında yer alan **Arama, Filtreleme ve Satıcı Paneli** ile seçilen ek bonus eksiksiz tamamlanmıştır:

### 1. Canlı Arama Kutusu & Autocomplete Önerisi (Livewire 3)
- **Yazarken Canlı Öneri:** Navbar üzerindeki arama kutusuna yazarken (250ms debounce) eşleşen ürünler (küçük resim, başlık, marka, fiyat), markalar ve kategoriler anlık açılır pencerede listelenir.
- **Gelişmiş Arama Sonuç Sayfası:** `/arama?q=...` rotası ile başlık, açıklama ve marka içinde tam metin arama.

### 2. URL Parametreli Gelişmiş Filtreler
- **Filtreler:** Kategori, Marka (`?marka=sony`), Fiyat Aralığı (`?min=100&max=500`), Renk (`?renk=siyah`), Beden/Boyut (`?beden=M`), Puan ve Stok durumu (`?stok=1`).
- **Kabul Kriteri:** Filtreler URL parametrelerinde saklanır; filtreli bir sayfanın linki paylaşıldığında veya sayfalama yapıldığında aynı sonuçlar birebir gelir.

### 3. Satıcı Başvuru Formu & Admin Onay/Red Paneli
- **Başvuru Formu:** Müşterilerin satıcı olmak için başvurduğu `/satici-ol` ekranı (Mağaza Adı, Vergi Kimlik No, IBAN).
- **Statü Güvenliği:** Başvuru yapıldığında satıcı durumu admin onaylayana kadar `"beklemede"` olarak kaydedilir ve onaylanana kadar satıcı paneline erişilemez (`403 Forbidden`).
- **Admin Yönetim Ekranı:** `/admin/saticilar` panelinden admin bekleyen başvuruları tek tıkla onaylar (`onayli`) veya reddeder. Onaylanan kullanıcıya otomatik `seller` rolü atanır.

### 4. Satıcı Paneli - Ürün Yönetimi (CRUD, Hızlı Stok & Durum Anahtarı)
- **Ürün Listesi:** `/satici/urunler` rotasında satıcı yalnızca kendi mağazasına ait ürünleri, varyantlarını ve anlık stoklarını listeler.
- **Ürün Ekleme & Düzenleme:** `/satici/urunler/yeni` ve `/satici/urunler/{id}/duzenle` ile görsel, kategori, marka, açıklama ve varyant (fiyat, indirimli fiyat, stok, sku, renk, beden) yönetimi.
- **Hızlı Stok & Durum Değiştirici:** Satıcı liste üzerinden doğrudan stok güncelleyebilir ve ürünü tek tıkla Aktif/Pasif yapabilir.

### 5. Yetkilendirme Politikası (ProductPolicy) - [Zorunlu Kabul Kriteri]
- **Kabul Kriteri:** *Satıcı A, Satıcı B'nin ürün düzenleme adresini (`/satici/urunler/{b_product}/duzenle`) elle yazarsa anında **403 Forbidden** alır.*
- Satıcılar yalnızca kendi mağazalarına ait ürünleri düzenleyebilir ve silebilir (`$user->seller->id === $product->seller_id`).
- Bu kural `tests/Feature/SellerProductAuthorizationTest.php` altındaki 5 adet uçtan uca otomatik test ile güvence altına alınmıştır.

### 6. Herkese Açık Mağaza Vitrin Sayfası
- **SEO Uyumlu Mağaza Rotası:** `/magaza/{slug}` (Örn: `/magaza/tekromarket`).
- **Mağaza Profili:** Satıcı adı, onaylı mağaza rozeti, üyelik tarihi, toplam aktif ürün sayısı.
- **Mağaza İçi Arama & Filtreleme:** Yalnızca o satıcıya ait aktif ürünlerin 24'lük sayfalamayla listelendiği, marka/kategori/fiyat filtreli vitrin.

### 7. Bonus Görev (+2 Puan) - İyzico Taksit Seçenekleri Tablosu
- **Taksit Motoru (`InstallmentService`):** Anlaşmalı 6 büyük banka kart ailesi (Bonus, Maximum, World, Axess, CardFinans, Paraf) için 2, 3, 6, 9, 12 taksit ve aylık ödeme planı hesaplama.
- **İnteraktif Arayüz:** Ürün detay sayfasında (`/urun/{slug}`) "Taksit Seçenekleri" butonu ve banka logolu, sekmeli açılır taksit tablosu modalı.

---

## 🌟 Hafta 3 (v0.3) Teslim Edilen Modüller & Kabul Kriterleri

- **Canlı Varyant Seçimi & Ürün Detay:** Livewire 3 ile renk, beden ve fiyat değişimi, stok koruması.
- **Kategori Sayfası:** 24 ürünlük sayfalama (`paginate(24)`), 4 mod sıralama, marka & stok filtreleri.
- **Google Gemini 3.5 Flash Alışveriş Asistanı:** Canlı çok turlu sohbet hafızası, veritabanı ürün grounding'i, kurumsal SSS.
- **Bonus 1 & 2:** "Bu Ürünü Alanlar Bunları da Aldı" önerisi ve Satıcı Soru-Cevap sistemi.

---

## 🚀 Hafta 2 (v0.2) Teslim Edilen Modüller

- **Kimlik Doğrulama & Roller (Spatie / Breeze):** `admin`, `seller`, `customer` rolleri.
- **Rol Tabanlı Rota Koruması (Middleware):** `EnsureUserIsAdmin` (`/admin/*`) ve `EnsureSellerIsApproved` (`/satici/*`).
- **Kategori Yönetimi (Admin CRUD) - İnce Controller & Action Mimarisi:** `CreateCategoryAction`, `UpdateCategoryAction`, `DeleteCategoryAction`, `CategoryPolicy`.
- **Ortak Düzen & Dinamik Mega Menü:** `View::composer` ile önbellekli kategori ağacı.
- **Çoklu Dil Desteği:** Türkçe & İngilizce tam yerelleştirme (`/dil/tr` & `/dil/en`).

---

## ✅ Proje Durumu: 10/10 Hafta ve Bonus Görevler Tamamlandı (`v1.0`)

Tüm haftalık kabul kriterleri (Hafta 1–10) ve bonus özellikler tamamlanmış, **141 otomatik test (554 assertion)** ve **PSR-12 (Pint)** kontrolünden başarıyla geçmiştir.

---

## 🔐 Hazır Test Hesapları

Veritabanı seed edildiğinde kullanıma hazır gelen hesaplar:

| Rol | E-Posta | Şifre | Erişim Alanı |
|---|---|---|---|
| **Admin** | `admin@alsepete.com` | `password` | `/admin`, `/admin/categories` ve `/admin/saticilar` |
| **Onaylı Satıcı 1** | `satici1@alsepete.com` | `password` | `/satici`, `/satici/urunler` ve `/satici/sorular` |
| **Onaylı Satıcı 2** | `satici2@alsepete.com` | `password` | `/satici`, `/satici/urunler` (Çok satıcılı testler için) |
| **Müşteri 1** | `musteri1@alsepete.com` | `password` | Ana sayfa, `/sepet`, `/checkout`, `/hesabim/siparisler` |
| **Müşteri 2** | `musteri2@alsepete.com` | `password` | İkinci müşteri (403 yetki ve eşzamanlı stok testi için) |

---

## 💻 Sistem Gereksinimleri
- **PHP:** 8.2 veya 8.3+ (Eklentiler: `pdo_sqlite` veya `pdo_mysql`, `mbstring`, `openssl`, `curl`, `intl`)
- **Composer:** 2.x
- **Veritabanı:** SQLite (varsayılan) veya MySQL 8.x
- **Node.js:** v18+ veya v20+

---

## 🚀 Hızlı Başlangıç & Kurulum Rehberi

### 1. Projeyi Klonlayın ve Bağımlılıkları Kurun
```bash
git clone https://github.com/ismailkorkmaz6806/alsepete.git
cd alsepete
composer install
```

### 2. Ortam Değişkenlerini Yapılandırın
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Veritabanını Oluşturun ve Seed Edin (100 Ürün + Test Kullanıcıları)
```bash
php artisan migrate:fresh --seed
```

### 4. Depolama Köprüsünü Kurun ve Projeyi Başlatın
```bash
php artisan storage:link
php artisan serve
```
Tarayıcınızda açın: **`http://127.0.0.1:8000`**

---

## 🧪 Test ve Kod Kalitesi

Tüm iş kuralları, yetkilendirme politikaları, arama, filtreleme, sepet, adres, favoriler, kuponlar, çok satıcılı sipariş bölme, ödeme, REST API, performans, bonus görevler ve güvenlik akışları **141 adet otomatik test (554 assertion)** ile güvence altındadır:

```bash
# Tüm Feature ve Unit Testlerini Çalıştırın (141 Test, 554 Assertion)
php artisan test

# Hafta 10 E2E, Durum Makinesi & Güvenlik Testleri
php artisan test --filter=Hafta10SecurityAndE2ETest

# Hafta 9 REST API, Scout Arama, Cache & <15 Sorgu Testleri
php artisan test --filter=Hafta9ApiAndPerformanceTest

# Bonus Özellikler Testleri (Fiyat Düşüşü Mail, PDF Fatura, Canlı Bildirim)
php artisan test --filter=BonusHafta910Test

# Hafta 6 Ödeme, Sipariş Bölme & Yarış Koşulu Testleri (Zorunlu Kabul Kriterleri)
php artisan test --filter=Hafta6FeatureTest

# Hafta 5 Sepet & Kupon Hesaplama Birim Testleri (8 Unit Test - Zorunlu Kabul Kriteri)
php artisan test --filter=CartCalculationTest

# Hafta 5 Uçtan Uca Feature Testleri (Stok, Misafir Birleştirme, Adres, Favoriler)
php artisan test --filter=Hafta5FeatureTest

# Hafta 4 Satıcı ProductPolicy Yetkilendirme Testi (403 Testi)
php artisan test --filter=SellerProductAuthorizationTest

# PSR-12 Standart Kontrolü (Laravel Pint)
./vendor/bin/pint --test
```

---

## 📁 Hafta 1 - 6 Teslimat Belgeleri ve Çekirdek Servisler
- **ER Diyagramı:** `docs/er-diagram.dbml` ([dbdiagram.io](https://dbdiagram.io) uyumlu)
- **Arayüz Tel Çerçevesi (Wireframe):** `docs/wireframe.md`
- **10 Haftalık Kanban Planı:** `docs/kanban-tasks.md`
- **Sipariş Motoru & Çok Satıcılı Bölme:** `app/Services/OrderService.php`
- **iyzico Sandbox & 3D Secure Servisi:** `app/Services/IyzicoPaymentService.php`
- **Sipariş Yetkilendirme Politikası (403):** `app/Policies/OrderPolicy.php`
- **Sipariş Onay E-postası & Kuyruk:** `app/Mail/OrderConfirmationMail.php`, `app/Jobs/SendOrderConfirmationEmail.php`
- **Checkout Canlı Arayüzü:** `app/Livewire/CheckoutPage.php`, `resources/views/livewire/checkout-page.blade.php`
- **Siparişlerim ve Detay Sayfası:** `app/Http/Controllers/OrderController.php`, `resources/views/orders/`
- **Sepet Servisi & Çok Satıcılı Kargo:** `app/Services/CartService.php`, `config/alsepete.php`
- **Kupon Doğrulama & İndirim Motoru:** `app/Services/CouponService.php`
- **81 İl & İlçe Servisi:** `app/Services/LocationService.php`
- **Adres Defteri Yetkilendirmesi:** `app/Policies/AddressPolicy.php`
- **Livewire Bileşenleri:** `CheckoutPage.php`, `CartPage.php`, `CartCounter.php`, `FavoriteButton.php`, `FavoriteCounter.php`, `FavoritesPage.php`, `AddressManager.php`
- **Arama & Canlı Autocomplete:** `app/Livewire/SearchDropdown.php`, `app/Http/Controllers/SearchController.php`
- **Satıcı Ürün Politikası:** `app/Policies/ProductPolicy.php`
- **Taksit Servisi:** `app/Services/InstallmentService.php`
