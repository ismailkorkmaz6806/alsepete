# Linux Kurulum Kılavuzu (Ubuntu / Debian) — AlSepete

Bu rehber, **AlSepete** projesini Ubuntu/Debian tabanlı Linux sistemlerde yerel geliştirme veya canlı sunucu ortamında çalıştırmanız için hazırlanmıştır.

---

## 1. Sistem Paketlerinin Kurulumu (Ubuntu 22.04 / 24.04)

```bash
sudo apt update
sudo apt install -y git curl unzip sqlite3 \
  php8.3 php8.3-cli php8.3-fpm php8.3-sqlite3 php8.3-mysql \
  php8.3-mbstring php8.3-xml php8.3-curl php8.3-intl php8.3-gd php8.3-zip
```

**Composer Kurulumu:**
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**Node.js (v20 LTS) Kurulumu:**
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
```

---

## 2. Projeyi Klonlama ve Bağımlılıkları Yükleme

```bash
git clone https://github.com/ismailkorkmaz6806/alsepete.git
cd alsepete
composer install
npm install && npm run build
```

---

## 3. Ortam Değişkenleri ve Veritabanı

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
```

Klasör izinlerini doğrulayın:
```bash
chmod -R 775 storage bootstrap/cache
```

---

## 4. Geliştirme Sunucusunu Başlatma

```bash
php artisan serve
```

Tarayıcıda açın: **`http://127.0.0.1:8000`**

*(Opsiyonel kuyruk çalıştırıcı için ayrı terminalde: `php artisan queue:work`)*

---

## 5. Test ve Kod Kalitesi Doğrulaması

```bash
./vendor/bin/pint --test
php artisan test
php artisan schedule:list
```

---

## 6. Canlı Sunucu (Production) Kurulumu

Proje içerisinde hazır canlı yayın yapılandırma dosyaları yer almaktadır:
- Ortam ayarları: [`.env.production.example`](../.env.production.example) (`APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`)
- Nginx (HTTPS + TLS 1.2/1.3 + HSTS): [`deploy/nginx-alsepete.conf`](../deploy/nginx-alsepete.conf)
- Supervisor (Queue Worker): [`deploy/supervisor-alsepete-worker.conf`](../deploy/supervisor-alsepete-worker.conf)
- Crontab (Zamanlanmış görevler):
  ```cron
  * * * * * cd /var/www/alsepete && php artisan schedule:run >> /dev/null 2>&1
  ```

---

## 7. Hazır Demo Hesapları (Şifre: `password`)

- **Admin:** `admin@alsepete.com` (`/yonetim` ve `/admin`)
- **Satıcı 1:** `satici1@alsepete.com` (`/satici`)
- **Satıcı 2:** `satici2@alsepete.com` (`/satici`)
- **Müşteri 1:** `musteri1@alsepete.com` (`/`)
- **Müşteri 2:** `musteri2@alsepete.com` (`/`)
