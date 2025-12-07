<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function registerPage() {
        return view('auth.register');
    }
    public function registerProcess(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|regex:/^[0-9]+$/|min:9|max:15|unique:users,phone_number',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')->with('success', 'Berhasil mendaftar. Silahkan masuk.');
    }

    public function loginPage(Request $request)
    {
        return view('auth.login');
    }

    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $remember = $request->boolean('remember');

        // Search for matching credentials
        if (!Auth::attempt($credentials, $remember)) {
            return back()->with('error', 'Email atau password salah.');
        }

        // Regenerate session
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect based on user role
        return $user->role === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('dashboard.index');
    }

    public function logout(Request $request)
    {
        Auth::guard ('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flush();

        return redirect()->route('home');
    }

}
