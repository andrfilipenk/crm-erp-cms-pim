<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('erp_sales_order_items', function ($table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('erp_sales_orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('erp_products')->onDelete('cascade');
            $table->integer('quantity');
            $table->integer('shipped_quantity')->default(0);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_rate', 5, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('sales_order_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        $this->dropTable('erp_sales_order_items');
    }
};
