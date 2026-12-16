<?php

namespace Tests\Feature;

use App\Mail\PasswordResetOtpMail;
use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PasswordResetViaGmailTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pelanggan_can_reset_password_via_direct_gmail_link(): void
    {
        Storage::fake('local');
        Mail::fake();

        $email = 'reset-user-' . uniqid() . '@gmail.com';
        $pelanggan = Pelanggan::create([
            'nama' => 'Pelanggan Reset',
            'alamat' => 'Indramayu',
            'email' => $email,
            'no_hp' => '081234567890',
            'password' => Hash::make('OldPassword123!'),
        ]);

        $this->post(route('pelanggan.password.send'), [
            'email' => strtoupper($email),
        ])->assertRedirect();

        $sentMail = null;
        Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use ($email, &$sentMail) {
            if ($mail->hasTo($email)) {
                $sentMail = $mail;
                return true;
            }
            return false;
        });

        $this->assertNotNull($sentMail);
        $this->assertNotEmpty($sentMail->resetUrl);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $sentMail->otpCode);

        // Buka link dari Gmail langsung
        $this->get($sentMail->resetUrl)
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru')
            ->assertSee('reset_token');

        parse_str((string) parse_url($sentMail->resetUrl, PHP_URL_QUERY), $query);

        $this->post(route('pelanggan.password.reset'), [
            'email' => $email,
            'reset_token' => $query['token'],
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('pelanggan.login'));

        $pelanggan->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $pelanggan->password));
    }

    public function test_admin_can_reset_password_via_6_digit_otp_from_gmail(): void
    {
        Storage::fake('local');
        Mail::fake();

        $email = 'reset-admin-' . uniqid() . '@gmail.com';
        $admin = Admin::create([
            'name' => 'Admin Reset',
            'email' => $email,
            'phone' => null,
            'password' => Hash::make('OldAdminPass123!'),
            'role' => 'admin',
        ]);

        $this->post(route('admin.password.send'), [
            'email' => $email,
        ])->assertRedirect();

        $sentMail = null;
        Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use ($email, &$sentMail) {
            if ($mail->hasTo($email)) {
                $sentMail = $mail;
                return true;
            }
            return false;
        });

        $this->assertNotNull($sentMail);

        // Kode salah ditolak
        $this->post(route('admin.password.reset'), [
            'email' => $email,
            'otp_code' => '000000' === $sentMail->otpCode ? '111111' : '000000',
            'password' => 'NewAdminPass123!',
            'password_confirmation' => 'NewAdminPass123!',
        ])->assertSessionHasErrors('otp_code');

        // Kode benar berhasil ubah sandi
        $this->post(route('admin.password.reset'), [
            'email' => $email,
            'otp_code' => $sentMail->otpCode,
            'password' => 'NewAdminPass123!',
            'password_confirmation' => 'NewAdminPass123!',
        ])->assertRedirect(route('admin.login'));

        $admin->refresh();
        $this->assertTrue(Hash::check('NewAdminPass123!', $admin->password));
    }
}
