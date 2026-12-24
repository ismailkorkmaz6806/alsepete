<?php

namespace Tests\Feature;

use App\Livewire\MiniGamesHub;
use App\Models\Coupon;
use App\Models\MiniGamePlay;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MiniGamesTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer']);

        $this->customer = User::factory()->create(['email' => 'oyuncu@alsepete.com']);
        $this->customer->assignRole('customer');
    }

    public function test_oyun_merkezi_sayfasi_acilir(): void
    {
        $this->get(route('games.index'))
            ->assertStatus(200)
            ->assertSee('AlSepete Oyun & Ödül Merkezi', false)
            ->assertSee('Kazı Kazan')
            ->assertSee('Robotla Ödül Yakala')
            ->assertSee('Ürün Hafıza Kartları');
    }

    public function test_kullanici_gunde_sadece_bir_oyun_secip_odul_alabilir(): void
    {
        $this->actingAs($this->customer);

        // 1. Kullanıcı bugün Kazı Kazan seçip oynar (%15 gerçek kupon kazanır)
        Livewire::test(MiniGamesHub::class)
            ->call('claimScratchReward', 3);

        $scratch = MiniGamePlay::where('user_id', $this->customer->id)->firstOrFail();
        $this->assertEquals('scratch', $scratch->game_key);
        $scratchCoupon = Coupon::where('code', $scratch->coupon_code)->firstOrFail();
        $this->assertEquals('yuzde', $scratchCoupon->type);
        $this->assertEquals(15.00, (float) $scratchCoupon->value);
        $this->assertTrue($scratchCoupon->isValid(200.00));

        // 2. Aynı gün başka bir oyundan (catch veya memory) ikinci ödül alamaz!
        Livewire::test(MiniGamesHub::class)
            ->call('claimCatchReward', 20)
            ->call('claimMemoryReward', 8);

        $this->assertEquals(1, MiniGamePlay::where('user_id', $this->customer->id)->count());
        $this->assertEquals(0.00, (float) $this->customer->fresh()->loyalty_points);

        // 3. Başka bir kullanıcı Hafıza Kartları seçip +35 TL AlSepete Puan kazanabilir
        $user2 = User::factory()->create(['email' => 'oyuncu2@alsepete.com']);
        $user2->assignRole('customer');
        $this->actingAs($user2);

        Livewire::test(MiniGamesHub::class)
            ->call('claimMemoryReward', 9);

        $this->assertEquals(35.00, (float) $user2->fresh()->loyalty_points);
    }
}
