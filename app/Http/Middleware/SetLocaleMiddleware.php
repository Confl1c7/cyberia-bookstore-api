<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

final class SetLocaleMiddleware
{
    /**
     * @var array<int, string>
     */
    private const array SUPPORTED_LOCALES = ['ru', 'en'];

    /**
     * @param Closure(Request): Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $preferredLocale = $request->getPreferredLanguage(self::SUPPORTED_LOCALES);

        if ($preferredLocale !== null && in_array($preferredLocale, self::SUPPORTED_LOCALES, true)) {
            App::setLocale($preferredLocale);
        }

        return $next($request);
    }
}
