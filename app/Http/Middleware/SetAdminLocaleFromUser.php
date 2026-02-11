<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetAdminLocaleFromUser
{
    /**
     * Set the application locale for Filament admin based on the authenticated user's language.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Valeur par défaut
        $locale = $user?->language ?? 'fr';

        if (! in_array($locale, ['fr', 'en'], true)) {
            $locale = 'fr';
        }

        App::setLocale($locale);

        // Optionnel : localisation des dates Carbon
        if (class_exists(\Carbon\Carbon::class)) {
            \Carbon\Carbon::setLocale($locale);
        }

        return $next($request);
    }
}
