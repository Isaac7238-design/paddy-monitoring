<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Greenhouse;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $greenhouses = Greenhouse::where('owner_id', $user->id)
            ->orderBy('id')
            ->get();
        return view('settings', compact('user', 'greenhouses'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name'     => 'nullable|string|max:255',
            'email'    => 'nullable|email|max:255',
            'language' => 'nullable|in:en,ms',
        ]);
        
        if (!empty($validated['name']))     $user->name  = $validated['name'];
        if (!empty($validated['email']))    $user->email = $validated['email'];
        if (!empty($validated['language'])) {
            $user->language = $validated['language'];
            session(['locale' => $validated['language']]);
            app()->setLocale($validated['language']);
        }
        $user->save();
        
        return back()->with('success', 'Settings updated successfully');
    }

    public function saveThresholds(Request $request)
    {
        $validated = $request->validate([
            'greenhouse_id'   => 'required|exists:greenhouses,id',
            'humidity_high'   => 'required|numeric|min:0|max:100',
            'soil_moisture_low' => 'required|numeric|min:0|max:100',
            'temp_high'       => 'required|numeric|min:0|max:60',
            'temp_low'        => 'required|numeric|min:0|max:40',
        ]);

        $greenhouse = Greenhouse::findOrFail($validated['greenhouse_id']);
        
        // Verify ownership
        $user = Auth::user();
        if ($greenhouse->owner_id != $user->id && $user->role !== 'admin') {
            return back()->with('error', 'Unauthorized');
        }

        $greenhouse->thresholds = [
            'humidity_high'    => (float)$validated['humidity_high'],
            'soil_moisture_low'=> (float)$validated['soil_moisture_low'],
            'temp_high'        => (float)$validated['temp_high'],
            'temp_low'         => (float)$validated['temp_low'],
        ];
        $greenhouse->save();

        return back()->with('success', 'Thresholds saved for ' . $greenhouse->name);
    }

    public function getThresholds(Request $request)
    {
        $greenhouse = Greenhouse::find($request->greenhouse_id);
        if (!$greenhouse) return response()->json(['error' => 'Not found'], 404);
        
        $defaults = ['humidity_high' => 90, 'soil_moisture_low' => 40, 'temp_high' => 35, 'temp_low' => 20];
        $thresholds = $greenhouse->thresholds ?? $defaults;
        
        return response()->json($thresholds);
    }

}
