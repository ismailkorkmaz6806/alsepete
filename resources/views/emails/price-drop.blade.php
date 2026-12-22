<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Fiyat Düştü Bildirimi</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px; color: #1e293b;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden;">
        <div style="background: #4f46e5; color: #ffffff; padding: 22px 26px;">
            <h1 style="margin: 0; font-size: 20px;">AlSepete Fiyat Alarmı</h1>
            <p style="margin: 6px 0 0; font-size: 13px; opacity: 0.9;">Favorilerinize eklediğiniz üründe indirim var!</p>
        </div>

        <div style="padding: 26px; font-size: 14px; line-height: 1.6;">
            <h2 style="margin-top: 0; font-size: 18px; color: #0f172a;">{{ $product->name }}</h2>

            @if($variant->color || $variant->size)
                <p style="color: #64748b; font-size: 13px; margin-top: -8px;">
                    Seçenek: {{ implode(' / ', array_filter([$variant->color, $variant->size])) }}
                </p>
            @endif

            <div style="background: #f1f5f9; border-radius: 12px; padding: 16px; margin: 18px 0;">
                <div style="color: #64748b; font-size: 13px; text-decoration: line-through;">
                    Eski Fiyat: {{ number_format($oldPrice, 2, ',', '.') }} TL
                </div>
                <div style="color: #059669; font-size: 22px; font-weight: bold; margin-top: 4px;">
                    Yeni Fiyat: {{ number_format($newPrice, 2, ',', '.') }} TL
                </div>
            </div>

            <p style="margin: 22px 0;">
                <a href="{{ route('products.show', $product->slug) }}" style="display: inline-block; background: #4f46e5; color: #ffffff; text-decoration: none; font-weight: bold; padding: 12px 20px; border-radius: 10px;">
                    Ürünü Hemen İncele
                </a>
            </p>

            <p style="margin-bottom: 0; color: #94a3b8; font-size: 12px;">
                Bu e-posta AlSepete favori listenizdeki fiyat değişiklikleri için gönderilmiştir.
            </p>
        </div>
    </div>
</body>
</html>
