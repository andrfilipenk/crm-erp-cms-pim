<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_revisions', function ($table) {
            $table->id();
            $table->string('revisionable_type', 100); // Page, Post
            $table->integer('revisionable_id');
            $table->text('title')->nullable();
            $table->longText('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->json('metadata')->nullable(); // Store other fields as JSON
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('revision_type', 20)->default('auto'); // auto, manual
            $table->timestamps();
            
            $table->index(['revisionable_type', 'revisionable_id']);
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        $this->dropTable('cms_revisions');
    }
};
