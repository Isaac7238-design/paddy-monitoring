<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Greenhouse;
use App\Models\Diagnosis;
use App\Models\Alert;
use App\Models\Rule;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::withCount('greenhouses')->paginate(10);
        return view('admin.users', compact('users'));
    }
    
    public function greenhouses()
    {
        $greenhouses = Greenhouse::with('owner')->paginate(10);
        return view('admin.greenhouses', compact('greenhouses'));
    }
    
    public function rules()
    {
        $rules = Rule::all();
        return view('admin.rules', compact('rules'));
    }
    
    public function qrscanner()
    {
        return view('admin.qrscanner');
    }
    
    public function diagnoses()
    {
        $diagnoses = Diagnosis::with(['user', 'greenhouse'])->latest()->paginate(20);
        return view('admin.diagnoses', compact('diagnoses'));
    }
    
    public function stats()
    {
        $stats = [
            'total_users' => User::count(),
            'total_greenhouses' => Greenhouse::count(),
            'total_diagnoses' => Diagnosis::count(),
            'total_alerts' => Alert::count(),
        ];
        
        return view('admin.stats', compact('stats'));
    }
    
    // User Management Methods
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
    
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,farmer',
        ]);
        
        $user->update($validated);
        return redirect()->route('admin.users')->with('success', 'User updated successfully');
    }
    
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account');
        }
        
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully');
    }
    
    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,farmer',
        ]);
        
        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);
        
        return redirect()->route('admin.users')->with('success', 'User created successfully');
    }
    
    // View specific diagnosis details
    public function showDiagnosis(Diagnosis $diagnosis)
    {
        $lang = auth()->user()->language ?? 'en';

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

            if (!$envReading) {
                $envReading = \App\Models\EnvironmentalReading::where('greenhouse_id', $diagnosis->greenhouse_id)
                    ->latest('recorded_at')
                    ->first();
            }
        }

        return view('diagnosis.result', compact('diagnosis', 'lang', 'envReading'));
    }
    
    // View all greenhouses (admin view)
    public function allGreenhouses()
    {
        $greenhouses = Greenhouse::with(['owner', 'environmentalReadings'])->paginate(20);
        return view('admin.all-greenhouses', compact('greenhouses'));
    }
    
    // System configuration
    public function config()
    {
        $config = [
            'site_name' => config('app.name'),
            'timezone' => config('app.timezone'),
            'simulation_enabled' => true,
        ];
        return view('admin.config', compact('config'));
    }
    
    public function updateConfig(Request $request)
    {
        // Configuration update logic
        return redirect()->route('admin.config')->with('success', 'Configuration updated');
    }
}
