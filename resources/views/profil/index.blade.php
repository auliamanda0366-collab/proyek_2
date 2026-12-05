<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Profil | TAC Floristry</title>

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>

<body>
    @include('components.header', ['showCart' => true])

    @php
        $initials = collect(explode(' ', trim($pelanggan->nama)))
            ->filter()
            ->take(2)
            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $defaultAvatar = 'data:image/svg+xml;utf8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">'
            . '<rect width="200" height="200" rx="100" fill="#fce8ec"/>'
            . '<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" '
            . 'font-family="Georgia, serif" font-size="72" font-weight="bold" fill="#a34e65">'
            . e($initials ?: 'T')
            . '</text></svg>'
        );

        $profilePhotoUrl = $pelanggan->foto_profil
            ? asset($pelanggan->foto_profil)
            : $defaultAvatar;
    @endphp

    <div class="profile-app" data-photo-url="{{ route('profil.photo') }}" data-success="{{ session('success') }}"
        data-error="{{ $errors->first() }}"
        data-open-modal="{{ session('open_modal') ?? ($errors->hasAny(['nama', 'email', 'no_hp', 'alamat']) ? 'editProfileModal' : ($errors->hasAny(['current_password', 'password']) ? 'securityModal' : '')) }}">

        <main class="profile-main">

            <!-- PROFILE CARD -->
            <section class="profile-card">

                <div class="avatar-wrapper">

                    <img src="{{ $profilePhotoUrl }}" alt="Foto profil {{ $pelanggan->nama }}" id="profileImage">

                    <label for="uploadPhoto" class="camera-button" title="Ubah foto profil">
                        <i class="fa-solid fa-camera"></i>
                    </label>

                    <input type="file" id="uploadPhoto" accept="image/*" hidden>

                </div>

                <h1 id="profileName">{{ $pelanggan->nama }}</h1>

                <p class="profile-contact">
                    <span id="profileEmail">{{ $pelanggan->email }}</span>
                    <span>•</span>
                    <span id="profilePhone">{{ $pelanggan->no_hp }}</span>
                </p>

                <p class="profile-contact" id="profileAddress">
                    <i class="fa-solid fa-location-dot" style="color: #a34e65;"></i>
                    <span>{{ $pelanggan->alamat }}</span>
                </p>

                <div class="member-badge">
                    <span>🌸</span>
                    TAC Floristry Member ({{ $totalPesanan }} pesanan)
                </div>

                <button type="button" class="edit-button" id="editProfileButton">
                    <i class="fa-solid fa-pen"></i>
                    Edit Profil
                </button>

            </section>


            <!-- STATISTIK PESANAN -->
            <section class="statistics">

                <div class="stat-box">
                    <strong class="stat-active">{{ $pesananAktif }}</strong>
                    <span>Pesanan Aktif</span>
                </div>

                <div class="stat-box">
                    <strong class="stat-finished">{{ $pesananSelesai }}</strong>
                    <span>Pesanan Selesai</span>
                </div>

            </section>


            <!-- PENGATURAN AKUN -->
            <section class="menu-section">

                <h2>Pengaturan Akun & Aktivitas</h2>

                <div class="menu-card">

                    <!-- INFORMASI PROFIL -->
                    <button type="button" class="menu-item" id="personalInfoButton">

                        <span class="menu-icon pink">
                            <i class="fa-regular fa-user"></i>
                        </span>

                        <span class="menu-text">
                            <strong>Informasi Pribadi & Profil</strong>
                            <small>Ubah nama, email, no WhatsApp, & alamat</small>
                        </span>

                        <i class="fa-solid fa-chevron-right arrow"></i>

                    </button>


                    <!-- RIWAYAT PESANAN -->
                    <a href="{{ route('riwayat-pesanan.index') }}" class="menu-item">

                        <span class="menu-icon green">
                            <i class="fa-solid fa-box-archive"></i>
                        </span>

                        <span class="menu-text">
                            <strong>Riwayat Semua Pesanan</strong>
                            <small>Invoice, progres, & pesan ulang buket</small>
                        </span>

                        <i class="fa-solid fa-chevron-right arrow"></i>

                    </a>


                    <!-- KEAMANAN -->
                    <button type="button" class="menu-item" id="securityButton">

                        <span class="menu-icon mauve">
                            <i class="fa-solid fa-lock"></i>
                        </span>

                        <span class="menu-text">
                            <strong>Keamanan & Kata Sandi</strong>
                            <small>Ubah kata sandi akun kamu</small>
                        </span>

                        <i class="fa-solid fa-chevron-right arrow"></i>

                    </button>

                </div>

            </section>


            <!-- PUSAT BANTUAN -->
            <section class="menu-section">

                <h2>Pusat Bantuan & Layanan</h2>

                <div class="menu-card">

                    <a href="https://wa.me/6289661159171" target="_blank" rel="noopener noreferrer" class="menu-item">

                        <span class="menu-icon green">
                            <i class="fa-regular fa-message"></i>
                        </span>

                        <span class="menu-text">

                            <strong>
                                Tanya Florist via WhatsApp
                                <span class="online-dot"></span>
                            </strong>

                            <small>
                                Respon cepat buket instan • 08.00 - 21.00
                            </small>

                        </span>

                        <i class="fa-solid fa-arrow-up-right-from-square arrow"></i>

                    </a>

                </div>

            </section>

            <button type="button" class="logout-button" id="logoutButton">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar dari Akun
            </button>

            <!-- FOOTER -->
            <footer class="profile-footer">
                <p>App v2.4.0</p>
                <span>Dibuat dengan <b>♥</b> untuk momen berhargamu</span>
            </footer>

        </main>

        @include('components.bottom-nav')
    </div>


    <!-- MODAL EDIT PROFIL -->
    <div class="modal" id="editProfileModal">

        <div class="modal-overlay" data-close="editProfileModal"></div>

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h2>Edit Profil</h2>
                    <p>Perbarui informasi akunmu.</p>
                </div>

                <button type="button" class="modal-close" data-close="editProfileModal">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <form id="profileForm" action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <label for="editName">Nama Lengkap</label>
                <input type="text" id="editName" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required>

                <label for="editEmail">Email</label>
                <input type="email" id="editEmail" name="email" value="{{ old('email', $pelanggan->email) }}" required>

                <label for="editPhone">Nomor WhatsApp / HP</label>
                <input type="tel" id="editPhone" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" required>

                <label for="editAddress">Alamat Lengkap</label>
                <input type="text" id="editAddress" name="alamat" value="{{ old('alamat', $pelanggan->alamat) }}"
                    required>

                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>


    <!-- MODAL KEAMANAN -->
    <div class="modal" id="securityModal">

        <div class="modal-overlay" data-close="securityModal"></div>

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h2>Keamanan & Kata Sandi</h2>
                    <p>Perbarui kata sandi akun kamu.</p>
                </div>

                <button type="button" class="modal-close" data-close="securityModal">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <form id="securityForm" action="{{ route('profil.password') }}" method="POST">
                @csrf
                @method('PUT')

                <label for="currentPassword"
                    style="display:block;margin:13px 0 6px;font-size:11px;font-weight:600;">Kata Sandi Saat Ini</label>
                <input type="password" id="currentPassword" name="current_password"
                    style="width:100%;padding:12px;border:1px solid #f1e2e6;border-radius:12px;background:#fffafa;font-size:12px;"
                    required>

                <label for="newPassword" style="display:block;margin:13px 0 6px;font-size:11px;font-weight:600;">Kata
                    Sandi Baru (min. 8 karakter)</label>
                <input type="password" id="newPassword" name="password"
                    style="width:100%;padding:12px;border:1px solid #f1e2e6;border-radius:12px;background:#fffafa;font-size:12px;"
                    required>

                <label for="confirmPassword"
                    style="display:block;margin:13px 0 6px;font-size:11px;font-weight:600;">Konfirmasi Kata Sandi
                    Baru</label>
                <input type="password" id="confirmPassword" name="password_confirmation"
                    style="width:100%;padding:12px;border:1px solid #f1e2e6;border-radius:12px;background:#fffafa;font-size:12px;"
                    required>

                <button type="submit" class="save-button">
                    Simpan Kata Sandi
                </button>
            </form>

        </div>

    </div>


    <!-- MODAL LOGOUT -->
    <div class="modal" id="logoutModal">

        <div class="modal-overlay" data-close="logoutModal"></div>

        <div class="modal-content logout-modal-content">

            <div class="logout-icon">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>

            <h2>Keluar dari Akun?</h2>

            <p>
                Apakah kamu yakin ingin keluar dari akun TAC Floristry?
            </p>

            <div class="logout-actions">

                <button type="button" class="cancel-button" data-close="logoutModal">
                    Batal
                </button>

                <form action="{{ route('pelanggan.logout') }}" method="POST" style="flex:1;">
                    @csrf
                    <button type="submit" class="confirm-button" style="width:100%;">
                        Ya, Keluar
                    </button>
                </form>

            </div>

        </div>

    </div>


    <!-- TOAST NOTIFICATION -->
    <div class="toast" id="profileToast">

        <i class="fa-solid fa-circle-check"></i>

        <span id="toastMessage"></span>

    </div>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('js/profil.js') }}" defer></script>

</body>

</html>