<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('pim_price_list_items', function ($table) {
            $table->id();
            $table->foreignId('price_list_id')->constrained('pim_price_lists')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('pim_products')->onDelete('cascade');
            $table->foreignId('variant_id')->nullable()->constrained('pim_product_variants')->onDelete('cascade');
            $table->decimal('price', 12, 2);
            $table->decimal('cost', 12, 2)->nullable();
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('final_price', 12, 2);
            $table->integer('min_quantity')->default(1);
            $table->timestamps();
            
            $table->index('price_list_id');
            $table->index('product_id');
            $table->index('variant_id');
            $table->unique(['price_list_id', 'product_id', 'variant_id', 'min_quantity'], 'price_list_product_variant_unique');
        });
    }

    public function down(): void
    {
        $this->dropTable('pim_price_list_items');
    }
};
