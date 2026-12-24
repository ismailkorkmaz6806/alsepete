<?php

namespace App\Livewire;

use App\Models\Seller;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FollowStoreButton extends Component
{
    public int $sellerId;

    public bool $isFollowing = false;

    public int $followersCount = 0;

    public function mount(int $sellerId): void
    {
        $this->sellerId = $sellerId;
        $seller = Seller::withCount('followers')->findOrFail($sellerId);
        $this->followersCount = (int) $seller->followers_count;
        $this->isFollowing = Auth::check()
            && $seller->followers()->where('user_id', Auth::id())->exists();
    }

    public function toggle(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        $seller = Seller::findOrFail($this->sellerId);
        $userId = Auth::id();

        if ($seller->followers()->where('user_id', $userId)->exists()) {
            $seller->followers()->detach($userId);
            $this->isFollowing = false;
            $this->followersCount = max(0, $this->followersCount - 1);
        } else {
            $seller->followers()->attach($userId);
            $this->isFollowing = true;
            $this->followersCount++;
        }
    }

    public function render()
    {
        return view('livewire.follow-store-button');
    }
}
