<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm(Request $request)
    {
        return view('auth.login', [
            'loginError' => $request->query('error'),
            'oldEmail'   => $request->query('email', ''),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('login_success', 'Welcome back! You are now logged in.');
        }

        $emailExists = User::where('email', $request->email)->exists();

        if (!$emailExists) {
            $errorMsg = 'No account registered with this email. Please register first.';
        } else {
            $errorMsg = 'Incorrect password. Please try again.';
        }

        return redirect('/login?error=' . urlencode($errorMsg) . '&email=' . urlencode($request->email));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}