
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil | TAC Floristry</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body>
@include('components.header')
<div class="profile-app">

    <main class="profile-main">

        <!-- PROFILE CARD -->
        <section class="profile-card">

            <div class="avatar-wrapper">

                <img
                    src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=300&q=85"
                    alt="Foto profil"
                    id="profileImage"
                >

                <label for="uploadPhoto" class="camera-button">
                    <i class="fa-solid fa-camera"></i>
                </label>

                <input
                    type="file"
                    id="uploadPhoto"
                    accept="image/*"
                    hidden
                >

            </div>

            <h1 id="profileName">DAY Yanti</h1>

            <p class="profile-contact">
                <span id="profileEmail">DAYPolindra@email.com</span>
                <span>•</span>
                <span id="profilePhone">0812-3456-7890</span>
            </p>

            <div class="member-badge">
                <span>🌸</span>
                TAC Floristry Member (8 pesanan)
            </div>

            <button
                type="button"
                class="edit-button"
                id="editProfileButton"
            >
                <i class="fa-solid fa-pen"></i>
                Edit Profil
            </button>

        </section>


        <!-- STATISTIK PESANAN -->
        <section class="statistics">

            <div class="stat-box">
                <strong class="stat-active">1</strong>
                <span>Pesanan Aktif</span>
            </div>

            <div class="stat-box">
                <strong class="stat-finished">8</strong>
                <span>Pesanan Selesai</span>
            </div>

        </section>


        <!-- PENGATURAN AKUN -->
        <section class="menu-section">

            <h2>Pengaturan Akun & Aktivitas</h2>

            <div class="menu-card">

                <!-- INFORMASI PROFIL -->
                <button
                    type="button"
                    class="menu-item"
                    id="personalInfoButton"
                >

                    <span class="menu-icon pink">
                        <i class="fa-regular fa-user"></i>
                    </span>

                    <span class="menu-text">
                        <strong>Informasi Pribadi & Profil</strong>
                        <small>Ubah nama, email, dan no WhatsApp</small>
                    </span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </button>


                <!-- RIWAYAT PESANAN -->
                <a href="{{ url('/pesanan') }}" class="menu-item">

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
                <button
                    type="button"
                    class="menu-item"
                    id="securityButton"
                >

                    <span class="menu-icon mauve">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </span>

                    <span class="menu-text">
                        <strong>Keamanan & Kata Sandi</strong>
                        <small>Ubah PIN, password</small>
                    </span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </button>

            </div>

        </section>


        <!-- PUSAT BANTUAN -->
        <section class="menu-section">

            <h2>Pusat Bantuan & Layanan</h2>

            <div class="menu-card">

                <a
                    href="https://wa.me/6281234567890"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="menu-item"
                >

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

<form action="{{ route('pelanggan.logout') }}" method="POST">
    @csrf

    <button type="submit" class="confirm-button">
        Ya, Keluar
    </button>
</form>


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

    <div
        class="modal-overlay"
        data-close="editProfileModal"
    ></div>

    <div class="modal-content">

        <div class="modal-header">

            <div>
                <h2>Edit Profil</h2>
                <p>Perbarui informasi pribadimu.</p>
            </div>

            <button
                type="button"
                class="modal-close"
                data-close="editProfileModal"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <form id="profileForm">

            <label for="editName">Nama Lengkap</label>
            <input type="text" id="editName" required>

            <label for="editEmail">Email</label>
            <input type="email" id="editEmail" required>

            <label for="editPhone">Nomor WhatsApp</label>
            <input type="tel" id="editPhone" required>

            <button type="submit" class="save-button">
                Simpan Perubahan
            </button>

        </form>

    </div>

</div>


<!-- MODAL KEAMANAN -->
<div class="modal" id="securityModal">

    <div
        class="modal-overlay"
        data-close="securityModal"
    ></div>

    <div class="modal-content">

        <div class="modal-header">

            <div>
                <h2>Keamanan & Kata Sandi</h2>
                <p>Informasi keamanan akun.</p>
            </div>

            <button
                type="button"
                class="modal-close"
                data-close="securityModal"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="security-info">

            <i class="fa-solid fa-shield-halved"></i>

            <p>
                Pengaturan perubahan kata sandi dan verifikasi akun
                akan tersedia setelah terhubung dengan backend Laravel.
            </p>

        </div>

        <button
            type="button"
            class="save-button"
            data-close="securityModal"
        >
            Mengerti
        </button>

    </div>

</div>


<!-- MODAL LOGOUT -->
<div class="modal" id="logoutModal">

    <div
        class="modal-overlay"
        data-close="logoutModal"
    ></div>

    <div class="modal-content logout-modal-content">

        <div class="logout-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <h2>Keluar dari Akun?</h2>

        <p>
            Apakah kamu yakin ingin keluar dari akun TAC Floristry?
        </p>

        <div class="logout-actions">

            <button
                type="button"
                class="cancel-button"
                data-close="logoutModal"
            >
                Batal
            </button>

            <button
                type="button"
                class="confirm-button"
                id="confirmLogout"
            >
                Ya, Keluar
            </button>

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
