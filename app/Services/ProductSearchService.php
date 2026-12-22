<?php

namespace App\Services;

use App\Models\Product;

class ProductSearchService
{
    /**
     * Laravel Scout (database/Meilisearch) + yazım hatasına toleranslı (Levenshtein) arama.
     *
     * @return array<int, int>
     */
    public function findMatchingProductIds(string $query): array
    {
        $q = trim($query);
        if ($q === '') {
            return [];
        }

        // 1. Laravel Scout tam metin arama (aktif ürünler)
        $scoutIds = [];
        try {
            $scoutIds = Product::search($q)->keys()->all();
        } catch (\Throwable $e) {
            $scoutIds = [];
        }

        // 2. Marka adı + LIKE eşleşmeleri (SQLite & MySQL uyumlu)
        $likeIds = Product::where('status', 'aktif')
            ->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$q}%"));
            })
            ->pluck('id')
            ->all();

        $merged = array_values(array_unique(array_merge($scoutIds, $likeIds)));

        if (! empty($merged) || mb_strlen($q) < 3) {
            return array_map('intval', $merged);
        }

        // 3. Yazım hatasına toleranslı fallback (örn: "ipone" -> "iPhone", "kulaklk" -> "Kulaklık")
        $tokens = array_values(array_filter(
            preg_split('/\s+/u', mb_strtolower($q, 'UTF-8')) ?: [],
            fn ($t) => mb_strlen($t) >= 3
        ));

        if (empty($tokens)) {
            return [];
        }

        $candidates = Product::where('status', 'aktif')
            ->with('brand:id,name')
            ->get(['id', 'name', 'brand_id']);

        $fuzzyIds = [];
        foreach ($candidates as $product) {
            $haystack = mb_strtolower(($product->getRawOriginal('name') ?? $product->name).' '.($product->brand?->name ?? ''), 'UTF-8');
            $words = array_filter(preg_split('/[\s\-\/(),.]+/u', $haystack) ?: []);

            foreach ($tokens as $token) {
                $matched = false;
                $asciiToken = $this->normalizeAscii($token);
                foreach ($words as $word) {
                    $asciiWord = $this->normalizeAscii($word);
                    if (strlen($asciiWord) < 3) {
                        continue;
                    }

                    $maxDist = strlen($asciiToken) >= 6 ? 2 : 1;
                    if (levenshtein($asciiToken, $asciiWord) <= $maxDist) {
                        $matched = true;
                        break;
                    }

                    similar_text($asciiToken, $asciiWord, $percent);
                    if ($percent >= 72) {
                        $matched = true;
                        break;
                    }
                }

                if ($matched) {
                    $fuzzyIds[] = (int) $product->id;
                    break;
                }
            }
        }

        return array_values(array_unique($fuzzyIds));
    }

    private function normalizeAscii(string $value): string
    {
        return str_replace(
            ['ç', 'ğ', 'ı', 'i̇', 'ö', 'ş', 'ü'],
            ['c', 'g', 'i', 'i', 'o', 's', 'u'],
            mb_strtolower($value, 'UTF-8')
        );
    }
}
