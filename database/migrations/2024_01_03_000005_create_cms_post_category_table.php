<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_post_category', function ($table) {
            $table->id();
            $table->foreignId('post_id')->constrained('cms_posts')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('cms_categories')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['post_id', 'category_id']);
            $table->index('post_id');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        $this->dropTable('cms_post_category');
    }
};
