<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function storeLogin(Request $request)
    {
        $request->validate([
            'contact' => 'required|string',
            'password' => 'required|string',
        ]);

        $contact = $request->contact;
        $field = filter_var($contact, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([
            $field => $contact,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();

            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['contact' => 'Akun ini bukan akun admin.'])
                    ->onlyInput('contact');
            }

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Dashboard Admin TAC Floristry!');
        }

        return back()
            ->withErrors(['contact' => 'Email/nomor WhatsApp atau kata sandi salah.'])
            ->onlyInput('contact');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Admin berhasil logout.');
    }
}
