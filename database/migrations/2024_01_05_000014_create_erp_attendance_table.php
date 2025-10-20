<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('erp_attendance', function ($table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('erp_employees')->onDelete('cascade');
            $table->date('attendance_date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->integer('work_hours')->default(0); // in minutes
            $table->integer('overtime_hours')->default(0); // in minutes
            $table->string('status', 20); // present, absent, late, half_day, on_leave
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->unique(['employee_id', 'attendance_date']);
            $table->index('employee_id');
            $table->index('attendance_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        $this->dropTable('erp_attendance');
    }
};
