# Windows Kurulum Kılavuzu (Windows 10 / 11) — AlSepete

Bu rehber, **AlSepete** projesini Windows bilgisayarınızda sıfırdan çalıştırmanız için adım adım hazırlanmıştır.

---

## 1. Gereksinimler

Projeyi çalıştırmak için aşağıdaki araçların kurulu olması gerekir:

| Araç | Önerilen Sürüm | İndirme / Kurulum |
|---|---|---|
| **PHP** | 8.2 veya 8.3+ | [Laragon](https://laragon.org/download/) *(önerilen)* veya [XAMPP](https://www.apachefriends.org/) |
| **Composer** | 2.x | [getcomposer.org](https://getcomposer.org/download/) |
| **Node.js & npm** | 18+ veya 20 LTS | [nodejs.org](https://nodejs.org/) |
| **Git** | Güncel | [git-scm.com](https://git-scm.com/download/win) |

> **Önemli PHP Eklentileri (`php.ini`):** `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `curl`, `intl`, `gd`, `fileinfo`, `zip` eklentilerinin başında `;` olmadan aktif olduğundan emin olun.

---

## 2. Projeyi Klonlama

PowerShell veya Komut İstemi'ni (CMD) açın ve projeyi indirin:

```powershell
git clone https://github.com/ismailkorkmaz6806/alsepete.git
cd alsepete
```

---

## 3. Bağımlılıkların Kurulması

```powershell
composer install
npm install
npm run build
```

---

## 4. Ortam Dosyası (.env) ve Uygulama Anahtarı

```powershell
copy .env.example .env
php artisan key:generate
```

SQLite veritabanı dosyasını oluşturun:

```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
```

*(İsteğe bağlı: `.env` içindeki `GEMINI_API_KEY` alanına kendi Google Gemini anahtarınızı yazabilirsiniz; boş bırakılsa bile AI Asistan yerel veritabanı ve SSS kurallarıyla çalışmaya devam eder.)*

---

## 5. Veritabanı Kurulumu ve Demo Verileri (Seed)

Tüm tabloları oluşturup 1 admin, 5 satıcı, 20 müşteri, 15 kategori ve 100 ürünü yüklemek için:

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
```

---

## 6. Projeyi Çalıştırma

```powershell
php artisan serve
```

Tarayıcınızda açın: **`http://127.0.0.1:8000`**

*(Kuyruklu e-postaları arka planda işlemek için ayrı bir terminalde `php artisan queue:work` çalıştırabilirsiniz.)*

---

## 7. Hazır Demo Hesapları (Şifre: `password`)

| Rol | E-Posta | Şifre | Panel Adresi |
|---|---|---|---|
| **Admin** | `admin@alsepete.com` | `password` | `/yonetim` ve `/admin` |
| **Satıcı 1** | `satici1@alsepete.com` | `password` | `/satici` |
| **Satıcı 2** | `satici2@alsepete.com` | `password` | `/satici` |
| **Müşteri 1** | `musteri1@alsepete.com` | `password` | `/` ve `/hesabim/siparisler` |
| **Müşteri 2** | `musteri2@alsepete.com` | `password` | `/` |

---

## 8. Testleri Çalıştırma

```powershell
php artisan test
.\vendor\bin\pint --test
```

## 9. Sık Karşılaşılan Windows Sorunları
- **`could not find driver (sqlite)` hatası:** `php.ini` dosyasında `;extension=pdo_sqlite` ve `;extension=sqlite3` satırlarının başındaki `;` işaretini kaldırıp terminali yeniden başlatın.
- **`storage:link` yetki hatası:** PowerShell'i **Yönetici olarak çalıştır (Run as Administrator)** ile açıp `php artisan storage:link` komutunu tekrar çalıştırın.
