# macOS Kurulum Kılavuzu (Apple Silicon & Intel) — AlSepete

Bu rehber, **AlSepete** projesini macOS bilgisayarınızda Homebrew veya Laravel Herd kullanarak hızlıca kurup çalıştırmanız için hazırlanmıştır.

---

## 1. Gereksinimlerin Kurulumu (Homebrew)

Homebrew kurulu değilse:
```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

PHP 8.3, Composer, Node.js ve Git kurulumu:
```bash
brew install php@8.3 composer node git
brew link --force --overwrite php@8.3
```

Sürümleri doğrulayın:
```bash
php -v
composer -V
node -v
```

*(Alternatif: Tek tıkla PHP + Composer + Nginx kurulumu için [Laravel Herd](https://herd.laravel.com/) uygulamasını da kullanabilirsiniz.)*

---

## 2. Projeyi Klonlama ve Bağımlılıkları Yükleme

```bash
git clone https://github.com/ismailkorkmaz6806/alsepete.git
cd alsepete
composer install
npm install
npm run build
```

---

## 3. Ortam Dosyası ve Veritabanı Kurulumu

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
```

---

## 4. Uygulamayı Başlatma

```bash
php artisan serve
```

Tarayıcınızda açın: **`http://127.0.0.1:8000`**

*(Asenkron e-posta kuyruğu için ayrı bir terminal sekmesinde `php artisan queue:work` çalıştırabilirsiniz.)*

---

## 5. Test ve Kod Standardı Kontrolü

```bash
./vendor/bin/pint --test
php artisan test
```

---

## 6. Hazır Demo Hesapları (Şifre: `password`)

| Rol | E-Posta | Şifre | Panel |
|---|---|---|---|
| **Admin** | `admin@alsepete.com` | `password` | `/yonetim` ve `/admin` |
| **Satıcı 1** | `satici1@alsepete.com` | `password` | `/satici` |
| **Satıcı 2** | `satici2@alsepete.com` | `password` | `/satici` |
| **Müşteri 1** | `musteri1@alsepete.com` | `password` | `/` |
| **Müşteri 2** | `musteri2@alsepete.com` | `password` | `/` |
