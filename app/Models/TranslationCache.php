<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranslationCache extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_hash',
        'source_locale',
        'target_locale',
        'source_text',
        'translated_text',
        'provider',
    ];

    public static function generateHash(string $text, string $sourceLocale): string
    {
        return hash('sha256', trim($text) . "_{$sourceLocale}");
    }
}
