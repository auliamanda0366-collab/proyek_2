<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    private function fallbackRoute(string $portal, string $intent): string
    {
        if ($portal === 'admin') {
            return $intent === 'register' ? 'admin.register' : 'admin.login';
        }

        return $intent === 'register' ? 'pelanggan.register' : 'pelanggan.login';
    }

    public function redirect(Request $request, string $portal, string $intent)
    {
        if (!in_array($portal, ['user', 'admin'], true) || !in_array($intent, ['login', 'register'], true)) {
            abort(404);
        }

        $clientId = trim((string) config('services.google.client_id'));
        $clientSecret = trim((string) config('services.google.client_secret'));
        $fallback = $this->fallbackRoute($portal, $intent);

        if ($clientId === '' || $clientSecret === '') {
            return redirect()->route($fallback)
                ->with('error', 'Login/Daftar dengan Google belum dikonfigurasi. Lengkapi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env terlebih dahulu.');
        }

        $redirectUri = $this->resolveRedirectUri($request);

        $state = Str::random(40);
        session([
            'google_oauth_state' => $state,
            'google_oauth_portal' => $portal,
            'google_oauth_intent' => $intent,
            'google_oauth_redirect_uri' => $redirectUri,
        ]);
        $request->session()->save();

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    private function resolveRedirectUri(Request $request): string
    {
        $scheme = $request->getScheme();
        $httpHost = $request->getHttpHost();

        $appUrl = trim((string) config('app.url'));
        if ($appUrl !== '') {
            $appScheme = parse_url($appUrl, PHP_URL_SCHEME);
            $appHost = parse_url($appUrl, PHP_URL_HOST);
            if ($appScheme === 'https' && $appHost && strcasecmp($appHost, $request->getHost()) === 0) {
                $scheme = 'https';
            }
        }

        $requestCallback = $scheme . '://' . $httpHost . '/auth/google/callback';
        $configured = trim((string) config('services.google.redirect'));

        if ($configured !== '') {
            $configuredHost = parse_url($configured, PHP_URL_HOST);
            $configuredPort = parse_url($configured, PHP_URL_PORT);
            $requestHost = $request->getHost();
            $requestPort = $request->getPort();

            if ($configuredHost && strcasecmp($configuredHost, $requestHost) === 0 && $configuredPort === $requestPort) {
                return $configured;
            }
        }

        return $requestCallback;
    }

    public function callback(Request $request)
    {
        $expectedState = (string) session()->pull('google_oauth_state', '');
        $portal = (string) session()->pull('google_oauth_portal', 'user');
        $intent = (string) session()->pull('google_oauth_intent', 'login');

        if (!in_array($portal, ['user', 'admin'], true)) {
            $portal = 'user';
        }
        if (!in_array($intent, ['login', 'register'], true)) {
            $intent = 'login';
        }

        $fallback = $this->fallbackRoute($portal, $intent);

        if ($request->has('error')) {
            return redirect()->route($fallback)
                ->with('error', 'Autentikasi Google dibatalkan atau ditolak.');
        }

        $incomingState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || !hash_equals($expectedState, $incomingState) || $code === '') {
            return redirect()->route($fallback)
                ->with('error', 'Sesi autentikasi Google tidak valid. Silakan coba lagi.');
        }

        $clientId = trim((string) config('services.google.client_id'));
        $clientSecret = trim((string) config('services.google.client_secret'));
        $redirectUri = trim((string) session()->pull('google_oauth_redirect_uri', ''))
            ?: $this->resolveRedirectUri($request);

        if ($clientId === '' || $clientSecret === '') {
            return redirect()->route($fallback)
                ->with('error', 'Konfigurasi Google OAuth belum lengkap di file .env.');
        }

        try {
            $tokenResponse = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code',
            ]);

            if (!$tokenResponse->successful()) {
                Log::warning('Google OAuth token exchange failed', [
                    'status' => $tokenResponse->status(),
                    'error' => $tokenResponse->json('error'),
                    'error_description' => $tokenResponse->json('error_description'),
                    'redirect_uri' => $redirectUri,
                ]);

                return redirect()->route($fallback)
                    ->with('error', 'Gagal menukar token dari Google. Pastikan Redirect URI (' . $redirectUri . ') sudah terdaftar di Google Cloud Console.');
            }

            $accessToken = (string) ($tokenResponse->json('access_token') ?? '');
            if ($accessToken === '') {
                return redirect()->route($fallback)
                    ->with('error', 'Token akses Google tidak diterima.');
            }

            $userResponse = Http::withToken($accessToken)->timeout(15)->get('https://openidconnect.googleapis.com/v1/userinfo');
            if (!$userResponse->successful()) {
                return redirect()->route($fallback)
                    ->with('error', 'Gagal mengambil profil akun Google Anda.');
            }

            $profile = $userResponse->json();
            $email = strtolower(trim((string) ($profile['email'] ?? '')));
            if ($email === '') {
                return redirect()->route($fallback)
                    ->with('error', 'Akun Google tidak menyertakan alamat email.');
            }

            $name = trim((string) ($profile['name'] ?? ''));
            if ($name === '') {
                $name = explode('@', $email)[0];
            }
        } catch (\Throwable $e) {
            return redirect()->route($fallback)
                ->with('error', 'Terjadi kendala saat menghubungkan ke server Google. Silakan coba lagi.');
        }

        if ($portal === 'admin') {
            $admin = Admin::whereRaw('LOWER(email) = ?', [$email])->first();

            if (!$admin && $intent === 'login') {
                return redirect()->route('admin.login')
                    ->with('error', 'Akun Google (' . $email . ') belum terdaftar sebagai Admin. Silakan daftar akun admin terlebih dahulu.');
            }

            if (!$admin && $intent === 'register') {
                $admin = Admin::create([
                    'name' => Str::limit($name, 100, ''),
                    'email' => $email,
                    'phone' => null,
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'admin',
                ]);
            }

            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            $msg = $intent === 'register'
                ? 'Akun admin dengan Google berhasil dibuat! Selamat datang di Dashboard TAC Floristry.'
                : 'Berhasil masuk ke Dashboard Admin menggunakan akun Google.';

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', $msg);
        }

        // Portal Pelanggan (User)
        $pelanggan = Pelanggan::whereRaw('LOWER(email) = ?', [$email])->first();
        $createdNew = false;

        if (!$pelanggan) {
            $pelanggan = Pelanggan::create([
                'nama' => Str::limit($name, 100, ''),
                'email' => $email,
                'alamat' => '-',
                'no_hp' => '-',
                'password' => Hash::make(Str::random(32)),
            ]);
            $createdNew = true;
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

        $msg = $createdNew
            ? 'Registrasi dengan Google berhasil! Anda dapat melengkapi alamat & nomor WhatsApp di menu Profil.'
            : 'Berhasil masuk menggunakan akun Google. Selamat berbelanja!';

        return redirect()->intended(route('beranda'))
            ->with('success', $msg);
    }
}
