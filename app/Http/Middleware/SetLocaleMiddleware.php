<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    protected array $supportedLocales = ['en', 'tet', 'pt', 'id'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->get('lang');

        if ($locale && in_array($locale, $this->supportedLocales)) {
            Session::put('locale', $locale);
        } else {
            $locale = Session::get('locale', config('app.locale', 'en'));
        }

        if (!in_array($locale, $this->supportedLocales)) {
            $locale = 'en';
        }

        App::setLocale($locale);

        // Share locale and supported locales to all Blade views
        View::share('currentLocale', $locale);
        View::share('supportedLocales', [
            'en' => ['name' => 'English', 'flag' => '🇺🇸', 'short' => 'EN'],
            'tet' => ['name' => 'Tetun', 'flag' => '🇹🇱', 'short' => 'TET'],
            'pt' => ['name' => 'Português', 'flag' => '🇵🇹', 'short' => 'PT'],
            'id' => ['name' => 'Bahasa Indonesia', 'flag' => '🇮🇩', 'short' => 'ID'],
        ]);

        return $next($request);
    }
}
