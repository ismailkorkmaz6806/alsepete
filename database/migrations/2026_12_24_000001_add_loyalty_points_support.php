<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('loyalty_points', 10, 2)->default(0.00)->after('password');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('points_used', 10, 2)->default(0.00)->after('discount');
            $table->decimal('points_earned', 10, 2)->default(0.00)->after('total');
        });

        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['earned', 'spent']);
            $table->decimal('amount', 10, 2);
            $table->string('description');
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'idx_point_tx_user_created');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['points_used', 'points_earned']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('loyalty_points');
        });
    }
};
