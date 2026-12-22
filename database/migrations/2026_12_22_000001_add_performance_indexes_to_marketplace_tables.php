<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['status', 'category_id'], 'idx_products_status_cat');
            $table->index(['seller_id', 'status'], 'idx_products_seller_status');
            $table->index(['brand_id', 'status'], 'idx_products_brand_status');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->index(['product_id', 'stock'], 'idx_variants_product_stock');
            $table->index(['price'], 'idx_variants_price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'idx_orders_user_created');
            $table->index(['payment_status', 'created_at'], 'idx_orders_payment_created');
        });

        Schema::table('sub_orders', function (Blueprint $table) {
            $table->index(['seller_id', 'status', 'created_at'], 'idx_sub_orders_seller_status_created');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['product_id', 'is_approved'], 'idx_reviews_product_approved');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_status_cat');
            $table->dropIndex('idx_products_seller_status');
            $table->dropIndex('idx_products_brand_status');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex('idx_variants_product_stock');
            $table->dropIndex('idx_variants_price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_user_created');
            $table->dropIndex('idx_orders_payment_created');
        });

        Schema::table('sub_orders', function (Blueprint $table) {
            $table->dropIndex('idx_sub_orders_seller_status_created');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex('idx_reviews_product_approved');
        });
    }
};
