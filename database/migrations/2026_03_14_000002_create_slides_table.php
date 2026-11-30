<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            
            // Badge / Subheading
            $table->string('badge_en')->nullable();
            $table->string('badge_tet')->nullable();
            $table->string('badge_pt')->nullable();
            $table->string('badge_id')->nullable();

            // Main Title
            $table->string('title_en');
            $table->string('title_tet')->nullable();
            $table->string('title_pt')->nullable();
            $table->string('title_id')->nullable();

            // Subtitle / Highlight
            $table->string('subtitle_en')->nullable();
            $table->string('subtitle_tet')->nullable();
            $table->string('subtitle_pt')->nullable();
            $table->string('subtitle_id')->nullable();

            // Description
            $table->text('description_en')->nullable();
            $table->text('description_tet')->nullable();
            $table->text('description_pt')->nullable();
            $table->text('description_id')->nullable();

            // Primary Button
            $table->string('button_primary_text_en')->nullable();
            $table->string('button_primary_text_tet')->nullable();
            $table->string('button_primary_text_pt')->nullable();
            $table->string('button_primary_text_id')->nullable();
            $table->string('button_primary_url')->nullable();

            // Secondary Button
            $table->string('button_secondary_text_en')->nullable();
            $table->string('button_secondary_text_tet')->nullable();
            $table->string('button_secondary_text_pt')->nullable();
            $table->string('button_secondary_text_id')->nullable();
            $table->string('button_secondary_url')->nullable();

            // Media & Animation
            $table->string('bg_image')->nullable();
            $table->string('bg_gradient')->nullable()->default('linear-gradient(135deg, rgba(10, 15, 30, 0.95), rgba(15, 23, 42, 0.85))');
            $table->string('animation_effect')->default('fade-up'); // fade-up, zoom-in, slide-left
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
