<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('pim_product_categories', function ($table) {
            $table->id();
            $table->foreignId('product_id')->constrained('pim_products')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('pim_categories')->onDelete('cascade');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            
            $table->unique(['product_id', 'category_id']);
            $table->index('product_id');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropTable('pim_product_categories');
    }
};
