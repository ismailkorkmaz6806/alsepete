<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Faturası - {{ $order->order_number }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 24px; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #0f172a; margin: 0; }
        .meta { color: #64748b; font-size: 10px; margin-top: 4px; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; margin-bottom: 16px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th { background: #4f46e5; color: #ffffff; text-align: left; padding: 8px; font-size: 10px; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .right { text-align: right; }
        .totals { width: 260px; margin-left: auto; margin-top: 16px; border-collapse: collapse; }
        .totals td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        .grand { font-weight: bold; font-size: 13px; color: #4f46e5; border-top: 2px solid #0f172a; }
        .footer { margin-top: 28px; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">AlSepete - E-Arşiv Sipariş Özeti & Fatura</div>
        <div class="meta">
            Sipariş No: <strong>{{ $order->order_number }}</strong> |
            Tarih: {{ $order->created_at?->format('d.m.Y H:i') }} |
            Ödeme Durumu: {{ strtoupper($order->payment_status) }}
        </div>
    </div>

    <div class="box">
        <strong>Müşteri & Teslimat Adresi</strong><br>
        {{ $order->user?->name ?? '-' }} ({{ $order->user?->email ?? '-' }})<br>
        @if(is_array($order->address))
            {{ $order->address['title'] ?? '' }} - {{ $order->address['full_address'] ?? '' }}<br>
            {{ $order->address['district'] ?? '' }} / {{ $order->address['city'] ?? '' }}
        @endif
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Satıcı Mağaza</th>
                <th>Ürün</th>
                <th class="right">Adet</th>
                <th class="right">Birim Fiyat</th>
                <th class="right">Toplam</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->subOrders as $subOrder)
                @foreach($subOrder->items as $item)
                    <tr>
                        <td>{{ $subOrder->seller?->store_name ?? '-' }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right">{{ number_format($item->price, 2, ',', '.') }} TL</td>
                        <td class="right">{{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Ara Toplam</td>
            <td class="right">{{ number_format($order->subtotal, 2, ',', '.') }} TL</td>
        </tr>
        <tr>
            <td>İndirim</td>
            <td class="right">-{{ number_format($order->discount, 2, ',', '.') }} TL</td>
        </tr>
        <tr>
            <td>Kargo</td>
            <td class="right">{{ number_format($order->shipping, 2, ',', '.') }} TL</td>
        </tr>
        <tr class="grand">
            <td>Genel Toplam</td>
            <td class="right">{{ number_format($order->total, 2, ',', '.') }} TL</td>
        </tr>
    </table>

    <div class="footer">
        AlSepete Çok Satıcılı E-Ticaret Pazaryeri Platformu &bull; {{ now()->format('d.m.Y H:i') }}
    </div>
</body>
</html>
