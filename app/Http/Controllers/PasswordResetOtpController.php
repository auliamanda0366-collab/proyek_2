<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetOtpMail;
use App\Models\Admin;
use App\Models\Pelanggan;
use App\Support\PasswordOtpStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class PasswordResetOtpController extends Controller
{
    public function showUserRequest()
    {
        return $this->showRequestForm('user');
    }

    public function sendUserCode(Request $request)
    {
        return $this->sendCode($request, 'user');
    }

    public function showUserVerify(Request $request)
    {
        return $this->showVerifyForm($request, 'user');
    }

    public function resetUserPassword(Request $request)
    {
        return $this->resetPassword($request, 'user');
    }

    public function showAdminRequest()
    {
        return $this->showRequestForm('admin');
    }

    public function sendAdminCode(Request $request)
    {
        return $this->sendCode($request, 'admin');
    }

    public function showAdminVerify(Request $request)
    {
        return $this->showVerifyForm($request, 'admin');
    }

    public function resetAdminPassword(Request $request)
    {
        return $this->resetPassword($request, 'admin');
    }

    private function showRequestForm(string $portal)
    {
        return view('auth.password-otp-request', [
            'portal' => $portal,
        ]);
    }

    private function showVerifyForm(Request $request, string $portal)
    {
        $email = strtolower(trim((string) old('email', (string) ($request->query('email') ?: session("otp_reset_email_{$portal}", '')))));

        if ($email === '') {
            $requestRoute = $portal === 'admin' ? 'admin.password.request' : 'pelanggan.password.request';

            return redirect()->route($requestRoute)
                ->with('error', 'Masukkan email Gmail terlebih dahulu untuk menerima kode verifikasi.');
        }

        $token = trim((string) old('reset_token', (string) $request->query('token', '')));
        $verifiedToken = null;
        $tokenError = null;

        if ($token !== '') {
            $tokenResult = PasswordOtpStore::verifyToken($portal, $email, $token);
            if ($tokenResult['ok']) {
                $verifiedToken = $token;
                session(["otp_reset_email_{$portal}" => $email]);
            } else {
                $tokenError = $tokenResult['message'];
            }
        }

        return view('auth.password-otp-verify', [
            'portal' => $portal,
            'email' => $email,
            'verifiedToken' => $verifiedToken,
            'tokenError' => $tokenError,
        ]);
    }

    private function sendCode(Request $request, string $portal)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:100',
        ], [
            'email.required' => 'Alamat email Gmail wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));

        if ($portal === 'admin') {
            $account = Admin::whereRaw('LOWER(email) = ?', [$email])->first();
            $recipientName = $account?->name ?? 'Admin TAC Floristry';
            $verifyRoute = 'admin.password.verify.form';
        } else {
            $account = Pelanggan::whereRaw('LOWER(email) = ?', [$email])->first();
            $recipientName = $account?->nama ?? 'Pelanggan TAC Floristry';
            $verifyRoute = 'pelanggan.password.verify.form';
        }

        if (!$account) {
            return back()
                ->withErrors(['email' => 'Email Gmail tersebut tidak terdaftar pada akun ' . ($portal === 'admin' ? 'Admin' : 'Pelanggan') . '.'])
                ->withInput();
        }

        $cooldown = PasswordOtpStore::canResend($portal, $email);
        if ($cooldown > 0) {
            return redirect()->route($verifyRoute, ['email' => $email])
                ->with('error', "Tunggu {$cooldown} detik sebelum meminta kode verifikasi baru.");
        }

        $issued = PasswordOtpStore::issue($portal, $email);
        $verifyPath = route($verifyRoute, [
            'email' => $email,
            'token' => $issued['token'],
        ], false);
        $resetUrl = $request->getSchemeAndHttpHost() . $verifyPath;

        try {
            Mail::to($email)->send(new PasswordResetOtpMail(
                recipientName: $recipientName,
                otpCode: $issued['code'],
                portalLabel: $portal === 'admin' ? 'Admin' : 'Pelanggan',
                expiresMinutes: $issued['expires_minutes'],
                resetUrl: $resetUrl,
            ));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email reset password', [
                'portal' => $portal,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
            PasswordOtpStore::clear($portal, $email);

            return back()
                ->withErrors(['email' => 'Gagal mengirim email kode verifikasi. Periksa konfigurasi MAIL_* / Gmail SMTP di file .env.'])
                ->withInput();
        }

        session(["otp_reset_email_{$portal}" => $email]);

        $redirect = redirect()->route($verifyRoute, ['email' => $email])
            ->with('success', 'Kode verifikasi 6 digit telah dikirim ke Gmail ' . $email . '.');

        if (config('mail.default') === 'log' && app()->isLocal()) {
            $redirect->with("otp_dev_code_{$portal}", $issued['code']);
        }

        return $redirect;
    }

    private function resetPassword(Request $request, string $portal)
    {
        $hasToken = $request->filled('reset_token');

        $validated = $request->validate([
            'email' => 'required|email|max:100',
            'reset_token' => 'nullable|string',
            'otp_code' => $hasToken ? 'nullable|digits:6' : 'required|digits:6',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'otp_code.required' => 'Kode verifikasi 6 digit wajib diisi.',
            'otp_code.digits' => 'Kode verifikasi harus berupa 6 digit angka.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = strtolower(trim($validated['email']));
        $result = $hasToken
            ? PasswordOtpStore::verifyToken($portal, $email, (string) ($validated['reset_token'] ?? ''))
            : PasswordOtpStore::verify($portal, $email, (string) ($validated['otp_code'] ?? ''));

        if (!$result['ok']) {
            $errorField = $hasToken ? 'reset_token' : 'otp_code';

            return back()
                ->withErrors([$errorField => $result['message']])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        if ($portal === 'admin') {
            $account = Admin::whereRaw('LOWER(email) = ?', [$email])->first();
            $loginRoute = 'admin.login';
        } else {
            $account = Pelanggan::whereRaw('LOWER(email) = ?', [$email])->first();
            $loginRoute = 'pelanggan.login';
        }

        if (!$account) {
            return back()
                ->withErrors(['email' => 'Akun dengan email tersebut tidak ditemukan.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $account->password = Hash::make($validated['password']);
        $account->save();

        PasswordOtpStore::clear($portal, $email);
        session()->forget(["otp_reset_email_{$portal}", "otp_dev_code_{$portal}"]);

        return redirect()->route($loginRoute)
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}
