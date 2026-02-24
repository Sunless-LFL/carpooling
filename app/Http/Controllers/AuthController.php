<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // --- REGISTER (SIGN UP) ---

    // 1. Show the form
    public function showRegister() {
        return view('auth.register');
    }

    // 2. Handle the form submission
    public function register(Request $request) {
        // Validation: Ensure data is correct before saving
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email', // Check if email already exists
            'password' => 'required|min:6|confirmed' // "confirmed" checks if password matches password_confirmation
        ]);

        // Create User
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'telephone' => $validated['telephone'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Securely hash the password
             'role' => $request->role ?? 'passager', 
        ]);

        // Log them in automatically
        Auth::login($user);

        // Send to home page
        return redirect()->route('home');
    }

    // --- LOGIN ---

    // 1. Show the form
    public function showLogin() {
        return view('auth.login');
    }

    // 2. Handle the login logic
    public function login(Request $request) {
        // Validate inputs
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Try to log in
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Security measure against session fixation
            return redirect()->route('home');
        }

        // If failed, go back with error
        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    // --- LOGOUT ---
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}