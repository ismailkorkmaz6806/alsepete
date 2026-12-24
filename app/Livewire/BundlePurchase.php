<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Collection;
use Livewire\Component;

class BundlePurchase extends Component
{
    public Product $mainProduct;

    /** @var array<int> */
    public array $bundleProductIds = [];

    /** @var array<int> */
    public array $selectedIds = [];

    public bool $addedBundle = false;

    public ?string $feedbackMessage = null;

    public function mount(Product $product, Collection $relatedProducts): void
    {
        $this->mainProduct = $product;

        $candidates = collect([$product])->concat($relatedProducts->take(2))->unique('id');
        $this->bundleProductIds = $candidates->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $this->selectedIds = $this->bundleProductIds;
    }

    public function toggleProduct(int $productId): void
    {
        $this->addedBundle = false;
        $this->feedbackMessage = null;

        if (in_array($productId, $this->selectedIds, true)) {
            $this->selectedIds = array_values(array_diff($this->selectedIds, [$productId]));
        } else {
            $this->selectedIds[] = $productId;
        }
    }

    public function addBundleToCart(CartService $cartService): void
    {
        $this->addedBundle = false;
        $this->feedbackMessage = null;

        if (empty($this->selectedIds)) {
            $this->feedbackMessage = 'Lütfen en az bir ürün seçiniz.';

            return;
        }

        $products = Product::with('variants')
            ->whereIn('id', $this->selectedIds)
            ->where('status', 'aktif')
            ->get();

        $addedCount = 0;
        foreach ($products as $prod) {
            $variant = $prod->variants->firstWhere('stock', '>', 0);
            if (! $variant) {
                continue;
            }
            try {
                $cartService->addItem($variant->id, 1);
                $addedCount++;
            } catch (\Throwable) {
                // Stok sınırına ulaşılmış ürün atlanır
            }
        }

        if ($addedCount > 0) {
            $this->addedBundle = true;
            $this->feedbackMessage = "{$addedCount} ürün tek tıkla sepetinize eklendi!";
            $this->dispatch('cart-updated');
        } else {
            $this->feedbackMessage = 'Seçili ürünlerde yeterli stok bulunamadı.';
        }
    }

    public function render()
    {
        $bundleProducts = Product::with(['variants', 'media', 'seller'])
            ->whereIn('id', $this->bundleProductIds)
            ->where('status', 'aktif')
            ->get()
            ->sortBy(fn ($p) => array_search($p->id, $this->bundleProductIds))
            ->values();

        $selectedTotal = 0.0;
        foreach ($bundleProducts as $p) {
            if (in_array($p->id, $this->selectedIds, true)) {
                $v = $p->variants->first();
                if ($v) {
                    $selectedTotal += (float) ($v->discount_price ?? $v->price);
                }
            }
        }

        return view('livewire.bundle-purchase', compact('bundleProducts', 'selectedTotal'));
    }
}
