<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('erp_payments', function ($table) {
            $table->id();
            $table->string('payment_number', 50)->unique();
            $table->string('payment_type', 20); // receipt, payment
            $table->foreignId('customer_id')->nullable()->constrained('erp_customers')->onDelete('cascade');
            $table->foreignId('vendor_id')->nullable()->constrained('erp_vendors')->onDelete('cascade');
            $table->foreignId('invoice_id')->nullable()->constrained('erp_invoices')->onDelete('set null');
            $table->date('payment_date');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 50); // cash, check, bank_transfer, credit_card
            $table->string('reference', 100)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('payment_number');
            $table->index('payment_type');
            $table->index('customer_id');
            $table->index('vendor_id');
            $table->index('invoice_id');
            $table->index('payment_date');
        });
    }

    public function down(): void
    {
        Schema::dropTable('erp_payments');
    }
};
