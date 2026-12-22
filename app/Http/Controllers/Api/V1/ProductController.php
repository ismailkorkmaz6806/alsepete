<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ProductSearchService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(Request $request, ProductSearchService $searchService): AnonymousResourceCollection
    {
        $query = Product::with(['seller', 'category', 'brand', 'variants', 'media'])
            ->where('status', 'aktif');

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $ids = $searchService->findMatchingProductIds($q);
            $query->whereIn('id', empty($ids) ? [0] : $ids);
        }

        if ($category = $request->query('category')) {
            if (is_numeric($category)) {
                $query->where('category_id', (int) $category);
            } else {
                $query->whereHas('category', fn ($c) => $c->where('slug', $category));
            }
        }

        if ($brand = $request->query('brand')) {
            if (is_numeric($brand)) {
                $query->where('brand_id', (int) $brand);
            } else {
                $query->whereHas('brand', fn ($b) => $b->where('slug', $brand));
            }
        }

        if ($request->filled('min')) {
            $min = (float) $request->query('min');
            $query->whereHas('variants', fn ($v) => $v->whereRaw('COALESCE(discount_price, price) >= ?', [$min]));
        }

        if ($request->filled('max')) {
            $max = (float) $request->query('max');
            $query->whereHas('variants', fn ($v) => $v->whereRaw('COALESCE(discount_price, price) <= ?', [$max]));
        }

        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy(
                ProductVariant::select('price')
                    ->whereColumn('product_variants.product_id', 'products.id')
                    ->orderBy('price', 'asc')
                    ->limit(1),
                'asc'
            ),
            'price_desc' => $query->orderBy(
                ProductVariant::select('price')
                    ->whereColumn('product_variants.product_id', 'products.id')
                    ->orderBy('price', 'desc')
                    ->limit(1),
                'desc'
            ),
            default => $query->orderByDesc('created_at'),
        };

        return ProductResource::collection($query->paginate(15)->withQueryString());
    }

    public function show(string $slug): ProductResource
    {
        $product = Product::with(['seller', 'category', 'brand', 'variants', 'media'])
            ->where('status', 'aktif')
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProductResource($product);
    }
}
