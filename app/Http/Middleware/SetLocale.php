<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale= $request->user()?->preferred_locale?->value;
        if (! $locale) {
            foreach($request->getLanguages() as $lang) {
                if (in_array($lang, ['en', 'ar'])) {
                    $locale = $lang;
                    break;
                }
            }
        }
        $locale??='en';
        App::setLocale($locale);
        $response= $next($request);
        $response->headers->set('Content-Language', $locale);
        return $response;
    }
}
