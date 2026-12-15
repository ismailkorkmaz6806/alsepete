<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>AlSepete Satıcı Başvuru Sonucu</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px; color: #1e293b;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden;">
        <div style="background: {{ $decision === 'onayli' ? '#4f46e5' : '#e11d48' }}; color: #ffffff; padding: 24px 28px;">
            <h1 style="margin: 0; font-size: 20px;">AlSepete Pazaryeri</h1>
            <p style="margin: 6px 0 0; font-size: 13px; opacity: 0.9;">
                {{ $decision === 'onayli' ? 'Satıcı Başvurunuz Onaylandı' : 'Satıcı Başvuru Değerlendirmesi' }}
            </p>
        </div>

        <div style="padding: 28px; font-size: 14px; line-height: 1.6;">
            <p style="margin-top: 0;">Merhaba <strong>{{ $seller->user?->name ?? 'Değerli İş Ortağımız' }}</strong>,</p>

            @if($decision === 'onayli')
                <p>
                    <strong>{{ $seller->store_name }}</strong> mağazanız için yaptığınız satıcı başvurusu yöneticilerimiz tarafından
                    <strong style="color: #059669;">onaylanmıştır</strong>.
                </p>
                <p>
                    Artık Satıcı Mağaza Panelinize giriş yaparak ürünlerinizi ekleyebilir, sipariş ve kargo süreçlerinizi yönetebilir ve hakediş raporlarınızı takip edebilirsiniz.
                </p>
                <p style="margin: 24px 0;">
                    <a href="{{ url('/satici') }}" style="display: inline-block; background: #4f46e5; color: #ffffff; text-decoration: none; font-weight: bold; padding: 12px 20px; border-radius: 10px;">
                        Satıcı Paneline Git
                    </a>
                </p>
            @else
                <p>
                    <strong>{{ $seller->store_name }}</strong> mağazanız için yaptığınız satıcı başvurusu yapılan inceleme sonucunda
                    <strong style="color: #e11d48;">reddedilmiştir</strong>.
                </p>
                @if($reason)
                    <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 10px; padding: 12px 16px; margin: 16px 0; color: #9f1239;">
                        <strong>Açıklama:</strong> {{ $reason }}
                    </div>
                @endif
                <p>
                    Bilgilerinizi güncelledikten sonra bizimle yeniden iletişime geçebilirsiniz.
                </p>
            @endif

            <p style="margin-bottom: 0; color: #64748b; font-size: 12px;">
                AlSepete Pazaryeri Ekibi
            </p>
        </div>
    </div>
</body>
</html>
