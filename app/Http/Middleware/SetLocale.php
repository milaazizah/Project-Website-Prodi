<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const BAHASA = ['id', 'en'];

    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', config('app.locale'));
        if (!in_array($locale, self::BAHASA, true)) {
            $locale = 'id';
        }
        app()->setLocale($locale);   // tanggal Carbon (translatedFormat) ikut berganti

        return $next($request);
    }
}
