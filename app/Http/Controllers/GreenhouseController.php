<?php

namespace App\Http\Controllers;

use App\Models\Greenhouse;
use App\Models\EnvironmentalReading;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class GreenhouseController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $greenhouses = Greenhouse::where('owner_id', $user->id)
            ->orderBy('id')
            ->get();
        
        return view('greenhouse.index', compact('greenhouses'));
    }
    
    public function create()
    {
        return view('greenhouse.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'paddy_variety' => 'required|string|max:50',
            'planting_date' => 'required|date',
            'cultivation_stage' => 'required|in:seedling,tillering,flowering,ripening,harvesting',
            'notes' => 'nullable|string',
        ]);
        
        $validated['owner_id'] = Auth::id();
        $validated['status']   = 'active';

        $greenhouse = Greenhouse::create($validated);

        // Seed 24 hours of initial simulated IoT readings so charts are live immediately
        Artisan::call('iot:generate', ['--greenhouse' => $greenhouse->id]);

        return redirect()->route('greenhouses.index')->with('success', 'Greenhouse created! Live IoT data is now active.');
    }
    
    public function show(Greenhouse $greenhouse)
    {
        if ($greenhouse->owner_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $readings = EnvironmentalReading::where('greenhouse_id', $greenhouse->id)
            ->latest('recorded_at')
            ->take(50)
            ->get();
            
        return view('greenhouse.show', compact('greenhouse', 'readings'));
    }
    
    public function edit(Greenhouse $greenhouse)
    {
        if ($greenhouse->owner_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        return redirect()->route('greenhouses.index', ['edit' => $greenhouse->id]);
    }
    
    public function update(Request $request, Greenhouse $greenhouse)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'paddy_variety' => 'required|string|max:50',
            'planting_date' => 'required|date',
            'cultivation_stage' => 'required|in:seedling,tillering,flowering,ripening,harvesting',
            'notes' => 'nullable|string',
        ]);
        
        $greenhouse->update($validated);
        
        return redirect()->route('greenhouses.index')->with('success', 'Greenhouse updated successfully');
    }
    
    public function destroy(Greenhouse $greenhouse)
    {
        if ($greenhouse->owner_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        $greenhouse->environmentalReadings()->delete();
        $greenhouse->delete();
        return redirect()->route('greenhouses.index')->with('success', 'Greenhouse deleted successfully');
    }
    
    public function generateData(Greenhouse $greenhouse)
    {
        if ($greenhouse->owner_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        Artisan::call('iot:generate', ['--greenhouse' => $greenhouse->id]);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'IoT reading generated.']);
        }

        return back()->with('success', 'IoT sensor reading generated successfully.');
    }

    public function getLatestReadings(Greenhouse $greenhouse)
    {
        $readings = EnvironmentalReading::where('greenhouse_id', $greenhouse->id)
            ->where('recorded_at', '>=', Carbon::now()->subHours(24))
            ->orderBy('recorded_at')
            ->get(['recorded_at', 'temperature', 'humidity', 'soil_moisture', 'ph_level', 'light_intensity', 'risk_level']);

        $latest = $readings->last();

        return response()->json([
            'latest'   => $latest,
            'history'  => [
                'labels'       => $readings->pluck('recorded_at')->map(fn($d) => $d->format('H:i')),
                'temperature'  => $readings->pluck('temperature'),
                'humidity'     => $readings->pluck('humidity'),
                'soil_moisture'=> $readings->pluck('soil_moisture'),
                'ph_level'     => $readings->pluck('ph_level'),
            ],
        ]);
    }
}
