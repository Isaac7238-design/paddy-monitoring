<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Alert::where('user_id', $user->id)
            ->with(['greenhouse', 'diagnosis'])
            ->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $alerts = $query->paginate(20)->withQueryString();

        return view('alerts.index', compact('alerts'));
    }
    
    public function markAsRead(Alert $alert)
    {
        $alert->is_read = true;
        $alert->read_at = now();
        $alert->save();
        
        return back()->with('success', 'Alert marked as read');
    }
    
    public function markAllAsRead()
    {
        $user = Auth::user();
        Alert::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
            
        return back()->with('success', 'All alerts marked as read');
    }
}
