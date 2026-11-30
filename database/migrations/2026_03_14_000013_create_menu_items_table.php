<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('title_en');
            $table->string('title_tet')->nullable();
            $table->string('title_pt')->nullable();
            $table->string('title_id')->nullable();
            $table->string('url');
            $table->string('target', 20)->default('_self'); // _self, _blank
            $table->string('icon', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('location', 30)->default('header'); // header, footer
            $table->timestamps();

            $table->index(['parent_id', 'is_active', 'sort_order']);
            $table->index(['location', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
