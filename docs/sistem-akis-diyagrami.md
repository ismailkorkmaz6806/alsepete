# Sistem Akış Diyagramı (Application Flowchart) — AlSepete

Bu diyagram, **AlSepete** pazaryeri uygulamasının açılışından kimlik doğrulamaya ve **Müşteri / Satıcı / Admin** panellerindeki tüm uçtan uca işlemlere kadar tam çalışma akışını gösterir.

```mermaid
flowchart TD
    A(["Uygulama Açılır (3D Mağaza Giriş Animasyonu)"]) --> B{"Hesabı var mı?"}

    B -->|Hayır| C["Kayıt Ol (/register)"]
    C --> D["Kullanıcı bilgilerini girer"]
    D --> E["Sisteme bağlanılır & doğrulanır"]
    E --> F{"Bilgiler geçerli mi?"}
    F -->|Hayır| G["Türkçe hata mesajı gösterilir"]
    G --> C
    F -->|Evet| H["Hesap oluşturulur & misafir sepeti birleştirilir"]
    H --> I["Giriş Yap (/login)"]

    B -->|Evet| I
    I --> J["E-posta & şifre girer (Rate Limit: 5 deneme)"]
    J --> K["Sisteme bağlanılır"]
    K --> L{"Giriş başarılı mı?"}
    L -->|Hayır| M["Hata mesajı gösterilir"]
    M --> I

    L -->|Evet| N{"Kullanıcı Rolü Nedir?"}

    %% MÜŞTERİ PANELİ
    N -->|Müşteri| P1["Müşteri Vitrin & Hesap Paneli"]
    P1 --> C1["Ürün Ara & Filtrele (/arama?q=...)"]
    C1 --> C1a["Yazım hatası toleranslı Scout arama"]
    C1 --> C1b["Yan yana kıyasla (/karsilastir)"]

    P1 --> C2["Ürün Detay (/urun/{slug})"]
    C2 --> C2a["Varyant seç & 6 banka taksit tablosu"]
    C2 --> C2b["AI Yorum Özeti & Satıcıya Soru Sor"]
    C2 --> C2c["Birlikte Al paket sepet & Favori"]

    P1 --> C3["Oyunlaştırma & Puan Cüzdanı"]
    C3 --> C3a["3D Şans Çarkı (Günde 1 ödül)"]
    C3 --> C3b["Oyun Merkezi (/oyunlar - Günde 1 oyun)"]
    C3 --> C3c["AlSepete Puanım (/hesabim/puanlarim)"]

    P1 --> C4["Çok Satıcılı Sepet & Ödeme (/checkout)"]
    C4 --> C4a["Kupon + Puan + Hediye Paketi seç"]
    C4 --> C4b["iyzico 3D Secure & lockForUpdate stok"]
    C4b --> C4c["1 Ana Sipariş + Satıcı Alt Siparişleri"]
    C4c --> C4d["PDF Fatura / Fiyatsız Hediye Fişi"]
    C4c --> C4e["Görsel Kargo Takip (/siparis-takip)"]
    C4c --> C4f["14 Günlük İade & Doğrulanmış Yorum"]

    %% SATICI PANELİ
    N -->|Onaylı Satıcı| P2["Satıcı Mağaza Paneli (/satici)"]
    P2 --> S1["Ürün Yönetimi (CRUD & ProductPolicy 403)"]
    S1 --> S1a["Hızlı stok & Aktif/Pasif anahtarı"]
    P2 --> S2["Alt Sipariş & Kargo Yönetimi"]
    S2 --> S2a["Canlı sipariş bildirimi & PDF fatura"]
    S2 --> S2b["Durum Makinesi (Enum) & Kargo takip no"]
    P2 --> S3["İade Onay/Red & Soru-Cevap"]
    P2 --> S4["Hakediş & Komisyon Raporu (CSV)"]
    P2 --> S5["Mağaza Vitrini (/magaza/{slug}) & Karne"]

    %% ADMİN PANELİ
    N -->|Admin| P3["Filament Admin Paneli (/yonetim)"]
    P3 --> A1["KPI Kartları & Ciro/Satış Grafikleri"]
    P3 --> A2["Satıcı Başvuru Onay / Red (+ E-posta)"]
    P3 --> A3["Kategori & Komisyon Oranı Yönetimi"]
    P3 --> A4["Tüm Siparişler & Excel/CSV Dışa Aktarım"]
```

---

## REST API Akışı (`/api/v1`)

```mermaid
flowchart LR
    M1["İstemci / Postman"] --> M2["POST /api/v1/auth/login"]
    M2 --> M3{"Kimlik Doğru mu?"}
    M3 -->|Hayır| M4["422 / 401 Standart JSON Hata"]
    M3 -->|Evet| M5["Sanctum Bearer Token"]
    M5 --> M6["GET /api/v1/products & /categories"]
    M5 --> M7["POST /api/v1/cart/items"]
    M5 --> M8["GET /api/v1/orders (Policy 403 korumalı)"]
```
