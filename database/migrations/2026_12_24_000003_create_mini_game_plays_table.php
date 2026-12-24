<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mini_game_plays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('game_key', 40); // scratch, catch, memory
            $table->integer('score')->default(0);
            $table->string('prize_label');
            $table->enum('prize_type', ['coupon', 'points']);
            $table->string('coupon_code')->nullable();
            $table->decimal('points_amount', 10, 2)->default(0.00);
            $table->date('played_date');
            $table->timestamps();

            $table->unique(['user_id', 'game_key', 'played_date'], 'uniq_mini_game_user_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mini_game_plays');
    }
};
