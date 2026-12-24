<?php

namespace App\Livewire;

use App\Models\Coupon;
use App\Models\MiniGamePlay;
use App\Models\PointTransaction;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Oyun & Ödül Merkezi - AlSepete')]
class MiniGamesHub extends Component
{
    public string $activeTab = 'scratch';

    /** @var array<string, mixed>|null */
    public ?array $todayPlay = null;

    /** @var array<int, array{name: string, image: string}> */
    public array $memoryItems = [];

    public function mount(): void
    {
        $this->loadTodayPlay();
        $this->loadMemoryItems();
    }

    protected function loadMemoryItems(): void
    {
        $products = Product::with('media')
            ->where('status', 'aktif')
            ->inRandomOrder()
            ->take(6)
            ->get();

        $items = $products->map(fn ($p) => [
            'name' => Str::limit($p->name, 20),
            'image' => $p->featured_image,
        ])->values()->all();

        $fallbacks = [
            ['name' => 'Akıllı Telefon', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=300&auto=format&fit=crop&q=80'],
            ['name' => 'Kablosuz Kulaklık', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&auto=format&fit=crop&q=80'],
            ['name' => 'Akıllı Saat', 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300&auto=format&fit=crop&q=80'],
            ['name' => 'Spor Ayakkabı', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&auto=format&fit=crop&q=80'],
            ['name' => 'Dizüstü Bilgisayar', 'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=300&auto=format&fit=crop&q=80'],
            ['name' => 'Güneş Gözlüğü', 'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=300&auto=format&fit=crop&q=80'],
        ];

        $idx = 0;
        while (count($items) < 6 && isset($fallbacks[$idx])) {
            $items[] = $fallbacks[$idx++];
        }

        $this->memoryItems = array_slice($items, 0, 6);
    }

    public function loadTodayPlay(): void
    {
        $this->todayPlay = null;

        if (! Auth::check()) {
            return;
        }

        $play = MiniGamePlay::where('user_id', Auth::id())
            ->whereDate('played_date', now()->toDateString())
            ->latest()
            ->first();

        if ($play) {
            $gameLabels = [
                'scratch' => 'Kazı Kazan',
                'catch' => 'Robotla Ödül Yakala',
                'memory' => 'Hafıza Kartları',
            ];

            $this->todayPlay = [
                'game_key' => $play->game_key,
                'game_label' => $gameLabels[$play->game_key] ?? $play->game_key,
                'score' => $play->score,
                'prize_label' => $play->prize_label,
                'prize_type' => $play->prize_type,
                'coupon_code' => $play->coupon_code,
                'points_amount' => (float) $play->points_amount,
            ];
        }
    }

    public function claimScratchReward(int $matchCount): void
    {
        $matchCount = max(1, min(3, $matchCount));

        if ($matchCount >= 3) {
            $prize = ['label' => '%15 İndirim Kuponu (3 Eşleşme!)', 'type' => 'coupon', 'value' => 15, 'prefix' => 'KAZI'];
        } elseif ($matchCount === 2) {
            $prize = ['label' => '+25 TL AlSepete Puan (2 Eşleşme!)', 'type' => 'points', 'value' => 25, 'prefix' => 'KAZI'];
        } else {
            $prize = ['label' => '%5 İndirim Kuponu (Teselli Ödülü)', 'type' => 'coupon', 'value' => 5, 'prefix' => 'KAZI'];
        }

        $this->recordReward('scratch', $matchCount, $prize);
    }

    public function claimCatchReward(int $score): void
    {
        $score = max(0, min(200, $score));

        if ($score >= 15) {
            $prize = ['label' => '%15 İndirim Kuponu (Usta Yakalayıcı!)', 'type' => 'coupon', 'value' => 15, 'prefix' => 'ROBOT'];
        } elseif ($score >= 8) {
            $prize = ['label' => '%10 İndirim Kuponu', 'type' => 'coupon', 'value' => 10, 'prefix' => 'ROBOT'];
        } else {
            $prize = ['label' => '+15 TL AlSepete Puan', 'type' => 'points', 'value' => 15, 'prefix' => 'ROBOT'];
        }

        $this->recordReward('catch', $score, $prize);
    }

    public function claimMemoryReward(int $moves): void
    {
        $moves = max(6, min(100, $moves));

        if ($moves <= 10) {
            $prize = ['label' => '+35 TL AlSepete Puan (Süper Hafıza!)', 'type' => 'points', 'value' => 35, 'prefix' => 'HAFIZA'];
        } elseif ($moves <= 14) {
            $prize = ['label' => '%10 İndirim Kuponu', 'type' => 'coupon', 'value' => 10, 'prefix' => 'HAFIZA'];
        } else {
            $prize = ['label' => '%5 İndirim Kuponu', 'type' => 'coupon', 'value' => 5, 'prefix' => 'HAFIZA'];
        }

        $this->recordReward('memory', $moves, $prize);
    }

    /**
     * Günde tüm mini oyunlar arasında yalnızca 1 oyun seçip ödül kazanılabilir.
     *
     * @param  array{label: string, type: string, value: int, prefix: string}  $prize
     */
    protected function recordReward(string $gameKey, int $score, array $prize): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        $this->loadTodayPlay();
        if ($this->todayPlay !== null) {
            return;
        }

        $user = Auth::user();
        $today = now()->toDateString();

        DB::transaction(function () use ($user, $gameKey, $score, $prize, $today) {
            $couponCode = null;
            $pointsAmount = 0.00;

            if ($prize['type'] === 'coupon') {
                $couponCode = $prize['prefix'].strtoupper(Str::random(5));
                while (Coupon::where('code', $couponCode)->exists()) {
                    $couponCode = $prize['prefix'].strtoupper(Str::random(5));
                }

                Coupon::create([
                    'code' => $couponCode,
                    'type' => 'yuzde',
                    'value' => $prize['value'],
                    'min_total' => 100.00,
                    'usage_limit' => 1,
                    'used_count' => 0,
                    'starts_at' => now()->subMinute(),
                    'ends_at' => now()->addDays(7),
                ]);
            } else {
                $pointsAmount = (float) $prize['value'];
                $user->increment('loyalty_points', $pointsAmount);

                PointTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'earned',
                    'amount' => $pointsAmount,
                    'description' => "Oyun Merkezi ödülü ({$gameKey}): {$prize['label']}",
                ]);
            }

            MiniGamePlay::create([
                'user_id' => $user->id,
                'game_key' => $gameKey,
                'score' => $score,
                'prize_label' => $prize['label'],
                'prize_type' => $prize['type'],
                'coupon_code' => $couponCode,
                'points_amount' => $pointsAmount,
                'played_date' => $today,
            ]);
        });

        $this->loadTodayPlay();
    }

    public function render()
    {
        return view('livewire.mini-games-hub');
    }
}
