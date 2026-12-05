<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::findOrFail(session('id_pelanggan'));

        $totalPesanan = $pelanggan->pesanan()->count();
        $pesananSelesai = $pelanggan->pesanan()
            ->where('status_pesanan', 'selesai')
            ->count();
        $pesananAktif = $totalPesanan - $pesananSelesai;

        return view('profil.index', compact(
            'pelanggan',
            'totalPesanan',
            'pesananAktif',
            'pesananSelesai'
        ));
    }

    public function update(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(session('id_pelanggan'));

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => "required|email|max:100|unique:pelanggan,email,{$pelanggan->id_pelanggan},id_pelanggan",
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
        ]);

        $pelanggan->update($validated);

        session([
            'nama_pelanggan' => $pelanggan->nama,
            'email_pelanggan' => $pelanggan->email,
            'no_hp_pelanggan' => $pelanggan->no_hp,
            'alamat_pelanggan' => $pelanggan->alamat,
        ]);

        return redirect()->route('profil.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePhoto(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(session('id_pelanggan'));

        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (!Schema::hasColumn('pelanggan', 'foto_profil')) {
            return response()->json([
                'message' => 'Kolom foto_profil belum ada. Jalankan php artisan migrate terlebih dahulu.',
            ], 500);
        }

        if ($pelanggan->foto_profil && str_starts_with($pelanggan->foto_profil, 'storage/')) {
            $oldPath = substr($pelanggan->foto_profil, strlen('storage/'));
            Storage::disk('public')->delete($oldPath);
        }

        $path = $request->file('foto_profil')->store('profil', 'public');
        $photoPath = 'storage/' . $path;

        $pelanggan->update([
            'foto_profil' => $photoPath,
        ]);

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui!',
            'photo_url' => asset($photoPath),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(session('id_pelanggan'));

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($validated['current_password'], $pelanggan->password)) {
            return back()
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'])
                ->with('open_modal', 'securityModal');
        }

        $pelanggan->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profil.index')
            ->with('success', 'Kata sandi berhasil diperbarui!');
    }
}
