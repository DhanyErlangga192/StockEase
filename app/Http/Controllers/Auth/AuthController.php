<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses registrasi pengguna
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
            'status' => 'pending',
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Registration successful! Your account is awaiting admin approval.');
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login pengguna
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Memeriksa status persetujuan akun
            if ($user->status !== 'approved') {

                $status = $user->status;

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($status === 'pending') {
                    throw ValidationException::withMessages([
                        'email' => 'Your account is awaiting admin approval.',
                    ]);
                }

                if ($status === 'rejected') {
                    throw ValidationException::withMessages([
                        'email' => 'Your account registration has been rejected.',
                    ]);
                }

                throw ValidationException::withMessages([
                    'email' => 'Your account is not authorized to access the system.',
                ]);
            }

            return redirect()->intended(route('dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ]);
    }

    // Memproses logout pengguna
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}