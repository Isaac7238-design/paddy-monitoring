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
        
        // Disease Risk Advisory — connects IoT readings to disease risk
        $diseaseRiskAdvisories = [];
        foreach ($greenhouseData as &$gd) {
            $reading = $gd['latest_reading'];
            if ($reading) {
                $risks = [];
                // High humidity + warm temp = Blast risk (Ou, 1985)
                if ($reading->humidity > 85 && $reading->temperature > 25) {
                    $risks[] = [
                        'disease' => 'Blast (Rice Blast)',
                        'disease_bm' => 'Karah (Penyakit Karah)',
                        'level' => 'high',
                        'reason_en' => 'Humidity above 85% combined with warm temperature (>' . round($reading->temperature, 1) . '°C) creates ideal conditions for blast spore germination.',
                        'reason_bm' => 'Kelembapan melebihi 85% digabungkan dengan suhu hangat (>' . round($reading->temperature, 1) . '°C) mewujudkan keadaan ideal untuk percambahan spora karah.',
                        'action_en' => 'Consider scanning your paddy leaves for early blast symptoms.',
                        'action_bm' => 'Pertimbangkan untuk mengimbas daun padi anda untuk gejala awal karah.',
                    ];
                }
                // High humidity alone = Brown Spot risk (Mew et al., 1993)
                elseif ($reading->humidity > 80) {
                    $risks[] = [
                        'disease' => 'Brown Spot',
                        'disease_bm' => 'Bintik Perang',
                        'level' => 'medium',
                        'reason_en' => 'Sustained humidity above 80% favours fungal diseases including brown spot.',
                        'reason_bm' => 'Kelembapan berterusan melebihi 80% menggalakkan penyakit kulat termasuk bintik perang.',
                        'action_en' => 'Monitor your leaves closely. Scan if you see brown oval lesions.',
                        'action_bm' => 'Pantau daun anda dengan teliti. Imbas jika anda melihat lesi bujur perang.',
                    ];
                }
                // Low temperature + high humidity = Bacterial Leaf Blight (Mew, 1993)
                if ($reading->temperature < 22 && $reading->humidity > 75) {
                    $risks[] = [
                        'disease' => 'Bacterial Leaf Blight',
                        'disease_bm' => 'Hawar Daun Bakteria',
                        'level' => 'medium',
                        'reason_en' => 'Cool temperature (' . round($reading->temperature, 1) . '°C) with high humidity creates conditions for bacterial infections.',
                        'reason_bm' => 'Suhu sejuk (' . round($reading->temperature, 1) . '°C) dengan kelembapan tinggi mewujudkan keadaan untuk jangkitan bakteria.',
                        'action_en' => 'Check for water-soaked lesions on leaf edges.',
                        'action_bm' => 'Periksa lesi basah di tepi daun.',
                    ];
                }
                // Soil moisture too low = stress makes plants vulnerable
                if ($reading->soil_moisture < 50) {
                    $risks[] = [
                        'disease' => 'General Stress (Pest Vulnerability)',
                        'disease_bm' => 'Tekanan Am (Kerentanan Perosak)',
                        'level' => 'low',
                        'reason_en' => 'Soil moisture below 50% stresses plants, making them more vulnerable to pests like stem borers.',
                        'reason_bm' => 'Kelembapan tanah di bawah 50% menekan tumbuhan, menjadikan mereka lebih terdedah kepada perosak seperti pengorek batang.',
                        'action_en' => 'Increase irrigation and monitor for pest damage.',
                        'action_bm' => 'Tingkatkan pengairan dan pantau kerosakan perosak.',
                    ];
                }
                $gd['disease_risks'] = $risks;
            } else {
                $gd['disease_risks'] = [];
            }
        }
        unset($gd); // break reference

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
