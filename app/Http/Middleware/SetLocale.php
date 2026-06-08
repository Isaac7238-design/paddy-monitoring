<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if locale is in session
        if (session()->has('locale')) {
            $locale = session('locale');
        } 
        // Otherwise check user's preferred language
        elseif (Auth::check() && Auth::user()->language) {
            $locale = Auth::user()->language;
        } 
        // Default to English
        else {
            $locale = 'en';
        }
        
        // Validate locale is supported
        if (!in_array($locale, ['en', 'ms'])) {
            $locale = 'en';
        }
        
        // Set the application locale
        app()->setLocale($locale);
        
        return $next($request);
    }
}
