<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    // Tampilkan Form Login
    public function showLogin() {
        return view('auth.login');
    }

    // Tampilkan Form Register
    public function showRegister() {
        return view('auth.register');
    }

    // Proses Login Manual
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // PERBAIKAN: Arahkan ke Dashboard, bukan input jurnal
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ]);
    }

    // Lempar User ke Halaman Login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Terima Data Balik dari Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cek apakah user ini sudah pernah login pakai Google sebelumnya?
            $user = User::where('google_id', $googleUser->id)->first();

            if ($user) {
                // Kalau ada, langsung login
                Auth::login($user);
                // PERBAIKAN: Arahkan ke Dashboard
                return redirect()->intended('/dashboard');
            } else {
                // Kalau belum ada google_id, cek apakah emailnya sudah terdaftar manual?
                $existingUser = User::where('email', $googleUser->email)->first();

                if ($existingUser) {
                    // Link account
                    $existingUser->update([
                        'google_id' => $googleUser->id,
                        'google_token' => $googleUser->token,
                    ]);
                    Auth::login($existingUser);
                    // PERBAIKAN: Arahkan ke Dashboard
                    return redirect()->intended('/dashboard');
                } else {
                    // User Baru via Google
                    $newUser = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id' => $googleUser->id,
                        'google_token' => $googleUser->token,
                        'role' => 'admin',
                        'password' => Hash::make(Str::random(16))
                    ]);

                    Auth::login($newUser);
                    // PERBAIKAN: Arahkan ke Dashboard
                    return redirect()->intended('/dashboard');
                }
            }

        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['email' => 'Gagal login dengan Google, silakan coba lagi.']);
        }
    }

    // Proses Register Manual
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin'
        ]);

        Auth::login($user);

        // PERBAIKAN: Arahkan ke Dashboard
        return redirect('/dashboard');
    }

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
