# Final Sunum Rehberi & 15 Dakikalık Canlı Demo Akışı — AlSepete (v1.0)

## 🎯 Sunum Slayt Özeti (Önerilen 8 Slayt)

1. **Proje Vizyonu ve Problem:** Çok satıcılı pazaryeri (Amazon / Hepsiburada modeli), rol yapısı (`admin`, `seller`, `customer`).
2. **Mimari ve Veri Modeli:** Laravel 12, Livewire 3, Filament v3, SQLite/MySQL, 20 tablo, `decimal(10,2)`, snapshot ve `lockForUpdate()`.
3. **Müşteri Deneyimi:** Katalog, canlı varyant, Scout typo-toleranslı arama, sepet gruplama, kupon motoru, favoriler, çoklu dil (TR/EN) ve Gemini AI Asistan.
4. **Çok Satıcılı Sipariş & Ödeme:** iyzico sandbox + 3D Secure, 1 `orders` + satıcı başına `sub_orders`, idempotency, kuyruklu onay e-postası, PDF fatura.
5. **Satıcı Operasyonu:** Mağaza başvurusu, ürün CRUD, `ProductPolicy` (403), kargo takip, 14 günlük iade, canlı sipariş bildirimi, hakediş/komisyon raporu.
6. **Admin Yönetimi (Filament `/yonetim`):** KPI grafikleri, satıcı onay/red e-postası, kategori bazlı komisyon motoru, Excel/CSV çıktı.
7. **REST API & Performans:** Sanctum `/api/v1/*`, Postman koleksiyonu, `Cache` (< 15 DB sorgusu), bileşik veritabanı indeksleri.
8. **Güvenlik, Test ve CI/CD:** Güvenlik kontrol listesi, GitHub Actions CI (Pint + otomatik testler), canlı yayın yapılandırması (Nginx/Supervisor/Schedule).

---

## ⏱️ 15 Dakikalık Canlı Demo Akışı

### Demo Hesapları (Şifre: `password`)
| Rol | E-Posta |
|---|---|
| Admin | `admin@alsepete.com` |
| Satıcı 1 (TeknoMarket) | `satici1@alsepete.com` |
| Satıcı 2 | `satici2@alsepete.com` |
| Müşteri 1 | `musteri1@alsepete.com` |
| Müşteri 2 | `musteri2@alsepete.com` |

### Adım Adım Gösterim
1. **0:00 – 2:00 | Vitrin & Arama (Hafta 3–4 & 9):**
   - Ana sayfa (`/`) — banner slider, çok satanlar, yeni gelenler (Cache ile `< 15` sorgu).
   - Yazım hatalı arama (`/arama?q=ipone`) — Scout + Levenshtein toleranslı sonuç.
   - Dil değişimi (TR / EN) ve ürün detayında varyant seçimi + iyzico taksit tablosu + "Bu ürünü alanlar bunları da aldı" + Satıcıya Soru Sor.
2. **2:00 – 5:00 | Sepet, Kupon & Çok Satıcılı Ödeme (Hafta 5–6):**
   - `musteri1@alsepete.com` ile giriş (tek tıkla demo doldurma).
   - İki farklı satıcıdan ürün ekleyip `/sepet` sayfasında satıcı bazlı kargo gruplaması ve kupon indirimi.
   - `/checkout` üzerinde adres seçimi, Mesafeli Satış Sözleşmesi ve başarılı/3D Secure kart ile sipariş tamamlama.
   - `/hesabim/siparisler` altında 1 ana sipariş, 2 alt sipariş ve **"PDF Fatura İndir"** butonu (Bonus).
3. **5:00 – 8:00 | Satıcı Paneli, Durum Makinesi & İade/Yorum (Hafta 7 & Bonus):**
   - `satici1@alsepete.com` ile `/satici` — canlı sipariş bildirim zili (`SellerOrderNotifier`, Bonus).
   - `/satici/siparisler` — kargo firması + takip no girerek `kargoya_verildi` ➔ `teslim_edildi` geçişi ve **"PDF Fatura İndir"**.
   - Geçersiz geçiş (`teslim_edildi` ➔ `hazirlaniyor`) reddi.
   - `/satici/raporlar` — komisyon kesintisi, net hakediş ve CSV dışa aktarım.
   - `musteri1` hesabında teslim edilen ürüne doğrulanmış yorum & 14 günlük iade talebi akışı.
4. **8:00 – 11:00 | Filament Admin Paneli (Hafta 8):**
   - `admin@alsepete.com` ile `/yonetim` — Ciro, Sipariş, Komisyon KPI kartları, son 7 gün ve en çok satanlar grafikleri.
   - Bekleyen satıcı başvuru onay/red ekranı ve Excel/CSV sipariş çıktısı.
5. **11:00 – 13:00 | REST API (Hafta 9):**
   - `docs/AlSepete-API.postman_collection.json` ile: `POST /api/v1/auth/login` ➔ `POST /api/v1/cart/items` ➔ `GET /api/v1/orders`.
   - Yetkisiz istekte standart JSON `401/403` yanıtı.
6. **13:00 – 15:00 | Testler, Güvenlik & CI/CD (Hafta 10):**
   - Terminalde `php artisan test` ve `./vendor/bin/pint --test` çıktısı.
   - `.github/workflows/ci.yml`, `deploy/nginx-alsepete.conf`, `deploy/supervisor-alsepete-worker.conf` ve `docs/guvenlik-kontrol-listesi.md` dosyalarının gösterimi.

---

## ⭐ Tamamlanan Bonus Görevler
- Satıcıya soru sor ve cevap sistemi (`+2`)
- "Bu ürünü alanlar bunları da aldı" çapraz öneri (`+2`)
- Çoklu dil desteği TR / EN (`+2`)
- iyzico taksit seçenekleri tablosu (`+2`)
- Fiyat düşünce favoriye ekleyene e-posta (`+2`)
- Yeni sipariş gelince satıcıya canlı bildirim (`+2`)
- Satıcı ve müşteri için PDF fatura üretme (`+2`)
