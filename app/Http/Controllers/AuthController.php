<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return $user->role === 'admin' ? redirect('/dashboard') : redirect('/user-dashboard');
        }
        return view('auth.login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return $user->role === 'admin' ? redirect('/dashboard') : redirect('/user-dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'name'     => 'required|string|max:255|min:2',
                'email'    => 'required|email|unique:users',
                'password' => 'required|string|min:6|confirmed',
            ], [
                'name.required' => 'Name is required',
                'name.min' => 'Name must be at least 2 characters',
                'email.required' => 'Email is required',
                'email.email' => 'Email must be valid',
                'email.unique' => 'Email is already registered',
                'password.required' => 'Password is required',
                'password.min' => 'Password must be at least 6 characters',
                'password.confirmed' => 'Passwords do not match',
            ]);

            // Create user
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'user',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Redirecting to login...',
                'user' => $user,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Registration Error: ' . $e->getMessage());
            \Log::error('Stack: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($validated)) {
            $user = Auth::user();
            $request->session()->regenerate();

            // Check role and redirect
            if ($user->role === 'admin') {
                return redirect('/dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
            } else {
                return redirect('/user-dashboard')->with('success', 'Welcome, ' . $user->name . '!');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully!');
    }
}