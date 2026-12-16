<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function register()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.register');
    }

    public function storeRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:admin,email',
            'phone' => 'nullable|string|max:20|unique:admin,phone',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'name.required' => 'Nama lengkap admin wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email admin tersebut sudah terdaftar.',
            'phone.unique' => 'Nomor WhatsApp tersebut sudah terdaftar pada akun admin lain.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $admin = Admin::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $request->filled('phone') ? trim((string) $validated['phone']) : null,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Akun admin berhasil dibuat! Selamat datang di Dashboard TAC Floristry.');
    }

    public function storeLogin(Request $request)
    {
        $request->validate([
            'contact' => 'required|string',
            'password' => 'required|string',
        ]);

        $contact = trim((string) $request->contact);
        $isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false;
        $plainPassword = (string) $request->password;

        $admin = $isEmail
            ? Admin::whereRaw('LOWER(email) = ?', [strtolower($contact)])->first()
            : Admin::where('phone', $contact)->first();
        $isValid = false;

        if ($admin) {
            $stored = (string) ($admin->password ?? '');
            $isHashed = password_get_info($stored)['algo'] !== null;

            if ($isHashed) {
                $isValid = Hash::check($plainPassword, $stored);
            } elseif ($stored !== '' && hash_equals($stored, $plainPassword)) {
                $isValid = true;
                $admin->password = Hash::make($plainPassword);
                $admin->save();
            }
        }

        if ($isValid) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Dashboard Admin TAC Floristry!');
        }

        return back()
            ->withErrors(['contact' => 'Email/nomor WhatsApp atau kata sandi salah.'])
            ->onlyInput('contact');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Admin berhasil logout.');
    }
}
