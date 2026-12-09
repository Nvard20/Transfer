<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** The site language is chosen in the browser (localStorage + "lang" cookie set by app.js) */
class SetLocaleFromCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $lang = $request->cookie('lang');
        if (in_array($lang, ['hy', 'en', 'ru'], true)) {
            app()->setLocale($lang);
        }

        return $next($request);
    }
}
