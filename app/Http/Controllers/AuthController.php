<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Halaman registrasi
    public function register()
    {
        return view('auth.register');
    }

    // Proses registrasi
    public function storeRegister(Request $request)
    {
        $isEmail = filter_var(
            $request->contact,
            FILTER_VALIDATE_EMAIL
        );

        $request->validate([
            'name' => 'required|string|max:255',

            'contact' => $isEmail
                ? 'required|email|unique:users,email'
                : 'required|string|max:20|unique:users,phone',

            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $isEmail ? $request->contact : null,
            'phone' => $isEmail ? null : $request->contact,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'Akun TAC Floristry berhasil dibuat!');
    }

    // Halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Proses login
    public function storeLogin(Request $request)
    {
        $request->validate([
            'contact' => 'required|string',
            'password' => 'required|string',
        ]);

        $contact = $request->contact;

        // Menentukan apakah pengguna login dengan email atau nomor HP
        $field = filter_var($contact, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'phone';

        // Memeriksa email/nomor HP dan password
        if (Auth::attempt([
            $field => $contact,
            'password' => $request->password,
        ])) {

            // Memperbarui session
            $request->session()->regenerate();

            $user = Auth::user();

            // Jika pengguna adalah admin
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with(
                        'success',
                        'Selamat datang di Dashboard Admin TAC Floristry!'
                    );
            }

            // Jika pengguna adalah pelanggan
            return redirect('/')
                ->with(
                    'success',
                    'Berhasil login ke akun TAC Floristry!'
                );
        }

        // Jika login gagal
        return back()
            ->withErrors([
                'contact' => 'Email/nomor WhatsApp atau kata sandi salah.',
            ])
            ->onlyInput('contact');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
