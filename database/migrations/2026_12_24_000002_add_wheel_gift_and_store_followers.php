<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_gift')->default(false)->after('payment_status');
            $table->text('gift_note')->nullable()->after('is_gift');
            $table->boolean('hide_prices_on_invoice')->default(false)->after('gift_note');
        });

        Schema::create('wheel_spins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('prize_label');
            $table->enum('prize_type', ['coupon', 'points']);
            $table->string('coupon_code')->nullable();
            $table->decimal('points_amount', 10, 2)->default(0.00);
            $table->date('spun_date');
            $table->timestamps();

            $table->unique(['user_id', 'spun_date'], 'uniq_wheel_spin_user_date');
        });

        Schema::create('seller_followers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'seller_id'], 'uniq_seller_follower');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_followers');
        Schema::dropIfExists('wheel_spins');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['is_gift', 'gift_note', 'hide_prices_on_invoice']);
        });
    }
};
