<?php

namespace App\Http\Controllers;

use App\Services\CompareService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompareController extends Controller
{
    public function index(): View
    {
        $products = CompareService::getProducts();

        $lowestPrice = $products->map(fn ($p) => (float) $p->min_price)->filter(fn ($v) => $v > 0)->min();
        $highestRating = $products->map(fn ($p) => round((float) ($p->avg_rating ?? 0), 1))->filter(fn ($v) => $v > 0)->max();

        return view('compare.index', compact('products', 'lowestPrice', 'highestRating'));
    }

    public function remove(int $productId): RedirectResponse
    {
        CompareService::remove($productId);

        return redirect()->route('compare.index');
    }

    public function clear(): RedirectResponse
    {
        CompareService::clear();

        return redirect()->route('compare.index');
    }
}
