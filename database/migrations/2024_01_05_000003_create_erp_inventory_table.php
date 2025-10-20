<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('erp_inventory', function ($table) {
            $table->id();
            $table->foreignId('product_id')->constrained('erp_products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('erp_warehouses')->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);
            $table->integer('available_quantity')->default(0);
            $table->decimal('average_cost', 12, 2)->default(0);
            $table->string('location', 100)->nullable(); // Bin/Shelf location
            $table->timestamps();
            
            $table->unique(['product_id', 'warehouse_id']);
            $table->index('product_id');
            $table->index('warehouse_id');
        });
    }

    public function down(): void
    {
        $this->dropTable('erp_inventory');
    }
};
