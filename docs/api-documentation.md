# AlSepete REST API v1 Dokümantasyonu

Base URL: `http://127.0.0.1:8000/api/v1`

Tüm yanıtlar JSON formatındadır. Korunan uç noktalar için **Laravel Sanctum** Bearer token gerekir:

```http
Authorization: Bearer <token>
Accept: application/json
```

## Rate Limiting
- Genel API: dakikada **60 istek** (`throttle:api`)
- Auth (login / register): dakikada **10 istek** (`throttle:api-auth`)

## Uç Noktalar

| Metot | Yol | Yetki | Açıklama |
|---|---|---|---|
| `POST` | `/auth/register` | Herkese Açık | Yeni müşteri hesabı oluşturur ve token döner (`201`) |
| `POST` | `/auth/login` | Herkese Açık | Giriş yapar ve Sanctum Bearer token döner (`200`) |
| `GET` | `/auth/me` | Bearer Token | Aktif kullanıcı bilgisi ve rollerini döner |
| `POST` | `/auth/logout` | Bearer Token | Aktif token'ı iptal eder |
| `GET` | `/categories` | Herkese Açık | Önbellekli (Cache) hiyerarşik kategori ağacını döner |
| `GET` | `/products` | Herkese Açık | Sayfalanmış ürünler (`q`, `category`, `brand`, `min`, `max`, `sort`) |
| `GET` | `/products/{slug}` | Herkese Açık | Tekil aktif ürün detayı ve varyantları |
| `GET` | `/cart` | Bearer Token | Kullanıcının satıcı bazlı gruplanmış sepeti |
| `POST` | `/cart/items` | Bearer Token | Sepete ürün varyantı ekler (`variant_id`, `quantity`) |
| `PATCH` | `/cart/items/{id}` | Bearer Token | Sepet kalem adedini günceller |
| `DELETE` | `/cart/items/{id}` | Bearer Token | Sepet kalemini siler |
| `GET` | `/orders` | Bearer Token | Kullanıcının sayfalanmış sipariş listesi |
| `GET` | `/orders/{order_number}` | Bearer Token | Sipariş detayı (`OrderPolicy` — başkası `403`) |

## Standart Hata Formatı

```json
{
  "success": false,
  "message": "Doğrulama hatası.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

- `401`: Geçersiz veya eksik Bearer token
- `403`: Yetkisiz erişim (Policy reddi)
- `404`: Kaynak bulunamadı
- `422`: Doğrulama veya stok sınırı hatası
- `429`: İstek hızı limiti aşıldı

## Postman Koleksiyonu
[AlSepete-API.postman_collection.json](./AlSepete-API.postman_collection.json) dosyasını Postman'e içe aktarın. `Auth - Login` isteği başarıyla çalıştığında `{{token}}` değişkeni otomatik kaydedilir.
