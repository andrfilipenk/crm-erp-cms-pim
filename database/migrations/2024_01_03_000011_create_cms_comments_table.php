<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_comments', function ($table) {
            $table->id();
            $table->foreignId('post_id')->constrained('cms_posts')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('cms_comments')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('author_name', 100)->nullable();
            $table->string('author_email', 100)->nullable();
            $table->string('author_ip', 45)->nullable();
            $table->text('content');
            $table->string('status', 20)->default('pending'); // pending, approved, spam, trash
            $table->integer('upvotes')->default(0);
            $table->integer('downvotes')->default(0);
            $table->timestamps();
            
            $table->index('post_id');
            $table->index('parent_id');
            $table->index('user_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropTable('cms_comments');
    }
};
