<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('erp_invoices', function ($table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->string('invoice_type', 20); // sales, purchase
            $table->foreignId('customer_id')->nullable()->constrained('erp_customers')->onDelete('cascade');
            $table->foreignId('vendor_id')->nullable()->constrained('erp_vendors')->onDelete('cascade');
            $table->foreignId('sales_order_id')->nullable()->constrained('erp_sales_orders')->onDelete('set null');
            $table->foreignId('purchase_order_id')->nullable()->constrained('erp_purchase_orders')->onDelete('set null');
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('draft'); // draft, sent, partial, paid, overdue, cancelled
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('invoice_number');
            $table->index('invoice_type');
            $table->index('customer_id');
            $table->index('vendor_id');
            $table->index('status');
            $table->index('invoice_date');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        $this->dropTable('erp_invoices');
    }
};
