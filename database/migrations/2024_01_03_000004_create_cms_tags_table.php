<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_tags', function ($table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->integer('post_count')->default(0);
            $table->timestamps();
            
            $table->index('slug');
        });
    }

    public function down(): void
    {
        $this->dropTable('cms_tags');
    }
};
