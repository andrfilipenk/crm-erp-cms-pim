<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('erp_sales_orders', function ($table) {
            $table->id();
            $table->string('so_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('erp_customers')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('erp_warehouses')->onDelete('cascade');
            $table->date('order_date');
            $table->date('delivery_date')->nullable();
            $table->date('shipped_date')->nullable();
            $table->string('status', 20)->default('draft'); // draft, confirmed, processing, shipped, delivered, cancelled
            $table->string('shipping_method', 100)->nullable();
            $table->string('shipping_tracking', 100)->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->text('shipping_address')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            
            $table->index('so_number');
            $table->index('customer_id');
            $table->index('status');
            $table->index('order_date');
        });
    }

    public function down(): void
    {
        $this->dropTable('erp_sales_orders');
    }
};
