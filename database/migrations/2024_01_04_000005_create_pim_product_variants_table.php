<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('pim_product_variants', function ($table) {
            $table->id();
            $table->foreignId('product_id')->constrained('pim_products')->onDelete('cascade');
            $table->string('sku', 50)->unique();
            $table->string('name', 200);
            $table->text('option_values')->nullable(); // JSON: {"size": "M", "color": "Red"}
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->decimal('compare_at_price', 12, 2)->nullable();
            $table->decimal('weight', 10, 3)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->string('image', 255)->nullable();
            $table->string('barcode', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('sku');
            $table->index('barcode');
        });
    }

    public function down(): void
    {
        Schema::dropTable('pim_product_variants');
    }
};
