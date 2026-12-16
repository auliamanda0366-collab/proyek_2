@extends('admin.layouts.app')

@section('title', 'Profil & Pengaturan Admin')

@section('content')
@php
    $store = $storeProfile ?? \App\Support\StoreProfileConfig::load();
    $rawAdminAvatar = $admin?->foto_profil;
    $avatarUrl = !empty($rawAdminAvatar)
        ? (str_starts_with($rawAdminAvatar, 'http') ? $rawAdminAvatar : asset($rawAdminAvatar))
        : '';
    $logoUrl = !empty($store['store_logo']) ? asset($store['store_logo']) : '';
@endphp

    <div class="mx-auto max-w-2xl space-y-6">

        <!-- BACK & HEADING -->
        <section>
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink transition hover:text-mauve">
                <span>←</span>
                <span>Kembali ke Beranda</span>
            </a>
            <h1 class="mt-2 font-serif text-3xl font-bold text-ink md:text-4xl">Profil &amp; Pengaturan</h1>
            <p class="mt-1 text-sm text-muted">
                Kelola foto profil admin, logo &amp; nama usaha, pengaturan kata sandi, serta keluar dari akun.
            </p>
        </section>

        @if($errors->any())
            <div class="rounded-2xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali input Anda:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- CARD 1: PROFIL ADMIN & FOTO PROFIL -->
        <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6"
                 x-data="{
                    avatarPreview: @js($avatarUrl),
                    removeAvatar: false,
                    uploading: false,
                    statusMsg: '',
                    statusError: false,
                    async pickAvatar(event) {
                        const file = event.target.files[0];
                        if (!file) return;
                        this.removeAvatar = false;
                        this.uploading = true;
                        this.statusMsg = 'Mengunggah foto profil...';
                        this.statusError = false;

                        const reader = new FileReader();
                        reader.onload = e => { this.avatarPreview = e.target.result; };
                        reader.readAsDataURL(file);

                        try {
                            const formData = new FormData();
                            formData.append('_token', @js(csrf_token()));
                            formData.append('admin_avatar', file);

                            const res = await fetch(@js(route('admin.profil.avatar')), {
                                method: 'POST',
                                headers: { 'Accept': 'application/json' },
                                body: formData
                            });
                            const data = await res.json();
                            if (!res.ok) {
                                throw new Error(data.message || 'Gagal menyimpan foto profil.');
                            }
                            this.avatarPreview = data.url || this.avatarPreview;
                            this.statusMsg = data.message || 'Foto profil tersimpan!';
                            document.querySelectorAll('.admin-header-avatar').forEach(el => {
                                el.innerHTML = `<img src='${this.avatarPreview}' alt='Admin' class='h-full w-full object-cover'>`;
                            });
                            if (this.$refs.avatarInput) this.$refs.avatarInput.value = '';
                        } catch (err) {
                            this.statusError = true;
                            this.statusMsg = err.message || 'Gagal mengunggah foto profil.';
                        } finally {
                            this.uploading = false;
                        }
                    },
                    async clearAvatar() {
                        this.uploading = true;
                        this.statusMsg = 'Menghapus foto...';
                        this.statusError = false;
                        try {
                            const formData = new FormData();
                            formData.append('_token', @js(csrf_token()));
                            formData.append('remove', '1');
                            const res = await fetch(@js(route('admin.profil.avatar')), {
                                method: 'POST',
                                headers: { 'Accept': 'application/json' },
                                body: formData
                            });
                            const data = await res.json();
                            this.avatarPreview = '';
                            this.removeAvatar = false;
                            this.statusMsg = data.message || 'Foto profil dihapus.';
                            if (this.$refs.avatarInput) this.$refs.avatarInput.value = '';
                            window.location.reload();
                        } catch (err) {
                            this.statusError = true;
                            this.statusMsg = 'Gagal menghapus foto.';
                        } finally {
                            this.uploading = false;
                        }
                    }
                 }">
            <div class="mb-5 flex items-center gap-2.5">
                <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                </svg>
                <h2 class="text-base font-bold text-ink">Profil Admin</h2>
            </div>

            <form action="{{ route('admin.profil.akun') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="remove_avatar" :value="removeAvatar ? '1' : '0'">
                <input type="file" name="admin_avatar" accept="image/*" x-ref="avatarInput" @change="pickAvatar($event)" class="hidden">

                <!-- FOTO PROFIL -->
                <div class="flex flex-col items-center gap-4 rounded-2xl bg-pinksoft/60 p-4 sm:flex-row">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-pink-100 text-mauve shadow-sm">
                        <template x-if="avatarPreview">
                            <img :src="avatarPreview" alt="Foto Profil Admin" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!avatarPreview">
                            <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                            </svg>
                        </template>
                    </div>

                    <div class="flex-1 text-center sm:text-left">
                        <p class="text-sm font-bold text-ink">Foto Profil Admin</p>
                        <p class="mt-0.5 text-xs text-muted">Format gambar JPG, PNG, WEBP (maks. 10 MB) — langsung tersimpan saat dipilih.</p>
                        <p x-show="statusMsg" x-text="statusMsg"
                           class="mt-1.5 text-xs font-semibold"
                           :class="statusError ? 'text-red-600' : 'text-sageDark'"></p>
                        <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                            <button type="button"
                                    :disabled="uploading"
                                    @click="$refs.avatarInput.click()"
                                    class="rounded-full bg-mauve px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-mauvedark disabled:opacity-60">
                                <span x-text="uploading ? 'Menyimpan...' : 'Pilih Foto'">Pilih Foto</span>
                            </button>
                            <button type="button"
                                    x-show="avatarPreview"
                                    :disabled="uploading"
                                    @click="clearAvatar()"
                                    class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-red-500 shadow-sm transition hover:bg-red-50">
                                Hapus Foto
                            </button>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="admin_name" class="mb-1.5 block text-xs font-semibold text-ink">Nama Admin <span class="text-red-500">*</span></label>
                    <input type="text"
                           id="admin_name"
                           name="name"
                           value="{{ old('name', $admin?->name ?? 'Admin TAC Floristry') }}"
                           class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                           required>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="admin_email" class="mb-1.5 block text-xs font-semibold text-ink">Email Login <span class="text-red-500">*</span></label>
                        <input type="email"
                               id="admin_email"
                               name="email"
                               value="{{ old('email', $admin?->email ?? '') }}"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                               required>
                    </div>

                    <div>
                        <label for="admin_phone" class="mb-1.5 block text-xs font-semibold text-ink">Nomor WhatsApp Admin</label>
                        <input type="text"
                               id="admin_phone"
                               name="phone"
                               value="{{ old('phone', $admin?->phone ?? '') }}"
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white">
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-mauve py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                    Simpan Profil Admin
                </button>
            </form>
        </section>

        <!-- CARD 2: IDENTITAS & LOGO USAHA -->
        <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6"
                 x-data="{
                    logoPreview: @js($logoUrl),
                    removeLogo: false,
                    uploading: false,
                    statusMsg: '',
                    statusError: false,
                    async pickLogo(event) {
                        const file = event.target.files[0];
                        if (!file) return;
                        this.removeLogo = false;
                        this.uploading = true;
                        this.statusMsg = 'Mengunggah logo usaha...';
                        this.statusError = false;

                        const reader = new FileReader();
                        reader.onload = e => { this.logoPreview = e.target.result; };
                        reader.readAsDataURL(file);

                        try {
                            const formData = new FormData();
                            formData.append('_token', @js(csrf_token()));
                            formData.append('store_logo', file);

                            const res = await fetch(@js(route('admin.profil.logo')), {
                                method: 'POST',
                                headers: { 'Accept': 'application/json' },
                                body: formData
                            });
                            const data = await res.json();
                            if (!res.ok) {
                                throw new Error(data.message || 'Gagal menyimpan logo usaha.');
                            }
                            this.logoPreview = data.url || this.logoPreview;
                            this.statusMsg = data.message || 'Logo usaha tersimpan!';
                            document.querySelectorAll('.admin-header-logo').forEach(el => {
                                el.innerHTML = `<img src='${this.logoPreview}' alt='Logo' class='h-full w-full object-cover'>`;
                            });
                            if (this.$refs.logoInput) this.$refs.logoInput.value = '';
                        } catch (err) {
                            this.statusError = true;
                            this.statusMsg = err.message || 'Gagal mengunggah logo.';
                        } finally {
                            this.uploading = false;
                        }
                    },
                    async clearLogo() {
                        this.uploading = true;
                        this.statusMsg = 'Mengembalikan logo default...';
                        this.statusError = false;
                        try {
                            const formData = new FormData();
                            formData.append('_token', @js(csrf_token()));
                            formData.append('remove', '1');
                            await fetch(@js(route('admin.profil.logo')), {
                                method: 'POST',
                                headers: { 'Accept': 'application/json' },
                                body: formData
                            });
                            this.logoPreview = '';
                            this.removeLogo = false;
                            if (this.$refs.logoInput) this.$refs.logoInput.value = '';
                            window.location.reload();
                        } catch (err) {
                            this.statusError = true;
                            this.statusMsg = 'Gagal mereset logo.';
                        } finally {
                            this.uploading = false;
                        }
                    }
                 }">
            <div class="mb-5 flex items-center gap-2.5">
                <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path d="M3 10h18l-2-6H5zM5 10v10h14V10M9 20v-6h6v6"/>
                </svg>
                <h2 class="text-base font-bold text-ink">Identitas &amp; Logo Usaha</h2>
            </div>

            <form action="{{ route('admin.profil.usaha') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="remove_logo" :value="removeLogo ? '1' : '0'">
                <input type="file" name="store_logo" accept="image/*" x-ref="logoInput" @change="pickLogo($event)" class="hidden">

                <!-- LOGO USAHA -->
                <div class="flex flex-col items-center gap-4 rounded-2xl bg-pinksoft/60 p-4 sm:flex-row">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-pink-50 text-center shadow-sm">
                        <template x-if="logoPreview">
                            <img :src="logoPreview" alt="Logo Usaha" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!logoPreview">
                            <div>
                                <p class="font-serif text-lg font-bold leading-4 text-ink">TAC</p>
                                <p class="font-serif text-[10px] italic text-ink">Floristry</p>
                                <p class="mt-0.5 text-[5px] tracking-widest text-mauve">BOUQUET &amp; GIFT</p>
                            </div>
                        </template>
                    </div>

                    <div class="flex-1 text-center sm:text-left">
                        <p class="text-sm font-bold text-ink">Logo Usaha</p>
                        <p class="mt-0.5 text-xs text-muted">Logo tampil di header Admin &amp; Pelanggan (maks. 10 MB — langsung tersimpan saat dipilih).</p>
                        <p x-show="statusMsg" x-text="statusMsg"
                           class="mt-1.5 text-xs font-semibold"
                           :class="statusError ? 'text-red-600' : 'text-sageDark'"></p>
                        <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                            <button type="button"
                                    :disabled="uploading"
                                    @click="$refs.logoInput.click()"
                                    class="rounded-full bg-mauve px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-mauvedark disabled:opacity-60">
                                <span x-text="uploading ? 'Menyimpan...' : 'Upload Logo'">Upload Logo</span>
                            </button>
                            <button type="button"
                                    x-show="logoPreview"
                                    :disabled="uploading"
                                    @click="clearLogo()"
                                    class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-red-500 shadow-sm transition hover:bg-red-50">
                                Gunakan Default
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="store_name" class="mb-1.5 block text-xs font-semibold text-ink">Nama Usaha <span class="text-red-500">*</span></label>
                        <input type="text"
                               id="store_name"
                               name="store_name"
                               value="{{ old('store_name', $store['store_name'] ?? 'TAC Floristry') }}"
                               placeholder="TAC Floristry"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm font-semibold text-ink outline-none transition focus:border-mauve focus:bg-white"
                               required>
                    </div>

                    <div>
                        <label for="store_tagline" class="mb-1.5 block text-xs font-semibold text-ink">Tagline Singkat</label>
                        <input type="text"
                               id="store_tagline"
                               name="store_tagline"
                               value="{{ old('store_tagline', $store['store_tagline'] ?? 'BOUQUET & GIFT') }}"
                               placeholder="BOUQUET & GIFT"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white">
                    </div>
                </div>

                <div>
                    <label for="store_description" class="mb-1.5 block text-xs font-semibold text-ink">Subjudul / Deskripsi Usaha</label>
                    <input type="text"
                           id="store_description"
                           name="store_description"
                           value="{{ old('store_description', $store['store_description'] ?? '') }}"
                           placeholder="Beautiful flowers, beautiful moments"
                           class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="store_whatsapp" class="mb-1.5 block text-xs font-semibold text-ink">WhatsApp Toko</label>
                        <input type="text"
                               id="store_whatsapp"
                               name="store_whatsapp"
                               value="{{ old('store_whatsapp', $store['store_whatsapp'] ?? '') }}"
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white">
                    </div>

                    <div>
                        <label for="store_address" class="mb-1.5 block text-xs font-semibold text-ink">Alamat Usaha</label>
                        <input type="text"
                               id="store_address"
                               name="store_address"
                               value="{{ old('store_address', $store['store_address'] ?? '') }}"
                               placeholder="Alamat studio / toko"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white">
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-mauve py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                    Simpan Identitas Usaha
                </button>
            </form>
        </section>

        <!-- CARD 3: PENGATURAN KEAMANAN & KATA SANDI -->
        <section id="keamanan"
                 class="scroll-mt-24 rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6"
                 x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
            <div class="mb-5 flex items-center gap-2.5">
                <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                    <path stroke-linecap="round" d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
                <h2 class="text-base font-bold text-ink">Pengaturan Kata Sandi</h2>
            </div>

            <form action="{{ route('admin.profil.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-xs font-semibold text-ink">Kata Sandi Saat Ini <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input :type="showCurrent ? 'text' : 'password'"
                               id="current_password"
                               name="current_password"
                               placeholder="Masukkan kata sandi saat ini"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 pr-12 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                               required>
                        <button type="button"
                                @click="showCurrent = !showCurrent"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-muted hover:text-mauve"
                                x-text="showCurrent ? 'Tutup' : 'Lihat'"></button>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_password" class="mb-1.5 block text-xs font-semibold text-ink">Kata Sandi Baru <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input :type="showNew ? 'text' : 'password'"
                                   id="new_password"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 pr-12 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                                   required>
                            <button type="button"
                                    @click="showNew = !showNew"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-muted hover:text-mauve"
                                    x-text="showNew ? 'Tutup' : 'Lihat'"></button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-ink">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi kata sandi baru"
                                   class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 pr-12 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                                   required>
                            <button type="button"
                                    @click="showConfirm = !showConfirm"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-muted hover:text-mauve"
                                    x-text="showConfirm ? 'Tutup' : 'Lihat'"></button>
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-mauve py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                    Perbarui Kata Sandi
                </button>
            </form>
        </section>

        <!-- CARD 4: LOGOUT -->
        <section class="rounded-[28px] border border-red-100 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-base font-bold text-ink">Keluar dari Akun Admin</h2>
                    <p class="mt-0.5 text-xs text-muted">Akhiri sesi login admin di perangkat ini dengan aman.</p>
                </div>

                <form action="{{ route('admin.logout') }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin keluar dari akun admin?')"
                      class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-full bg-red-50 px-6 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-100 sm:w-auto">
                        Logout
                    </button>
                </form>
            </div>
        </section>

    </div>
@endsection
