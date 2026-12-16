<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\StoreProfileConfig;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $storeProfile = StoreProfileConfig::load();

        return view('admin.profil.index', compact('admin', 'storeProfile'));
    }

    public function uploadAvatar(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return response()->json([
                'message' => 'Sesi admin tidak ditemukan.',
            ], 401);
        }

        if ($request->boolean('remove')) {
            $old = $admin->foto_profil;
            $admin->update(['foto_profil' => null]);
            $this->deleteAdminAvatarIfUnused($old, (int) $admin->getKey());

            return response()->json([
                'message' => 'Foto profil admin dihapus.',
                'url' => null,
            ]);
        }

        $request->validate([
            'admin_avatar' => 'required|image|max:10240',
        ]);

        $old = $admin->foto_profil;
        $path = $this->storePublicImage($request->file('admin_avatar'), 'admin-avatar');
        $admin->update(['foto_profil' => $path]);
        $this->deleteAdminAvatarIfUnused($old, (int) $admin->getKey());

        return response()->json([
            'message' => 'Foto profil admin berhasil diperbarui!',
            'url' => asset($path) . '?v=' . time(),
        ]);
    }

    public function uploadLogo(Request $request)
    {
        if ($request->boolean('remove')) {
            $old = StoreProfileConfig::load()['store_logo'] ?? null;
            $this->deleteStoreImageFile($old);
            StoreProfileConfig::save(['store_logo' => null]);

            return response()->json([
                'message' => 'Logo usaha dikembalikan ke default.',
                'url' => null,
            ]);
        }

        $request->validate([
            'store_logo' => 'required|image|max:10240',
        ]);

        $old = StoreProfileConfig::load()['store_logo'] ?? null;
        $path = $this->storePublicImage($request->file('store_logo'), 'store-logo');
        $this->deleteStoreImageFile($old);
        StoreProfileConfig::save(['store_logo' => $path]);

        return response()->json([
            'message' => 'Logo usaha berhasil diperbarui!',
            'url' => asset($path) . '?v=' . time(),
        ]);
    }

    public function updateAkun(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        $pkName = $admin->getKeyName();
        $pkVal = $admin->getKey();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => "required|email|max:100|unique:admin,email,{$pkVal},{$pkName}",
            'phone' => 'nullable|string|max:20',
            'admin_avatar' => 'nullable|image|max:10240',
        ]);

        $admin->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
        ]);

        if ($request->boolean('remove_avatar')) {
            $old = $admin->foto_profil;
            $admin->update(['foto_profil' => null]);
            $this->deleteAdminAvatarIfUnused($old, (int) $pkVal);
        } elseif ($request->hasFile('admin_avatar')) {
            $old = $admin->foto_profil;
            $path = $this->storePublicImage($request->file('admin_avatar'), 'admin-avatar');
            $admin->update(['foto_profil' => $path]);
            $this->deleteAdminAvatarIfUnused($old, (int) $pkVal);
        }

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil akun admin berhasil diperbarui!');
    }

    public function updateUsaha(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:80',
            'store_tagline' => 'nullable|string|max:60',
            'store_description' => 'nullable|string|max:160',
            'store_whatsapp' => 'nullable|string|max:25',
            'store_address' => 'nullable|string|max:255',
            'store_logo' => 'nullable|image|max:10240',
        ]);

        $updateData = [
            'store_name' => trim($validated['store_name']),
            'store_tagline' => trim((string) ($validated['store_tagline'] ?? 'BOUQUET & GIFT')),
            'store_description' => trim((string) ($validated['store_description'] ?? '')),
            'store_whatsapp' => trim((string) ($validated['store_whatsapp'] ?? '')),
            'store_address' => trim((string) ($validated['store_address'] ?? '')),
        ];

        if ($request->boolean('remove_logo')) {
            $old = StoreProfileConfig::load()['store_logo'] ?? null;
            $this->deleteStoreImageFile($old);
            $updateData['store_logo'] = null;
        } elseif ($request->hasFile('store_logo')) {
            $old = StoreProfileConfig::load()['store_logo'] ?? null;
            $updateData['store_logo'] = $this->storePublicImage($request->file('store_logo'), 'store-logo');
            $this->deleteStoreImageFile($old);
        }

        StoreProfileConfig::save($updateData);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Identitas dan logo usaha berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($validated['current_password'], $admin->password)) {
            return redirect()->to(route('admin.profil.index') . '#keamanan')
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $admin->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->to(route('admin.profil.index') . '#keamanan')
            ->with('success', 'Kata sandi admin berhasil diperbarui!');
    }

    private function storePublicImage(UploadedFile $file, string $prefix): string
    {
        $destination = public_path('images');
        File::ensureDirectoryExists($destination);

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = $prefix . '-' . Str::uuid() . '.' . $extension;
        $file->move($destination, $filename);

        return 'images/' . $filename;
    }

    private function deleteStoreImageFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (str_starts_with($path, 'images/admin-avatar-') || str_starts_with($path, 'images/store-logo-')) {
            $fullPath = public_path($path);
            if (File::isFile($fullPath)) {
                File::delete($fullPath);
            }

            return;
        }

        if (str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }

    private function deleteAdminAvatarIfUnused(?string $path, int $excludeAdminId): void
    {
        if (!$path) {
            return;
        }

        $stillUsed = Admin::where('id', '!=', $excludeAdminId)
            ->where('foto_profil', $path)
            ->exists();

        if ($stillUsed) {
            return;
        }

        $this->deleteStoreImageFile($path);
    }
}
