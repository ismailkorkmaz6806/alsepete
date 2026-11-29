<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Onayı - {{ $order->order_number }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px; }
        .card { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #ffffff; padding: 32px 24px; text-align: center; }
        .content { padding: 24px; }
        .info-box { background: #f1f5f9; border-radius: 12px; padding: 16px; margin-bottom: 20px; font-size: 14px; }
        .seller-section { border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 16px; }
        .item-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #e2e8f0; font-size: 13px; }
        .totals-table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 14px; }
        .totals-table td { padding: 6px 0; }
        .grand-total { font-size: 18px; font-weight: bold; color: #4f46e5; border-top: 2px solid #e2e8f0; }
        .footer { text-align: center; font-size: 12px; color: #64748b; padding: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">🎉 Siparişiniz Alındı!</h1>
            <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 14px;">Sipariş Numaranız: <strong>{{ $order->order_number }}</strong></p>
        </div>

        <div class="content">
            <p>Merhaba <strong>{{ $order->user->name }}</strong>,</p>
            <p>AlSepete üzerinden vermiş olduğunuz sipariş başarıyla alınmış ve onaylanmıştır. Siparişiniz satıcılarımıza iletilmiş olup en kısa sürede kargolanacaktır.</p>

            <div class="info-box">
                <h4 style="margin: 0 0 8px 0; color: #0f172a;">📍 Teslimat Adresi</h4>
                <div><strong>{{ $order->address['title'] ?? 'Adres' }}</strong> - {{ $order->address['recipient_name'] ?? $order->user->name }}</div>
                <div>{{ $order->address['full_address'] ?? '' }}</div>
                <div>{{ $order->address['district'] ?? '' }} / {{ $order->address['city'] ?? '' }}</div>
            </div>

            <h3 style="color: #0f172a; margin-bottom: 12px;">📦 Sipariş Kalemleri (Çok Satıcılı)</h3>

            @foreach($order->subOrders as $subOrder)
                <div class="seller-section">
                    <div style="font-weight: bold; color: #4338ca; margin-bottom: 8px; font-size: 14px;">
                        🏪 Satıcı: {{ $subOrder->seller->store_name ?? 'AlSepete Satıcısı' }} 
                        <span style="font-size: 11px; font-weight: normal; background: #e0e7ff; color: #3730a3; padding: 2px 8px; border-radius: 9999px;">Durum: {{ ucfirst(str_replace('_', ' ', $subOrder->status)) }}</span>
                    </div>

                    @foreach($subOrder->items as $item)
                        <div class="item-row">
                            <div>
                                <strong>{{ $item->product_name }}</strong>
                                <div style="color: #64748b; font-size: 12px;">{{ $item->quantity }} adet × {{ number_format($item->price, 2, ',', '.') }} TL</div>
                            </div>
                            <div style="font-weight: 600;">
                                {{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <table class="totals-table">
                <tr>
                    <td>Ara Toplam:</td>
                    <td style="text-align: right; font-weight: 600;">{{ number_format($order->subtotal, 2, ',', '.') }} TL</td>
                </tr>
                @if($order->discount > 0)
                    <tr style="color: #16a34a;">
                        <td>Kupon İndirimi:</td>
                        <td style="text-align: right; font-weight: 600;">-{{ number_format($order->discount, 2, ',', '.') }} TL</td>
                    </tr>
                @endif
                <tr>
                    <td>Kargo Ücreti:</td>
                    <td style="text-align: right; font-weight: 600;">{{ $order->shipping > 0 ? number_format($order->shipping, 2, ',', '.') . ' TL' : 'Ücretsiz' }}</td>
                </tr>
                <tr class="grand-total">
                    <td style="padding-top: 10px;">Toplam Tutar:</td>
                    <td style="text-align: right; padding-top: 10px;">{{ number_format($order->total, 2, ',', '.') }} TL</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Bizi tercih ettiğiniz için teşekkür ederiz.<br>AlSepete Pazaryeri Platformu</p>
        </div>
    </div>
</body>
</html>
