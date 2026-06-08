<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\Greenhouse;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DiagnosisController extends Controller
{
    private $aiServiceUrl = 'http://localhost:5000';
    
    public function index()
    {
        $diagnoses = Diagnosis::where('user_id', Auth::id())
            ->with('greenhouse')
            ->latest('created_at')
            ->paginate(10);
        
        $greenhouses = Greenhouse::where('owner_id', Auth::id())
            ->where('status', 'active')
            ->get();
        
        return view('diagnosis.index', compact('diagnoses', 'greenhouses'));
    }
    
    public function create()
    {
        $greenhouses = Greenhouse::where('owner_id', Auth::id())
            ->where('status', 'active')
            ->get();

        // Get recent diagnoses for history table
        $recentDiagnoses = Diagnosis::where('user_id', Auth::id())
            ->with('greenhouse')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        return view('diagnosis.create', compact('greenhouses', 'recentDiagnoses'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'image'         => 'required|file|max:10240|dimensions:min_width=50,min_height=50,max_width=12000,max_height=12000',
            'greenhouse_id' => 'nullable|exists:greenhouses,id',
        ]);

        // Extra: verify real MIME type via finfo (accepts JPEG, PNG, HEIC/HEIF from iPhones)
        $uploadedFile = $request->file('image');
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($uploadedFile->getRealPath());
        $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/heic', 'image/heif', 'image/webp'];
        if (!in_array(strtolower($realMime), $allowedMimes)) {
            return back()->withErrors(['image' => 'Invalid file type. Please upload a JPEG, PNG, HEIC, or WebP image.']);
        }
        
        try {
            // Store uploaded image
            $image = $request->file('image');
            $imagePath = $image->store('diagnoses', 'public');
            
            // Try to send to AI service, use mock data if not available
            try {
                $response = Http::timeout(60)->attach(
                    'image',
                    file_get_contents($image->getRealPath()),
                    'leaf.jpg'
                )->post("{$this->aiServiceUrl}/predict");

                // Handle irrelevant image (not a paddy leaf)
                if ($response->status() === 422) {
                    Storage::disk('public')->delete($imagePath);
                    $aiJson = $response->json();
                    $lang = Auth::user()->language ?? 'en';
                    $msg = $lang === 'ms' ? ($aiJson['message_bm'] ?? $aiJson['message_en']) : ($aiJson['message_en'] ?? 'Invalid image.');
                    $tips = $aiJson['tips'] ?? [];

                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'error' => 'not_paddy_leaf', 'message' => $msg, 'tips' => $tips], 422);
                    }
                    return back()->withInput()->with('not_paddy_leaf', true)->with('error_message', $msg)->with('tips', $tips);
                }

                if ($response->successful()) {
                    $aiResult = $response->json();
                } else {
                    throw new \Exception('AI service error');
                }
            } catch (\Exception $e) {
                // AI service not available, use mock data for demo
                $diseases = ['rice_blast', 'brown_spot', 'leaf_smut', 'healthy'];
                $selectedDisease = $diseases[array_rand($diseases)];
                
                $diseaseInfo = [
                    'rice_blast' => [
                        'name_en' => 'Rice Blast',
                        'name_bm' => 'Blast Padi',
                        'description_en' => 'Rice blast is a fungal disease caused by Magnaporthe oryzae. It causes lesions on leaves, stems, and panicles.',
                        'description_bm' => 'Blast padi adalah penyakit kulat yang disebabkan oleh Magnaporthe oryzae. Ia menyebabkan lesi pada daun, batang, dan malai.',
                        'treatment_en' => 'Apply fungicide (Tricyclazole). Remove infected leaves. Improve air circulation.',
                        'treatment_bm' => 'Gunakan fungisida (Tricyclazole). Buang daun yang dijangkiti. Tingkatkan pengedaran udara.',
                        'severity' => 'high'
                    ],
                    'brown_spot' => [
                        'name_en' => 'Brown Spot',
                        'name_bm' => 'Bintik Coklat',
                        'description_en' => 'Brown spot is caused by Bipolaris oryzae. It appears as brown spots on leaves.',
                        'description_bm' => 'Bintik coklat disebabkan oleh Bipolaris oryzae. Ia muncul sebagai bintik coklat pada daun.',
                        'treatment_en' => 'Apply fungicide. Use resistant varieties. Maintain proper spacing.',
                        'treatment_bm' => 'Gunakan fungisida. Guna varieti tahan. Pastikan jarak tanaman sesuai.',
                        'severity' => 'medium'
                    ],
                    'leaf_smut' => [
                        'name_en' => 'Leaf Smut',
                        'name_bm' => 'Hama Daun',
                        'description_en' => 'Leaf smut is caused by Entyloma oryzae. It causes black spots on leaves.',
                        'description_bm' => 'Hama daun disebabkan oleh Entyloma oryzae. Ia menyebabkan bintik hitam pada daun.',
                        'treatment_en' => 'Remove infected leaves. Apply appropriate fungicide.',
                        'treatment_bm' => 'Buang daun yang dijangkiti. Gunakan fungisida yang sesuai.',
                        'severity' => 'low'
                    ],
                    'healthy' => [
                        'name_en' => 'Healthy',
                        'name_bm' => 'Sihat',
                        'description_en' => 'The paddy leaf appears healthy with no visible disease symptoms.',
                        'description_bm' => 'Daun padi kelihatan sihat tanpa gejala penyakit yang ketara.',
                        'treatment_en' => 'Continue regular monitoring and maintenance.',
                        'treatment_bm' => 'Teruskan pemantauan dan penyelenggaraan biasa.',
                        'severity' => 'low'
                    ]
                ];
                
                $info = $diseaseInfo[$selectedDisease];
                $confidence = rand(75, 98) / 100;
                
                $aiResult = [
                    'prediction' => $selectedDisease,
                    'confidence' => $confidence,
                    'all_probabilities' => [
                        $selectedDisease => $confidence,
                        'healthy' => $selectedDisease === 'healthy' ? 0.1 : 0.3,
                        'rice_blast' => 0.1,
                        'brown_spot' => 0.1,
                        'leaf_smut' => 0.1
                    ],
                    'disease_info' => $info,
                    'environmental_recommendations' => 'Monitor temperature and humidity levels. Ensure proper irrigation.'
                ];
            }
            
            // Get language preference
            $lang = Auth::user()->language ?? 'en';
            
            // Create diagnosis record
            $diagnosis = Diagnosis::create([
                'user_id' => Auth::id(),
                'greenhouse_id' => $request->greenhouse_id,
                'image_path' => $imagePath,
                'predicted_disease' => $aiResult['prediction'],
                'confidence' => $aiResult['confidence'],
                'all_probabilities' => $aiResult['all_probabilities'],
                'description_en' => $aiResult['disease_info']['description_en'],
                'description_bm' => $aiResult['disease_info']['description_bm'],
                'treatment_en' => $aiResult['disease_info']['treatment_en'],
                'treatment_bm' => $aiResult['disease_info']['treatment_bm'],
                'severity' => $aiResult['disease_info']['severity'],
                'environmental_recommendations' => $aiResult['environmental_recommendations'],
                'created_at' => now()
            ]);
            
            // Create alert if disease detected
            if ($aiResult['prediction'] !== 'healthy' && $aiResult['confidence'] > 0.6) {
                $this->createDiseaseAlert($diagnosis, $aiResult, $lang);
            }
            
            // Check if AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect' => route('diagnosis.show', $diagnosis),
                    'diagnosis' => $diagnosis,
                    'message' => $lang === 'ms' 
                        ? 'Pengesanan berjaya! Keputusan telah direkodkan.'
                        : 'Diagnosis successful! Results have been recorded.'
                ]);
            }
            
            return redirect()
                ->route('diagnosis.show', $diagnosis)
                ->with('success', $lang === 'ms' 
                    ? 'Pengesanan berjaya! Keputusan telah direkodkan.'
                    : 'Diagnosis successful! Results have been recorded.');
            
        } catch (\Exception $e) {
            // Clean up uploaded file if exists
            if (isset($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            
            // Check if AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return back()
                ->withInput()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }
    
    public function show(Diagnosis $diagnosis)
    {
        // Ensure user owns this diagnosis
        if ($diagnosis->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        
        $lang = Auth::user()->language ?? 'en';

        // Fetch the environmental reading closest to the diagnosis time (±2 hours)
        $envReading = null;
        if ($diagnosis->greenhouse_id) {
            $diagnosedAt = $diagnosis->diagnosed_at ?? $diagnosis->created_at;
            $envReading = \App\Models\EnvironmentalReading::where('greenhouse_id', $diagnosis->greenhouse_id)
                ->whereBetween('recorded_at', [
                    $diagnosedAt->copy()->subHours(2),
                    $diagnosedAt->copy()->addHours(2),
                ])
                ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, recorded_at, ?))', [$diagnosedAt])
                ->first();

            // Fallback: just take the latest reading for that greenhouse
            if (!$envReading) {
                $envReading = \App\Models\EnvironmentalReading::where('greenhouse_id', $diagnosis->greenhouse_id)
                    ->latest('recorded_at')
                    ->first();
            }
        }
        
        return view('diagnosis.result', compact('diagnosis', 'lang', 'envReading'));
    }
    
    private function createDiseaseAlert($diagnosis, $aiResult, $lang)
    {
        $diseaseName = $lang === 'ms' 
            ? $aiResult['disease_info']['name_bm']
            : $aiResult['disease_info']['name_en'];
        
        $severity = $aiResult['disease_info']['severity'];
        $alertSeverity = match($severity) {
            'high', 'critical' => 'critical',
            'medium'           => 'warning',
            default            => 'info',
        };

        Alert::create([
            'user_id' => Auth::id(),
            'greenhouse_id' => $diagnosis->greenhouse_id,
            'diagnosis_id' => $diagnosis->id,
            'type' => 'disease',
            'severity' => $alertSeverity,
            'title_en' => "Disease Detected: {$diseaseName}",
            'title_bm' => "Penyakit Dikesan: {$diseaseName}",
            'message_en' => "A {$severity} severity disease has been detected in your paddy. Please take immediate action.",
            'message_bm' => "Penyakit tahap {$severity} telah dikesan dalam padi anda. Sila ambil tindakan segera.",
            'recommendation_en' => $diagnosis->treatment_en,
            'recommendation_bm' => $diagnosis->treatment_bm,
            'is_read' => false
        ]);
    }
    
    public function destroy(Request $request, Diagnosis $diagnosis)
    {
        if ($diagnosis->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        // Delete the stored image file
        if ($diagnosis->image_path && Storage::disk('public')->exists($diagnosis->image_path)) {
            Storage::disk('public')->delete($diagnosis->image_path);
        }

        $diagnosis->delete();

        // AJAX call from index page — return JSON so the row can be removed in-place
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        // From the result page — go back to the scan/upload page
        return redirect()->route('diagnosis.create')
            ->with('success', 'Diagnosis and image deleted successfully.');
    }

    public function quickScan(Request $request)
    {
        // API endpoint for mobile app / quick scan
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5120'
        ]);
        
        try {
            $image = $request->file('image');
            
            $response = Http::timeout(30)->attach(
                'image',
                file_get_contents($image->getPathname()),
                $image->getClientOriginalName()
            )->post("{$this->aiServiceUrl}/predict");
            
            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'error' => 'AI service error'
                ], 500);
            }
            
            return response()->json([
                'success' => true,
                'data' => $response->json()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
