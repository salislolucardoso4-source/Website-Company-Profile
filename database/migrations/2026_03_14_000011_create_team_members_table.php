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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('department')->nullable(); // Executive, Cloud, Cyber, Software, Consulting

            // Multilingual Roles
            $table->string('role_en');
            $table->string('role_tet')->nullable();
            $table->string('role_pt')->nullable();
            $table->string('role_id')->nullable();

            // Multilingual Bio
            $table->text('bio_en')->nullable();
            $table->text('bio_tet')->nullable();
            $table->text('bio_pt')->nullable();
            $table->text('bio_id')->nullable();

            // Photo & Contacts
            $table->string('photo_url', 500)->nullable();
            $table->string('email')->nullable();
            $table->string('linkedin_url', 500)->nullable();
            $table->string('github_url', 500)->nullable();
            $table->string('twitter_url', 500)->nullable();

            // Control
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
