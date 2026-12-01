<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PelangganAuthController extends Controller
{
    // Halaman registrasi
    public function register()
    {
        if (session()->has('id_pelanggan')) {
            return redirect()->route('beranda');
        }

        return view('auth.register');
    }

    // Proses registrasi
    public function storeRegister(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|max:100|unique:pelanggan,email',
            'no_hp' => 'required|string|max:20',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
        ]);

        session([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'nama_pelanggan' => $pelanggan->nama,
        ]);

        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Registrasi berhasil! Selamat datang di TAC Floristry.');
    }

    // Halaman login
    public function login()
    {
        if (session()->has('id_pelanggan')) {
            return redirect()->route('beranda');
        }

        return view('auth.login');
    }

    // Proses login
    public function storeLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $pelanggan = Pelanggan::where(
            'email',
            $credentials['email']
        )->first();

        if (!$pelanggan || !Hash::check(
            $credentials['password'],
            $pelanggan->password
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->onlyInput('email');
        }

        session([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'nama_pelanggan' => $pelanggan->nama,
        ]);

        $request->session()->regenerate();

        return redirect()->intended(route('beranda'))
            ->with('success', 'Berhasil login. Selamat berbelanja!');
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget([
            'id_pelanggan',
            'nama_pelanggan',
        ]);

        $request->session()->regenerateToken();
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Kamu berhasil logout.');
    }
}