<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Symfony\Component\HttpFoundation\Response;

class SetLang
{
    public function handle(Request $request, Closure $next): Response
    {
        return app(StartSession::class)->handle($request, function ($request) use ($next) {
            $locales = config('app.locales');
            $availableLocales = is_array($locales) ? array_column($locales, 'code') : [];

            if (request()->filled('lang') && in_array(request('lang'), $availableLocales, true)) {
                session()->put('current_lang', request('lang'));
            } elseif (! session()->has('current_lang')) {
                $locale = substr($request->server('HTTP_ACCEPT_LANGUAGE', ''), 0, 2);
                if (in_array($locale, $availableLocales, true)) {
                    session()->put('current_lang', $locale);
                }
            }

            $currentLang = session('current_lang', 'en');
            if ($availableLocales !== [] && ! in_array($currentLang, $availableLocales, true)) {
                $currentLang = 'en';
            }
            app()->setLocale($currentLang);

            return $next($request);
        });
    }
}
