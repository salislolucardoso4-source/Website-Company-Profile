<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group')->default('general'); // general, contact, whatsapp, livechat, seo, translation
            $table->timestamps();
        });

        Schema::create('translation_caches', function (Blueprint $table) {
            $table->id();
            $table->string('source_hash', 64)->index();
            $table->string('source_locale', 10)->default('en');
            $table->string('target_locale', 10);
            $table->text('source_text');
            $table->text('translated_text');
            $table->string('provider')->default('google_translate');
            $table->timestamps();

            $table->unique(['source_hash', 'target_locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translation_caches');
        Schema::dropIfExists('settings');
    }
};
