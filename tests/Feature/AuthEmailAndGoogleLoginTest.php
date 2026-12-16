<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthEmailAndGoogleLoginTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pelanggan_can_login_with_case_insensitive_email(): void
    {
        $email = 'login-user-' . uniqid() . '@example.com';
        $pelanggan = Pelanggan::create([
            'nama' => 'Tester Login',
            'alamat' => 'Indramayu',
            'email' => $email,
            'no_hp' => '081234567890',
            'password' => Hash::make('SecretPass123!'),
        ]);

        $response = $this->post(route('pelanggan.login.store'), [
            'email' => '  ' . strtoupper($email) . ' ',
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect(route('beranda'));
        $this->assertSame($pelanggan->id_pelanggan, session('id_pelanggan'));
    }

    public function test_admin_can_login_with_case_insensitive_email(): void
    {
        $email = 'admin-login-' . uniqid() . '@tacfloristry.com';
        $admin = Admin::create([
            'name' => 'Admin Login Test',
            'email' => $email,
            'phone' => '0812' . random_int(10000000, 99999999),
            'password' => Hash::make('SecretAdmin123!'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'contact' => '  ' . strtoupper($email) . ' ',
            'password' => 'SecretAdmin123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_google_oauth_uses_active_host_redirect_uri_and_logs_in_pelanggan(): void
    {
        config([
            'app.url' => 'https://tacfloristry.jti-expo.id',
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://127.0.0.1:3000/auth/google/callback',
        ]);

        $redirectResponse = $this->get('https://tacfloristry.jti-expo.id/auth/google/user/login');
        $redirectResponse->assertRedirect();

        $targetUrl = $redirectResponse->headers->get('Location');
        $this->assertNotNull($targetUrl);

        parse_str((string) parse_url($targetUrl, PHP_URL_QUERY), $query);
        $this->assertSame('https://tacfloristry.jti-expo.id/auth/google/callback', $query['redirect_uri'] ?? null);
        $this->assertNotEmpty($query['state'] ?? null);

        $googleEmail = 'google-user-' . uniqid() . '@gmail.com';

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-google-token',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => strtoupper($googleEmail),
                'name' => 'Google Tester',
            ], 200),
        ]);

        $callbackResponse = $this->get('https://tacfloristry.jti-expo.id/auth/google/callback?' . http_build_query([
            'code' => 'fake-code',
            'state' => $query['state'],
        ]));

        $callbackResponse->assertRedirect(route('beranda'));
        $this->assertDatabaseHas('pelanggan', ['email' => $googleEmail]);
        $this->assertNotNull(session('id_pelanggan'));
    }

    public function test_google_oauth_logs_in_registered_admin(): void
    {
        config([
            'app.url' => 'https://tacfloristry.jti-expo.id',
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://127.0.0.1:3000/auth/google/callback',
        ]);

        $adminEmail = 'google-admin-' . uniqid() . '@gmail.com';
        $admin = Admin::create([
            'name' => 'Google Admin',
            'email' => $adminEmail,
            'phone' => null,
            'password' => Hash::make('SecretAdmin123!'),
            'role' => 'admin',
        ]);

        $redirectResponse = $this->get('https://tacfloristry.jti-expo.id/auth/google/admin/login');
        $targetUrl = $redirectResponse->headers->get('Location');
        parse_str((string) parse_url((string) $targetUrl, PHP_URL_QUERY), $query);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-admin-token',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => $adminEmail,
                'name' => 'Google Admin',
            ], 200),
        ]);

        $callbackResponse = $this->get('https://tacfloristry.jti-expo.id/auth/google/callback?' . http_build_query([
            'code' => 'fake-code',
            'state' => $query['state'],
        ]));

        $callbackResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }
}
