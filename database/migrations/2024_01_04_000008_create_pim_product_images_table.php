<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('pim_product_images', function ($table) {
            $table->id();
            $table->foreignId('product_id')->constrained('pim_products')->onDelete('cascade');
            $table->foreignId('variant_id')->nullable()->constrained('pim_product_variants')->onDelete('cascade');
            $table->string('image_path', 255);
            $table->string('alt_text', 200)->nullable();
            $table->string('title', 200)->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_main')->default(false);
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('variant_id');
            $table->index(['product_id', 'order']);
        });
    }

    public function down(): void
    {
        $this->dropTable('pim_product_images');
    }
};
