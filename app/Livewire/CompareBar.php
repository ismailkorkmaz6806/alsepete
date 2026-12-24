<?php

namespace App\Livewire;

use App\Services\CompareService;
use Livewire\Attributes\On;
use Livewire\Component;

class CompareBar extends Component
{
    #[On('compare-updated')]
    public function refreshBar(): void
    {
        // Re-render on compare updates
    }

    public function remove(int $productId): void
    {
        CompareService::remove($productId);
        $this->dispatch('compare-updated');
    }

    public function clear(): void
    {
        CompareService::clear();
        $this->dispatch('compare-updated');
    }

    public function render()
    {
        $products = CompareService::getProducts();

        return view('livewire.compare-bar', compact('products'));
    }
}
