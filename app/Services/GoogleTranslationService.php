<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\TranslationCache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleTranslationService
{
    protected ?string $apiKey;
    protected string $endpoint = 'https://translation.googleapis.com/language/translate/v2';

    public function __construct()
    {
        $this->apiKey = config('services.google_translate.api_key', env('GOOGLE_TRANSLATE_API_KEY'));
        if (empty($this->apiKey)) {
            $this->apiKey = Setting::get('google_translate_api_key', '');
        }
    }

    /**
     * Translate text from source to target locale.
     * Checks database cache first to prevent redundant API calls.
     */
    public function translate(string $text, string $targetLocale, string $sourceLocale = 'en'): string
    {
        $text = trim($text);
        if (empty($text) || $sourceLocale === $targetLocale) {
            return $text;
        }

        // 1. Check database cache
        $hash = TranslationCache::generateHash($text, $sourceLocale);
        $cached = TranslationCache::where('source_hash', $hash)
            ->where('target_locale', $targetLocale)
            ->first();

        if ($cached && !empty($cached->translated_text)) {
            return $cached->translated_text;
        }

        // 2. Map locale for Google Translate (Tetum is 'tet', Portuguese is 'pt', Indonesian is 'id')
        $googleTarget = $this->normalizeLocaleForGoogle($targetLocale);
        $googleSource = $this->normalizeLocaleForGoogle($sourceLocale);

        $translated = null;

        // 3. Call Google Translate API if API key is configured
        if (!empty($this->apiKey)) {
            try {
                $response = Http::timeout(10)->post("{$this->endpoint}?key={$this->apiKey}", [
                    'q' => $text,
                    'source' => $googleSource,
                    'target' => $googleTarget,
                    'format' => 'text',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['data']['translations'][0]['translatedText'])) {
                        $translated = html_entity_decode($data['data']['translations'][0]['translatedText'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    }
                } else {
                    Log::warning("Google Translate API error: " . $response->body());
                }
            } catch (\Throwable $e) {
                Log::error("Google Translate exception: " . $e->getMessage());
            }
        }

        // 4. Fallback if API is not configured or fails
        if (empty($translated)) {
            $translated = $this->getMockOrDictionaryTranslation($text, $targetLocale);
        }

        // 5. Store in translation cache
        TranslationCache::updateOrCreate(
            ['source_hash' => $hash, 'target_locale' => $targetLocale],
            [
                'source_locale' => $sourceLocale,
                'source_text' => $text,
                'translated_text' => $translated,
                'provider' => !empty($this->apiKey) ? 'google_translate' : 'system_dictionary',
            ]
        );

        return $translated;
    }

    /**
     * Batch translate an array of fields from English to target locales
     */
    public function autoTranslateFields(array $fieldsWithText, array $targetLocales = ['tet', 'pt', 'id']): array
    {
        $results = [];
        foreach ($fieldsWithText as $field => $text) {
            if (empty($text)) continue;
            foreach ($targetLocales as $locale) {
                $results["{$field}_{$locale}"] = $this->translate($text, $locale, 'en');
            }
        }
        return $results;
    }

    protected function normalizeLocaleForGoogle(string $locale): string
    {
        $locale = strtolower(trim($locale));
        // Tetum in ISO-639-3 is 'tet'
        return match ($locale) {
            'tet' => 'tet',
            'pt' => 'pt',
            'id' => 'id',
            default => 'en',
        };
    }

    /**
     * High-quality default translations for common technical IT terms when API key is pending
     */
    protected function getMockOrDictionaryTranslation(string $text, string $targetLocale): string
    {
        $dictionary = [
            'tet' => [
                'Software Development' => 'Dezenvolvimentu Software',
                'Cybersecurity' => 'Seguransa Sibernétika',
                'Cloud Computing' => 'Komputasaun Cloud',
                'Explore Services' => 'Explora Servisu Sira',
                'Consult an Architect' => 'Konsulta ho Arkitetu',
                'Our Services' => 'Ami-nia Servisu Sira',
                'View Case Studies' => 'Haree Estudu Kazu',
                'Contact Us' => 'Kontaktu Ami',
                'Enterprise Solutions' => 'Solusaun ba Empreza',
                'Request a Consultation' => 'Husu Konsultasaun',
            ],
            'pt' => [
                'Software Development' => 'Desenvolvimento de Software',
                'Cybersecurity' => 'Cibersegurança',
                'Cloud Computing' => 'Computação em Nuvem',
                'Explore Services' => 'Explorar Serviços',
                'Consult an Architect' => 'Consultar um Arquiteto',
                'Our Services' => 'Nossos Serviços',
                'View Case Studies' => 'Ver Estudos de Caso',
                'Contact Us' => 'Fale Conosco',
                'Enterprise Solutions' => 'Soluções Empresariais',
                'Request a Consultation' => 'Solicitar Consulta',
            ],
            'id' => [
                'Software Development' => 'Pengembangan Perangkat Lunak',
                'Cybersecurity' => 'Keamanan Siber & Uji Penetrasi',
                'Cloud Computing' => 'Komputasi Awan & Hosting Terkelola',
                'Explore Services' => 'Jelajahi Layanan',
                'Consult an Architect' => 'Konsultasi dengan Arsitek',
                'Our Services' => 'Layanan Kami',
                'View Case Studies' => 'Lihat Studi Kasus',
                'Contact Us' => 'Hubungi Kami',
                'Enterprise Solutions' => 'Solusi Perusahaan',
                'Request a Consultation' => 'Minta Konsultasi',
            ]
        ];

        if (isset($dictionary[$targetLocale][$text])) {
            return $dictionary[$targetLocale][$text];
        }

        // Return original if no dictionary match
        return $text;
    }
}
