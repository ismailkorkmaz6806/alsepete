<?php

namespace App\Livewire;

use App\Models\Coupon;
use App\Models\PointTransaction;
use App\Models\WheelSpin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class LuckyWheel extends Component
{
    public bool $isOpen = false;

    public bool $alreadySpunToday = false;

    public ?array $wonPrize = null;

    public int $wheelRotation = 0;

    /**
     * @var array<int, array{label: string, title: string, sub: string, type: string, value: int, from: string, to: string}>
     */
    public array $prizes = [
        ['label' => '%5 İndirim Kuponu', 'title' => '%5', 'sub' => 'KUPON', 'type' => 'coupon', 'value' => 5, 'from' => '#6366f1', 'to' => '#3730a3'],
        ['label' => '+25 TL AlSepete Puan', 'title' => '+25 TL', 'sub' => 'PUAN', 'type' => 'points', 'value' => 25, 'from' => '#8b5cf6', 'to' => '#5b21b6'],
        ['label' => '%10 İndirim Kuponu', 'title' => '%10', 'sub' => 'KUPON', 'type' => 'coupon', 'value' => 10, 'from' => '#a855f7', 'to' => '#6b21a8'],
        ['label' => '+50 TL AlSepete Puan', 'title' => '+50 TL', 'sub' => 'BÜYÜK ÖDÜL', 'type' => 'points', 'value' => 50, 'from' => '#fbbf24', 'to' => '#d97706'],
        ['label' => '%15 İndirim Kuponu', 'title' => '%15', 'sub' => 'KUPON', 'type' => 'coupon', 'value' => 15, 'from' => '#4f46e5', 'to' => '#312e81'],
        ['label' => '+15 TL AlSepete Puan', 'title' => '+15 TL', 'sub' => 'PUAN', 'type' => 'points', 'value' => 15, 'from' => '#7c3aed', 'to' => '#4c1d95'],
    ];

    #[On('open-lucky-wheel')]
    public function openModal(): void
    {
        $this->isOpen = true;
        $this->loadTodaySpin();
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
    }

    protected function loadTodaySpin(): void
    {
        if (! Auth::check()) {
            $this->alreadySpunToday = false;
            $this->wonPrize = null;

            return;
        }

        $todaySpin = WheelSpin::where('user_id', Auth::id())
            ->whereDate('spun_date', now()->toDateString())
            ->first();

        if ($todaySpin) {
            $this->alreadySpunToday = true;
            $this->wonPrize = [
                'label' => $todaySpin->prize_label,
                'type' => $todaySpin->prize_type,
                'coupon_code' => $todaySpin->coupon_code,
                'points_amount' => (float) $todaySpin->points_amount,
            ];
        } else {
            $this->alreadySpunToday = false;
            $this->wonPrize = null;
        }
    }

    public function spin(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        $this->loadTodaySpin();
        if ($this->alreadySpunToday) {
            return;
        }

        $index = random_int(0, count($this->prizes) - 1);
        $selected = $this->prizes[$index];

        // 6 dilim -> her biri 60 derece; 5 tam tur + hedef dilim
        $sliceAngle = 360 / count($this->prizes);
        $this->wheelRotation = (360 * 5) + (int) round(360 - ($index * $sliceAngle) - ($sliceAngle / 2));

        $user = Auth::user();
        $today = now()->toDateString();

        $spin = DB::transaction(function () use ($user, $selected, $today) {
            $couponCode = null;
            $pointsAmount = 0.00;

            if ($selected['type'] === 'coupon') {
                $couponCode = 'CARK'.strtoupper(Str::random(6));
                while (Coupon::where('code', $couponCode)->exists()) {
                    $couponCode = 'CARK'.strtoupper(Str::random(6));
                }

                Coupon::create([
                    'code' => $couponCode,
                    'type' => 'yuzde',
                    'value' => $selected['value'],
                    'min_total' => 100.00,
                    'usage_limit' => 1,
                    'used_count' => 0,
                    'starts_at' => now()->subMinute(),
                    'ends_at' => now()->addDays(7),
                ]);
            } else {
                $pointsAmount = (float) $selected['value'];
                $user->increment('loyalty_points', $pointsAmount);

                PointTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'earned',
                    'amount' => $pointsAmount,
                    'description' => "Günlük Şans Çarkı ödülü: {$selected['label']}",
                ]);
            }

            return WheelSpin::create([
                'user_id' => $user->id,
                'prize_label' => $selected['label'],
                'prize_type' => $selected['type'],
                'coupon_code' => $couponCode,
                'points_amount' => $pointsAmount,
                'spun_date' => $today,
            ]);
        });

        $this->alreadySpunToday = true;
        $this->wonPrize = [
            'label' => $spin->prize_label,
            'type' => $spin->prize_type,
            'coupon_code' => $spin->coupon_code,
            'points_amount' => (float) $spin->points_amount,
        ];

        $this->dispatch('wheel-spin-started', rotation: $this->wheelRotation);
    }

    public function render()
    {
        return view('livewire.lucky-wheel');
    }
}
