<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable()->unique()->after('name');
            $table->index('name');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->index('name');
            $table->index('email');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->index('sale_date');
        });

        Schema::table('sale_product', function (Blueprint $table) {
            $table->decimal('unit_price', 10, 2)->default(0)->after('discount_percentage');
        });

        DB::statement('UPDATE sale_product SET unit_price = COALESCE((SELECT price FROM products WHERE products.id = sale_product.product_id), 0)');

        Schema::table('sale_product', function (Blueprint $table) {
            $table->unique(['sale_id', 'product_id']);
            $table->foreign('sale_id')->references('id')->on('sales')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
        });

        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('notes');
    }

    public function down(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->morphs('noteable');
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::table('sale_product', function (Blueprint $table) {
            $table->dropForeign(['sale_id']);
            $table->dropForeign(['product_id']);
            $table->dropUnique(['sale_id', 'product_id']);
            $table->dropColumn('unit_price');
        });

        Schema::table('sales', fn (Blueprint $table) => $table->dropIndex(['sale_date']));
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['email']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropColumn('sku');
        });
    }
};
