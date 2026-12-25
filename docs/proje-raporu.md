# AlSepete — Çok Satıcılı E-Ticaret Pazaryeri Proje Raporu

**Proje Adı:** AlSepete (Multi-Vendor E-Commerce Marketplace)  
**Sürüm:** `v1.1` (10/10 Hafta + Tüm Bonuslar + Etkileşimli Vitrin Özellikleri)  
**Depo:** https://github.com/ismailkorkmaz6806/alsepete  
**Teknoloji Yığını:** PHP 8.3, Laravel 12, Livewire 3, Filament v3, Alpine.js, Tailwind CSS, SQLite/MySQL, Laravel Sanctum, Laravel Scout, Spatie Permission & MediaLibrary, DomPDF, Google Gemini API

---

## 1. Projenin Amacı ve Kapsamı

**AlSepete**, Amazon ve Hepsiburada iş modelini esas alan, çok satıcılı (multi-vendor) bir e-ticaret pazaryeri platformudur. Sistemde üç temel aktör yer alır:

- **Müşteri (`customer`):** Ürün arama, filtreleme, karşılaştırma, çok satıcılı sepet yönetimi, kupon/puan kullanımı, güvenli ödeme, kargo takibi, 14 günlük iade, doğrulanmış alıcı yorumları, oyunlaştırma ve AI alışveriş asistanı.
- **Satıcı (`seller`):** Mağaza başvurusu, onay sonrası ürün CRUD yönetimi, varyant/stok kontrolü, yalnızca kendi alt siparişlerini kargolama, iade onay/red, soru-cevap yönetimi, PDF fatura ve komisyon/hakediş raporları.
- **Yönetici (`admin`):** Filament v3 (`/yonetim`) üzerinden satıcı onay/red, kategori ve komisyon yönetimi, ciro/sipariş KPI grafikleri ve Excel/CSV raporlama.

---

## 2. Mimari ve 3 Zorunlu Tasarım Kuralı

Projenin veri bütünlüğü ve finansal doğruluğu üç temel mühendislik kuralı üzerine kurulmuştur:

1. **Hassas Para Saklama:** Tüm fiyat, indirim, kargo, komisyon ve puan kolonları `decimal(10,2)` veri tipinde tutulur; kayan nokta (`float`) yuvarlama hatalarına izin verilmez.
2. **Sipariş Anı Snapshot Güvencesi:** Sipariş oluşturulduğu anda ürün adı, birim fiyatı ve teslimat adresi JSON/kolon olarak sipariş tablolarına kopyalanır. Ürün veya adres sonradan güncellense dahi geçmiş sipariş kayıtları bozulmaz.
3. **Eşzamanlı Stok Koruması (`DB::transaction` + `lockForUpdate`):** Stok yalnızca `product_variants` tablosundadır. Ödeme anında `OrderService` tüm varyant satırlarını satır bazında kilitleyerek yarış koşullarını (race condition) engeller; yetersiz stokta işlem geri alınır (`rollback`). Ayrıca `idempotency_key` ile mükerrer sipariş oluşumu önlenir.

---

## 3. 10 Haftalık Geliştirme Özeti

| Hafta | Sürüm | Teslim Edilen Ana Modüller |
|---|---|---|
| **Hafta 1** | `v0.1` | 20 tabloluk veritabanı tasarımı, modeller, ilişkiler, 100 ürünlü seeder, ER diyagramı, wireframe |
| **Hafta 2** | `v0.2` | Breeze kimlik doğrulama, Spatie rolleri (`admin/seller/customer`), middleware, Kategori CRUD, mega menü, TR/EN yerelleştirme |
| **Hafta 3** | `v0.3` | Varyantlı ürün detay (Livewire), 24'lük sayfalama & sıralama, banner slider, Gemini AI Asistan, Soru-Cevap & Çapraz Öneri |
| **Hafta 4** | `v0.4` | Canlı autocomplete arama, URL parametreli filtreler, satıcı başvurusu, Satıcı Ürün CRUD, `ProductPolicy` (403), `/magaza/{slug}`, iyzico taksit tablosu |
| **Hafta 5** | `v0.5` | Çok satıcılı sepet gruplama & 300 TL ücretsiz kargo, misafir sepeti birleştirme, stok aşımı koruması, favoriler, 81 il/ilçe adres defteri, kupon motoru (8 birim test) |
| **Hafta 6** | `v0.6` | Livewire checkout, mesafeli satış sözleşmesi, iyzico sandbox & 3D Secure (`123456`), 1 `orders` + N `sub_orders` bölme, `lockForUpdate()`, kuyruklu onay e-postası |
| **Hafta 7** | `v0.7` | `SubOrderStatus` Enum durum makinesi, kargo firması/takip no zorunluluğu, Laravel Notifications, 14 günlük yasal iade sistemi, doğrulanmış alıcı yorumları |
| **Hafta 8** | `v0.8` | Filament v3 Admin Paneli (`/yonetim`), satıcı onay/red e-postası, `CommissionService` (6 birim test), KPI & grafik widget'ları, satıcı hakediş raporu, UTF-8 CSV çıktıları |
| **Hafta 9** | `v0.9` | Laravel Sanctum REST API (`/api/v1`), API Resources, rate limiting, Postman koleksiyonu, `MarketplaceCacheService` (`< 15` sorgu) + Observer invalidation, Scout typo-toleranslı arama, bileşik DB indeksleri |
| **Hafta 10** | `v1.0` | E2E & güvenlik testleri, güvenlik kontrol listesi, GitHub Actions CI/CD, production Nginx/Supervisor/Cron yapılandırmaları, final sunum rehberi |
| **Final Ekstra** | `v1.1` | Tam ekran 3D mağaza giriş animasyonu, Yardım Merkezi & Kurumsal sayfalar, Flaş Fırsatlar, Yan Yana Ürün Karşılaştırma, Son Gezilenler, AlSepete Puan Cüzdanı (%2 cashback), 3D Şans Çarkı, Oyun Merkezi (günde 1 oyun kuralı), Hediye Paketi & Fiyatsız PDF Hediye Fişi, AI Yorum Özeti, Birlikte Al, Görsel Sipariş Takip ve Mağaza Performans Karnesi |

---

## 4. Güvenlik Değerlendirmesi

Proje, OWASP temel web güvenliği başlıkları doğrultusunda sertleştirilmiş ve otomatik testlerle doğrulanmıştır (detaylı tablo: [`guvenlik-kontrol-listesi.md`](guvenlik-kontrol-listesi.md)):

- **Kimlik & Brute-Force:** Session + bcrypt hash, Sanctum Bearer token, 5 başarısız girişte IP/e-posta bazlı kilitleme (`LoginRequest`), API throttle (`60/dk` ve `10/dk`).
- **Yetkilendirme:** 7 farklı Policy (`ProductPolicy`, `OrderPolicy`, `SubOrderPolicy`, `AddressPolicy`, `ReviewPolicy`, `OrderReturnPolicy`, `CategoryPolicy`) ile tüm yetkisiz erişimler `403 Forbidden`.
- **Veri & Giriş Koruması:** CSRF token, Blade `{{ }}` XSS escape, parametreli Eloquent ORM (SQLi koruması), `$fillable` Mass Assignment beyaz listesi, dosya yüklemede `image|mimes:jpg,jpeg,png,webp|max:2048` doğrulaması.
- **Canlı Ortam:** `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, HTTPS/TLS 1.2+, HSTS, `X-Frame-Options`, `X-Content-Type-Options` ve Nginx `.env` erişim engeli.

---

## 5. Performans ve Kalite Metrikleri

| Metrik | Hedef / Kabul Kriteri | Gerçekleşen |
|---|---|---|
| **Otomatik Test Sayısı** | En az 40 test | **155 passing test (649 assertion)** |
| **Kod Standardı (PSR-12)** | `./vendor/bin/pint --test` | **Passed (%100 uyumlu)** |
| **Ana Sayfa DB Sorgu Sayısı** | `< 15` sorgu (Cache sonrası) | **Doğrulandı (`Hafta9ApiAndPerformanceTest`)** |
| **CI/CD Otomasyonu** | GitHub Actions (Pint + Test) | **Aktif (`.github/workflows/ci.yml`)** |
| **GitFlow & Sürümleme** | Haftalık etiketleme | **`v0.1` – `v1.1` (11 sürüm etiketi)** |

---

## 6. Sonuç ve Gelecek Çalışmalar

AlSepete, 10 haftalık ders müfredatındaki tüm zorunlu hedefleri, kabul kriterlerini ve bonus görevleri eksiksiz karşılayan; uçtan uca test edilmiş, güvenli ve ölçeklenebilir bir çok satıcılı pazaryeri uygulaması olarak tamamlanmıştır. İlerleyen sürümlerde gerçek canlı iyzico üye işyeri anahtarlarıyla üretim ortamına geçiş, Meilisearch sunucusuna ölçekleme ve Redis/Reverb ile çoklu sunucu yatay ölçekleme altyapısı doğrudan `.env.production.example` üzerinden devreye alınmaya hazırdır.
