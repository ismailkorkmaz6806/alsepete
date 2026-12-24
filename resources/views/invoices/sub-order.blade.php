<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Satıcı Faturası - {{ $subOrder->order?->order_number }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 24px; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #0f172a; margin: 0; }
        .meta { color: #64748b; font-size: 10px; margin-top: 4px; }
        .grid { width: 100%; margin-bottom: 18px; }
        .grid td { width: 50%; vertical-align: top; padding: 8px; background: #f8fafc; border: 1px solid #e2e8f0; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th { background: #4f46e5; color: #ffffff; text-align: left; padding: 8px; font-size: 10px; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .right { text-align: right; }
        .totals { width: 260px; margin-left: auto; margin-top: 16px; border-collapse: collapse; }
        .totals td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        .grand { font-weight: bold; font-size: 12px; color: #059669; border-top: 2px solid #0f172a; }
        .footer { margin-top: 28px; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">
            {{ $subOrder->order?->hide_prices_on_invoice ? 'AlSepete - Satıcı Hediye Fişi (Fiyatsız)' : 'AlSepete - Satıcı Alt Sipariş Faturası' }}
        </div>
        <div class="meta">
            Ana Sipariş No: <strong>{{ $subOrder->order?->order_number }}</strong> |
            Alt Sipariş: <strong>#{{ $subOrder->id }}</strong> |
            Tarih: {{ $subOrder->created_at?->format('d.m.Y H:i') }}
        </div>
    </div>

    @if($subOrder->order?->is_gift)
        <div style="background: #fdf2f8; border: 1px solid #fbcfe8; padding: 10px; margin-bottom: 14px;">
            <strong>Hediye Paketi Talebi</strong>
            @if($subOrder->order->gift_note)
                <br>Hediye Notu: <em>"{{ $subOrder->order->gift_note }}"</em>
            @endif
        </div>
    @endif

    <table class="grid">
        <tr>
            <td>
                <strong>Satıcı Mağaza</strong><br>
                {{ $subOrder->seller?->store_name }}<br>
                Vergi No: {{ $subOrder->seller?->tax_number ?? '-' }}<br>
                IBAN: {{ $subOrder->seller?->iban ?? '-' }}
            </td>
            <td>
                <strong>Alıcı / Teslimat Bilgisi</strong><br>
                {{ $subOrder->order?->user?->name ?? '-' }}<br>
                {{ $subOrder->order?->user?->email ?? '-' }}<br>
                @if(is_array($subOrder->order?->address))
                    {{ $subOrder->order->address['full_address'] ?? '' }}<br>
                    {{ $subOrder->order->address['district'] ?? '' }} / {{ $subOrder->order->address['city'] ?? '' }}
                @endif
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Ürün</th>
                <th class="right">Adet</th>
                <th class="right">Birim Fiyat</th>
                <th class="right">Tutar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subOrder->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->price, 2, ',', '.') }} TL</td>
                    <td class="right">{{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Brüt Toplam</td>
            <td class="right">{{ number_format($gross, 2, ',', '.') }} TL</td>
        </tr>
        <tr>
            <td>Platform Komisyonu</td>
            <td class="right">-{{ number_format($commission, 2, ',', '.') }} TL</td>
        </tr>
        <tr class="grand">
            <td>Satıcı Net Hakediş</td>
            <td class="right">{{ number_format($net, 2, ',', '.') }} TL</td>
        </tr>
    </table>

    <div class="footer">
        Bu belge AlSepete Pazaryeri Platformu tarafından {{ now()->format('d.m.Y H:i') }} tarihinde otomatik üretilmiştir.
    </div>
</body>
</html>
