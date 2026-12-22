# Güvenlik Kontrol Listesi — AlSepete (Hafta 10)

Bu doküman, Hafta 10 kabul kriterleri kapsamında uygulanan ve otomatik testlerle doğrulanan güvenlik önlemlerini özetler.

| Kategori | Durum | Uygulanan Önlem | Doğrulama / Kanıt |
|---|---|---|---|
| **CSRF Koruması** | ✅ Tamam | Tüm web `POST/PUT/PATCH/DELETE` rotalarında Laravel CSRF token (`@csrf`) ve Livewire koruması aktif. | Laravel `VerifyCsrfToken` middleware |
| **XSS Koruması** | ✅ Tamam | Tüm Blade çıktıları `{{ ... }}` ile otomatik HTML escape edilir; kullanıcı yorumları ve soru-cevap içeriklerinde ham `{!! ... !!}` kullanılmaz. | `Hafta10SecurityAndE2ETest::test_guvenlik_xss_yorumda_escape_edilir` |
| **SQL Injection (SQLi)** | ✅ Tamam | Tüm sorgular Eloquent ORM ve parametreli Query Builder ile çalıştırılır; `/arama` ve API filtreleri ham SQL birleştirme yapmaz. | `Hafta10SecurityAndE2ETest::test_guvenlik_sqli_arama_parametreli_calisir` |
| **Mass Assignment** | ✅ Tamam | Modellerde açık `$fillable` beyaz listesi tanımlıdır; `is_admin`, `id` gibi yetki alanları toplu atamada yok sayılır. | `User::$fillable`, `Product::$fillable`, `Hafta10SecurityAndE2ETest::test_guvenlik_mass_assignment_korumasi` |
| **Dosya Yükleme (MIME & Boyut)** | ✅ Tamam | Satıcı ürün görsel yüklemelerinde `image\|mimes:jpg,jpeg,png,webp\|max:2048` (2 MB sınırı) kuralı uygulanır. | `Seller\ProductController::store`, `Hafta10SecurityAndE2ETest::test_guvenlik_dosya_yukleme_tur_ve_boyut_denetimi` |
| **Giriş Rate Limit (Brute-Force)** | ✅ Tamam | `LoginRequest` içinde IP + e-posta anahtarıyla 5 başarısız denemeden sonra kilitleme; API login/register için `throttle:api-auth` (10/dk) ve genel API için `throttle:api` (60/dk). | `LoginRequest::ensureIsNotRateLimited`, `AppServiceProvider`, `Hafta10SecurityAndE2ETest::test_guvenlik_login_rate_limit_aktif` |
| **Kimlik Doğrulama & Yetkilendirme (RBAC/Policy)** | ✅ Tamam | `spatie/laravel-permission` rolleri (`admin`, `seller`, `customer`), `ProductPolicy`, `OrderPolicy`, `SubOrderPolicy`, `AddressPolicy`, `OrderReturnPolicy`, `ReviewPolicy`, `CategoryPolicy`. | `SellerProductAuthorizationTest`, `Hafta6FeatureTest`, `Hafta7FeatureTest`, `Hafta8FeatureTest`, `BonusHafta910Test` |
| **Durum Makinesi Bütünlüğü** | ✅ Tamam | `App\Enums\SubOrderStatus` üzerinden geçersiz durum geçişleri (`teslim_edildi` ➔ `hazirlaniyor`) reddedilir. | `Hafta10SecurityAndE2ETest::test_gecersiz_alt_siparis_durum_gecisi_reddedilir` |
| **Stok & Ödeme Güvenliği** | ✅ Tamam | `DB::transaction()` + `lockForUpdate()` ile yarış koşulu (race condition) koruması, `idempotency_key` ile mükerrer sipariş engeli, `decimal(10,2)` fiyat ve snapshot saklama. | `Hafta6FeatureTest` |
| **Canlı Ortam Sertleştirme** | ✅ Tamam | `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, HTTPS/TLS 1.2+, HSTS, `X-Frame-Options`, `X-Content-Type-Options`, `.env` ve gizli dosyaların Nginx üzerinden engellenmesi. | `.env.production.example`, `deploy/nginx-alsepete.conf` |
| **API Güvenliği (Sanctum)** | ✅ Tamam | Bearer token tabanlı `auth:sanctum`, standart JSON `401/403/404/422/429` yanıtları, yetkisiz sipariş erişim engeli (`403`). | `Hafta9ApiAndPerformanceTest` |
| **Gizli Bilgi Kontrolü** | ✅ Tamam | `.env` `.gitignore` içinde; depoda şifre/API anahtarı barındırılmaz. | `.env.example`, `.env.production.example` |
