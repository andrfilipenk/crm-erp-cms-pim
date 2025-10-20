<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_media', function ($table) {
            $table->id();
            $table->string('title', 200);
            $table->string('filename', 255);
            $table->string('filepath', 500);
            $table->string('mime_type', 100);
            $table->string('file_extension', 10);
            $table->integer('file_size'); // in bytes
            $table->integer('width')->nullable(); // for images
            $table->integer('height')->nullable(); // for images
            $table->text('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->string('folder', 255)->default('/');
            $table->integer('download_count')->default(0);
            $table->timestamps();
            
            $table->index('uploaded_by');
            $table->index('mime_type');
            $table->index('folder');
        });
    }

    public function down(): void
    {
        $this->dropTable('cms_media');
    }
};
