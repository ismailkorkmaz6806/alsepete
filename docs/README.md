# AlSepete — Dokümantasyon Merkezi (`docs/`)

Bu klasör, **AlSepete** çok satıcılı e-ticaret pazaryeri projesinin kurulum kılavuzlarını, mimari diyagramlarını, teknik proje raporunu, API belgelerini ve güvenlik kontrol listesini içerir.

---

## 💻 İşletim Sistemine Göre Kurulum Kılavuzları

Projeyi kendi bilgisayarınızda sıfırdan çalıştırmak için işletim sisteminize uygun rehberi seçin:

| İşletim Sistemi | Kurulum Rehberi | Özet İçerik |
|---|---|---|
| **Windows (10 / 11)** | [`kurulum-windows.md`](kurulum-windows.md) | Laragon / XAMPP, PHP 8.3 eklentileri, Composer, SQLite, `migrate:fresh --seed`, sorun giderme |
| **Linux (Ubuntu / Debian)** | [`kurulum-linux.md`](kurulum-linux.md) | `apt` PHP 8.3 & eklentiler, Composer, Node.js, izinler, Nginx + Supervisor + Cron canlı yayın |
| **macOS (Apple Silicon / Intel)** | [`kurulum-macos.md`](kurulum-macos.md) | Homebrew / Laravel Herd, PHP 8.3, Composer, Node.js, hızlı başlatma |

---

## 🗺️ Diyagramlar ve Proje Raporu

| Doküman | Açıklama |
|---|---|
| **[Proje Final Raporu](proje-raporu.md)** | Amaç, kapsam, 3 zorunlu mimari kural, 10 haftalık özet, güvenlik, test/performans metrikleri ve sonuç |
| **[Sistem Akış Diyagramı (Flowchart)](sistem-akis-diyagrami.md)** | Uygulama açılışı, kayıt/giriş doğrulaması ve Müşteri / Satıcı / Admin / API akış şeması |
| **[Görsel ER Diyagramı (Mermaid)](er-diyagrami.md)** | Final `v1.1` veritabanının tüm tabloları ve ilişkileri (GitHub üzerinde doğrudan görüntülenir) |
| **[ER Diyagramı Kaynak (DBML)](er-diagram.dbml)** | [dbdiagram.io](https://dbdiagram.io) uyumlu güncel `v1.1` DBML şeması |
| **[Arayüz Tel Çerçevesi (Wireframe)](wireframe.md)** | Vitrin ve temel ekran yerleşim tasarımı |

---

## 🔐 API, Güvenlik, Kanban ve Sunum Belgeleri

| Doküman | Açıklama |
|---|---|
| **[REST API Dokümantasyonu](api-documentation.md)** | Laravel Sanctum `/api/v1/*` uç noktaları, Bearer token ve hata kodları |
| **[Postman Koleksiyonu](AlSepete-API.postman_collection.json)** | Doğrudan Postman'a aktarılabilir hazır API test koleksiyonu |
| **[Güvenlik Kontrol Listesi](guvenlik-kontrol-listesi.md)** | CSRF, XSS, SQLi, Mass Assignment, dosya yükleme, rate limit, Policy ve HTTPS doğrulamaları |
| **[10 Haftalık Kanban Yol Haritası](kanban-tasks.md)** | Hafta 1–10 ve tüm bonus görevlerin tamamlanma durumu |
| **[Final Sunum Rehberi](final-sunum-rehberi.md)** | 15 dakikalık canlı demo akışı ve slayt taslağı |
