<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\StoreProfileConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
        if ($request->boolean('remove')) {
            $old = StoreProfileConfig::load()['admin_avatar'] ?? null;
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
            StoreProfileConfig::save(['admin_avatar' => null]);

            return response()->json([
                'message' => 'Foto profil admin dihapus.',
                'url' => null,
            ]);
        }

        $request->validate([
            'admin_avatar' => 'required|image|max:10240',
        ]);

        Storage::disk('public')->makeDirectory('store');

        $old = StoreProfileConfig::load()['admin_avatar'] ?? null;
        if ($old && str_starts_with($old, 'storage/')) {
            Storage::disk('public')->delete(substr($old, strlen('storage/')));
        }

        $path = 'storage/' . $request->file('admin_avatar')->store('store', 'public');
        StoreProfileConfig::save(['admin_avatar' => $path]);

        return response()->json([
            'message' => 'Foto profil admin berhasil diperbarui!',
            'url' => asset($path) . '?v=' . time(),
        ]);
    }

    public function uploadLogo(Request $request)
    {
        if ($request->boolean('remove')) {
            $old = StoreProfileConfig::load()['store_logo'] ?? null;
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
            StoreProfileConfig::save(['store_logo' => null]);

            return response()->json([
                'message' => 'Logo usaha dikembalikan ke default.',
                'url' => null,
            ]);
        }

        $request->validate([
            'store_logo' => 'required|image|max:10240',
        ]);

        Storage::disk('public')->makeDirectory('store');

        $old = StoreProfileConfig::load()['store_logo'] ?? null;
        if ($old && str_starts_with($old, 'storage/')) {
            Storage::disk('public')->delete(substr($old, strlen('storage/')));
        }

        $path = 'storage/' . $request->file('store_logo')->store('store', 'public');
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
            $old = StoreProfileConfig::load()['admin_avatar'] ?? null;
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
            StoreProfileConfig::save(['admin_avatar' => null]);
        } elseif ($request->hasFile('admin_avatar')) {
            Storage::disk('public')->makeDirectory('store');
            $old = StoreProfileConfig::load()['admin_avatar'] ?? null;
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
            $path = 'storage/' . $request->file('admin_avatar')->store('store', 'public');
            StoreProfileConfig::save(['admin_avatar' => $path]);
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
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
            $updateData['store_logo'] = null;
        } elseif ($request->hasFile('store_logo')) {
            Storage::disk('public')->makeDirectory('store');
            $old = StoreProfileConfig::load()['store_logo'] ?? null;
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
            $updateData['store_logo'] = 'storage/' . $request->file('store_logo')->store('store', 'public');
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
}
