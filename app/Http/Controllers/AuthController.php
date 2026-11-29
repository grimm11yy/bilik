<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Login memakai username + password.
     * Dicoba ke guard pemilik dulu, kalau gagal ke guard penyewa.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);
        $remember = $request->boolean('remember');

        foreach (['pemilik', 'penyewa'] as $guard) {
            if (Auth::guard($guard)->attempt($credentials, $remember)) {
                $request->session()->regenerate();

                return redirect()->intended(route('dashboard'));
            }
        }

        throw ValidationException::withMessages([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Registrasi hanya untuk calon penyewa
    public function register(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:penyewa,nik'],
            'namaLengkap' => ['required', 'string', 'max:100'],
            'jenisKelamin' => ['required', 'in:L,P'],
            'noTelpon' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'alamatAsal' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'min:4', 'max:50', 'alpha_dash',
                Rule::unique('penyewa', 'username'),
                Rule::unique('pemilik', 'username'),
            ],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $penyewa = Penyewa::create($data);
        Auth::guard('penyewa')->login($penyewa);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil. Selamat datang di Bilik!');
    }

    public function logout(Request $request)
    {
        Auth::guard('pemilik')->logout();
        Auth::guard('penyewa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
