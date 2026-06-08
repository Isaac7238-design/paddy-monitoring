<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $validated = $request->validate([
            'lang' => 'required|in:en,ms'
        ]);
        
        if (Auth::check()) {
            $user = Auth::user();
            $user->language = $validated['lang'];
            $user->save();
        }
        
        session(['locale' => $validated['lang']]);
        app()->setLocale($validated['lang']);
        
        // Use the Referer header but only if it points to an HTML page, not a JSON API
        $referer = $request->headers->get('referer', '');
        
        // If referer contains /api/ or /chart-data or is empty, go to dashboard instead
        if (empty($referer) || str_contains($referer, '/api/') || str_contains($referer, 'chart-data') || str_contains($referer, '/greenhouse-data/')) {
            return redirect('/dashboard');
        }
        
        return redirect($referer);
    }
}