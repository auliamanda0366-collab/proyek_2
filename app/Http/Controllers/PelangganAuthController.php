<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PelangganAuthController extends Controller
{
    // Halaman registrasi pelanggan
    public function register()
    {
        if (session()->has('id_pelanggan')) {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.register');
    }

    // Proses registrasi pelanggan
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
            'email_pelanggan' => $pelanggan->email,
            'no_hp_pelanggan' => $pelanggan->no_hp,
            'alamat_pelanggan' => $pelanggan->alamat,
            'foto_profil_pelanggan' => $pelanggan->foto_profil,
        ]);

        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Registrasi berhasil! Selamat datang di TAC Floristry.');
    }

    // Halaman login pelanggan
    public function login()
    {
        if (session()->has('id_pelanggan')) {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.login');
    }

    // Proses login pelanggan
    public function storeLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $pelanggan = Pelanggan::where('email', trim((string) $credentials['email']))->first();
        $plainPassword = (string) $credentials['password'];
        $isValid = false;

        if ($pelanggan) {
            $stored = (string) ($pelanggan->password ?? '');
            $isBcrypt = str_starts_with($stored, '$2y$')
                || str_starts_with($stored, '$2a$')
                || str_starts_with($stored, '$2b$');

            if ($isBcrypt) {
                $isValid = Hash::check($plainPassword, $stored);
            } elseif ($stored !== '' && hash_equals($stored, $plainPassword)) {
                $isValid = true;
                $pelanggan->password = Hash::make($plainPassword);
                $pelanggan->save();
            }
        }

        if (!$isValid) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->onlyInput('email');
        }

        session([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'nama_pelanggan' => $pelanggan->nama,
            'email_pelanggan' => $pelanggan->email,
            'no_hp_pelanggan' => $pelanggan->no_hp,
            'alamat_pelanggan' => $pelanggan->alamat,
            'foto_profil_pelanggan' => $pelanggan->foto_profil,
        ]);

        $request->session()->regenerate();

        return redirect()->intended(route('beranda'))
            ->with('success', 'Berhasil login. Selamat berbelanja!');
    }

    // Logout pelanggan
    public function logout(Request $request)
    {
        $request->session()->forget([
            'id_pelanggan',
            'nama_pelanggan',
            'email_pelanggan',
            'no_hp_pelanggan',
            'alamat_pelanggan',
            'foto_profil_pelanggan',
        ]);

        $request->session()->regenerateToken();
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Kamu berhasil logout.');
    }
}
