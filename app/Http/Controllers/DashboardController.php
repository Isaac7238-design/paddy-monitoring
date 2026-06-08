<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\EnvironmentalReading;
use App\Models\Greenhouse;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
        $greenhouses = Greenhouse::where('owner_id', $user->id)
            ->where('status', 'active')
            ->get();
        
        // Get latest environmental data for each greenhouse
        $greenhouseData = [];
        foreach ($greenhouses as $greenhouse) {
            $latestReading = $greenhouse->environmentalReadings()
                ->latest('recorded_at')
                ->first();
            
            $greenhouseData[] = [
                'greenhouse' => $greenhouse,
                'latest_reading' => $latestReading,
                'risk_level' => 'low'
            ];
        }
        
        // Get recent diagnoses
        $recentDiagnoses = Diagnosis::where('user_id', $user->id)
            ->with('greenhouse')
            ->latest('created_at')
            ->take(5)
            ->get();
        
        // Get unread alerts
        $unreadAlerts = Alert::where('user_id', $user->id)
            ->where('is_read', false)
            ->latest()
            ->take(5)
            ->get();
        
        // Statistics
        $stats = [
            'total_diagnoses' => Diagnosis::where('user_id', $user->id)->count(),
            'healthy_count'   => Diagnosis::where('user_id', $user->id)
                ->whereIn('predicted_disease', ['healthy', 'normal'])->count(),
            'disease_count'   => Diagnosis::where('user_id', $user->id)
                ->whereNotIn('predicted_disease', ['healthy', 'normal'])->count(),
            'alerts_count'    => Alert::where('user_id', $user->id)
                ->where('is_read', false)->count(),
        ];
        
        return view('dashboard', compact(
            'greenhouseData',
            'recentDiagnoses',
            'unreadAlerts',
            'stats'
        ));
    }
    
    public function getGreenhouseChartData($greenhouseId)
    {
        $readings = EnvironmentalReading::where('greenhouse_id', $greenhouseId)
            ->where('recorded_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('recorded_at')
            ->get();
        
        $latest = EnvironmentalReading::where('greenhouse_id', $greenhouseId)
            ->latest('recorded_at')->first();

        $data = [
            'labels' => $readings->pluck('recorded_at')->map(fn($d) => $d->format('M d H:i')),
            'temperature' => $readings->pluck('temperature'),
            'humidity' => $readings->pluck('humidity'),
            'soil_moisture' => $readings->pluck('soil_moisture'),
            'latest' => $latest ? [
                'temperature' => $latest->temperature,
                'humidity' => $latest->humidity,
                'soil_moisture' => $latest->soil_moisture,
                'ph_level' => $latest->ph_level,
                'light_intensity' => $latest->light_intensity,
                'risk_level' => $latest->risk_level,
                'risk_description' => $latest->risk_description,
                'recorded_at' => $latest->recorded_at?->toISOString(),
            ] : null,
        ];
        
        return response()->json($data);
    }
}
