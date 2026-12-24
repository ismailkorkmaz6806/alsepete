<?php

namespace App\Livewire;

use App\Services\CompareService;
use Livewire\Attributes\On;
use Livewire\Component;

class CompareButton extends Component
{
    public int $productId;

    public bool $compact = false;

    public bool $inCompare = false;

    public ?string $limitNotice = null;

    public function mount(int $productId, bool $compact = false): void
    {
        $this->productId = $productId;
        $this->compact = $compact;
        $this->inCompare = CompareService::has($productId);
    }

    #[On('compare-updated')]
    public function syncState(): void
    {
        $this->inCompare = CompareService::has($this->productId);
        $this->limitNotice = null;
    }

    public function toggle(): void
    {
        $result = CompareService::toggle($this->productId);
        $this->inCompare = $result['added'];
        $this->limitNotice = $result['full'] ? 'En fazla 4 ürün karşılaştırabilirsiniz.' : null;
        $this->dispatch('compare-updated');
    }

    public function render()
    {
        return view('livewire.compare-button');
    }
}
