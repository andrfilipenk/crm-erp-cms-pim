<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_post_tag', function ($table) {
            $table->id();
            $table->foreignId('post_id')->constrained('cms_posts')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('cms_tags')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['post_id', 'tag_id']);
            $table->index('post_id');
            $table->index('tag_id');
        });
    }

    public function down(): void
    {
        $this->dropTable('cms_post_tag');
    }
};
