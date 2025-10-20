<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('pim_product_attributes', function ($table) {
            $table->id();
            $table->foreignId('product_id')->constrained('pim_products')->onDelete('cascade');
            $table->foreignId('attribute_id')->constrained('pim_attributes')->onDelete('cascade');
            $table->text('value')->nullable();
            $table->text('value_text')->nullable(); // For textarea
            $table->decimal('value_number', 12, 4)->nullable(); // For number/decimal
            $table->date('value_date')->nullable(); // For date
            $table->boolean('value_boolean')->nullable(); // For boolean
            $table->timestamps();
            
            $table->unique(['product_id', 'attribute_id']);
            $table->index('product_id');
            $table->index('attribute_id');
        });
    }

    public function down(): void
    {
        $this->dropTable('pim_product_attributes');
    }
};
