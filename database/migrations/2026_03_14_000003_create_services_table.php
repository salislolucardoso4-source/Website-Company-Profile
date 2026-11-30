<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category'); // software, cybersecurity, cloud, consulting, networking
            $table->string('icon')->default('bi-cpu');
            $table->string('brand_focus')->nullable(); // Lolucloud, CS Networking, Salis Consulting, General

            // Title
            $table->string('title_en');
            $table->string('title_tet')->nullable();
            $table->string('title_pt')->nullable();
            $table->string('title_id')->nullable();

            // Short Summary
            $table->text('summary_en');
            $table->text('summary_tet')->nullable();
            $table->text('summary_pt')->nullable();
            $table->text('summary_id')->nullable();

            // Full Description
            $table->longText('description_en');
            $table->longText('description_tet')->nullable();
            $table->longText('description_pt')->nullable();
            $table->longText('description_id')->nullable();

            // Key Capabilities / Features (JSON array)
            $table->json('features_en')->nullable();
            $table->json('features_tet')->nullable();
            $table->json('features_pt')->nullable();
            $table->json('features_id')->nullable();

            // Tech Stack (JSON array: e.g. ["Docker", "Kubernetes", "AWS", "Fortinet"])
            $table->json('tech_stack')->nullable();

            // Financial pricing starting point (DECIMAL for financial accuracy)
            $table->decimal('price_starting', 12, 2)->nullable();
            $table->string('price_unit')->nullable()->default('/project'); // /month, /project, /audit
            $table->string('featured_badge')->nullable(); // e.g. "Enterprise", "Popular", "ISO Ready"

            $table->integer('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
