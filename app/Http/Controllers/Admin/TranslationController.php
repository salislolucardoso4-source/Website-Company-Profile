<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TranslationCache;
use App\Services\GoogleTranslationService;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function __construct(
        protected GoogleTranslationService $translationService
    ) {}

    public function index(Request $request)
    {
        $targetLocale = $request->get('locale');
        $query = TranslationCache::query();
        if ($targetLocale) {
            $query->where('target_locale', $targetLocale);
        }

        $translations = $query->latest()->paginate(20);

        return view('admin.translations.index', compact('translations', 'targetLocale'));
    }

    public function testTranslate(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'target_locale' => 'required|string|in:tet,pt,id',
            'source_locale' => 'nullable|string|in:en,id,pt,tet',
        ]);

        $source = $request->input('source_locale', 'en');
        $target = $request->input('target_locale');
        $text = $request->input('text');

        $result = $this->translationService->translate($text, $target, $source);

        return response()->json([
            'status' => 'success',
            'source_text' => $text,
            'source_locale' => $source,
            'target_locale' => $target,
            'translated_text' => $result,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'translated_text' => 'required|string',
        ]);

        $item = TranslationCache::findOrFail($id);
        $item->update([
            'translated_text' => $request->input('translated_text'),
            'provider' => 'manual',
        ]);

        return redirect()->back()->with('success', 'Translation updated manually.');
    }

    public function destroy(int $id)
    {
        TranslationCache::destroy($id);
        return redirect()->back()->with('success', 'Translation cache item deleted.');
    }
}
