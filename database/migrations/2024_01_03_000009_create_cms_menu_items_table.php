<?php

use Core\Database\Migration;
use Core\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('cms_menu_items', function ($table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('cms_menus')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('cms_menu_items')->onDelete('cascade');
            $table->string('title', 100);
            $table->string('url', 255)->nullable();
            $table->string('type', 50); // page, post, category, custom, external
            $table->integer('target_id')->nullable(); // ID of linked page/post/category
            $table->string('target', 20)->default('_self'); // _self, _blank
            $table->string('css_class', 100)->nullable();
            $table->string('icon', 50)->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('menu_id');
            $table->index('parent_id');
            $table->index(['menu_id', 'order']);
        });
    }

    public function down(): void
    {
        $this->dropTable('cms_menu_items');
    }
};
