<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Halaman registrasi pelanggan
    public function register()
    {
        return view('auth.register');
    }

    // Proses registrasi pelanggan
    public function storeRegister(Request $request)
    {
        $isEmail = filter_var(
            $request->contact,
            FILTER_VALIDATE_EMAIL
        );

        $request->validate([
            'name' => 'required|string|max:255',

            'contact' => $isEmail
                ? 'required|email|unique:pelanggan,email'
                : 'required|string|max:20|unique:pelanggan,no_hp',

            'password' => 'required|string|min:8|confirmed',
        ]);

        // Menyimpan pelanggan ke tabel pelanggan
        $pelanggan = Pelanggan::create([
            'nama' => $request->name,
            'email' => $isEmail ? $request->contact : null,
            'no_hp' => $isEmail ? null : $request->contact,
            'password' => Hash::make($request->password),
        ]);

        // Login otomatis setelah registrasi
        Auth::guard('web')->login($pelanggan);

        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'Akun TAC Floristry berhasil dibuat!');
    }

    // Halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Proses login pelanggan dan admin
    public function storeLogin(Request $request)
    {
        $request->validate([
            'contact' => 'required|string',
            'password' => 'required|string',
        ]);

        $contact = $request->contact;

        $isEmail = filter_var(
            $contact,
            FILTER_VALIDATE_EMAIL
        );

        // Menentukan kolom login pelanggan
        $fieldPelanggan = $isEmail ? 'email' : 'no_hp';

        // Menentukan kolom login admin
        $fieldAdmin = $isEmail ? 'email' : 'phone';

        // Memeriksa akun pelanggan
        $pelangganCredentials = [
            $fieldPelanggan => $contact,
            'password' => $request->password,
        ];

        if (Auth::guard('web')->attempt($pelangganCredentials)) {
            $request->session()->regenerate();

            return redirect('/')
                ->with('success', 'Berhasil login ke akun TAC Floristry!');
        }

        // Jika bukan pelanggan, periksa akun admin
        $adminCredentials = [
            $fieldAdmin => $contact,
            'password' => $request->password,
        ];

        if (Auth::guard('admin')->attempt($adminCredentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')
                ->with(
                    'success',
                    'Selamat datang di Dashboard Admin TAC Floristry!'
                );
        }

        // Jika email/nomor HP atau password salah
        return back()
            ->withErrors([
                'contact' => 'Email/nomor WhatsApp atau kata sandi salah.',
            ])
            ->onlyInput('contact');
    }

    // Proses logout
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
