<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ReviewSummaryService
{
    /**
     * Doğrulanmış yorumlardan akıllı özet (memnuniyet oranı, artılar & eksiler) üretir.
     *
     * @return array{total: int, positive_percent: int, avg_rating: float, summary_text: string, pros: array<string>, cons: array<string>}
     */
    public static function summarize(Collection $reviews): array
    {
        $total = $reviews->count();
        if ($total === 0) {
            return [
                'total' => 0,
                'positive_percent' => 0,
                'avg_rating' => 0.0,
                'summary_text' => '',
                'pros' => [],
                'cons' => [],
            ];
        }

        $avgRating = round((float) $reviews->avg('rating'), 1);
        $positiveCount = $reviews->filter(fn ($r) => (int) $r->rating >= 4)->count();
        $positivePercent = (int) round(($positiveCount / $total) * 100);

        $proKeywords = [
            'Hızlı Kargo & Teslimat' => ['kargo', 'hızlı', 'erken', 'teslim', 'paketleme', 'özenli'],
            'Yüksek Malzeme Kalitesi' => ['kalite', 'kaliteli', 'sağlam', 'orijinal', 'harika', 'mükemmel', 'bayıldım'],
            'Fiyat / Performans Başarısı' => ['fiyat', 'uygun', 'performans', 'değer', 'indirim'],
            'Birebir Görseldeki Gibi' => ['görsel', 'aynı', 'tam', 'beklediğim', 'tavsiye'],
        ];

        $conKeywords = [
            'Kargo Süresi Değişkenliği' => ['geç', 'gecikti', 'yavaş'],
            'Beden / Ölçü Hassasiyeti' => ['dar', 'bol', 'küçük', 'büyük', 'beden'],
            'Paketleme İyileştirilebilir' => ['ezik', 'hasar', 'kutu', 'yırtık'],
        ];

        $positiveText = mb_strtolower($reviews->filter(fn ($r) => (int) $r->rating >= 4)->pluck('comment')->filter()->implode(' '));
        $negativeText = mb_strtolower($reviews->filter(fn ($r) => (int) $r->rating <= 3)->pluck('comment')->filter()->implode(' '));

        $pros = [];
        foreach ($proKeywords as $label => $words) {
            foreach ($words as $w) {
                if (str_contains($positiveText, $w)) {
                    $pros[] = $label;
                    break;
                }
            }
        }
        if (empty($pros) && $positiveCount > 0) {
            $pros = ['Doğrulanmış Alıcı Memnuniyeti', 'Beklentiyi Karşılayan Ürün'];
        }

        $cons = [];
        foreach ($conKeywords as $label => $words) {
            foreach ($words as $w) {
                if (str_contains($negativeText, $w)) {
                    $cons[] = $label;
                    break;
                }
            }
        }
        if (empty($cons) && $positiveCount < $total) {
            $cons = ['Bazı alıcılar beklentisine göre ortalama puan verdi'];
        }

        $summaryText = match (true) {
            $positivePercent >= 85 => "Doğrulanmış alıcıların %{$positivePercent}'i bu ürünü yüksek memnuniyetle tavsiye ediyor.",
            $positivePercent >= 60 => "Alıcıların %{$positivePercent}'i üründen memnun; genel kullanıcı deneyimi olumlu yönde.",
            default => "Alıcı yorumları karışık (%{$positivePercent} olumlu); satın almadan önce detay yorumları incelemeniz önerilir.",
        };

        return [
            'total' => $total,
            'positive_percent' => $positivePercent,
            'avg_rating' => $avgRating,
            'summary_text' => $summaryText,
            'pros' => array_slice($pros, 0, 3),
            'cons' => array_slice($cons, 0, 2),
        ];
    }
}
