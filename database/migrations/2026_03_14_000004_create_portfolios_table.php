<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category'); // software, cybersecurity, cloud, consulting
            $table->string('client_name');
            $table->string('client_industry')->nullable();
            $table->string('project_year')->default('2025');

            // Title
            $table->string('title_en');
            $table->string('title_tet')->nullable();
            $table->string('title_pt')->nullable();
            $table->string('title_id')->nullable();

            // Summary
            $table->text('summary_en');
            $table->text('summary_tet')->nullable();
            $table->text('summary_pt')->nullable();
            $table->text('summary_id')->nullable();

            // Client Challenge
            $table->longText('challenge_en');
            $table->longText('challenge_tet')->nullable();
            $table->longText('challenge_pt')->nullable();
            $table->longText('challenge_id')->nullable();

            // Architectural Solution
            $table->longText('solution_en');
            $table->longText('solution_tet')->nullable();
            $table->longText('solution_pt')->nullable();
            $table->longText('solution_id')->nullable();

            // Results / Impact
            $table->longText('results_en');
            $table->longText('results_tet')->nullable();
            $table->longText('results_pt')->nullable();
            $table->longText('results_id')->nullable();

            // Metrics / KPIs (JSON: e.g. [{"label": "Latency Reduction", "value": "-65%"}, {"label": "Uptime", "value": "99.99%"}])
            $table->json('metrics')->nullable();

            // Tech stack used
            $table->json('tech_stack')->nullable();

            // Visuals
            $table->string('image_url')->nullable();
            $table->json('gallery')->nullable();
            $table->string('project_url')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
