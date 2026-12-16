// =====================================
// TAC FLORISTRY - PROFILE JAVASCRIPT
// =====================================

const $ = selector => document.querySelector(selector);
const $$ = selector => document.querySelectorAll(selector);

let toastTimer;

function showToast(message, isError = false) {
    const toast = $('#profileToast');
    if (!toast) return;

    toast.style.color = isError ? '#b33345' : '';
    $('#toastMessage').textContent = message;

    clearTimeout(toastTimer);
    toast.classList.add('show');

    toastTimer = setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// =====================================
// MODAL
// =====================================

function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;

    modal.classList.remove('show');

    if (!$('.modal.show')) {
        document.body.style.overflow = '';
    }
}

$$('[data-close]').forEach(button => {
    button.addEventListener('click', () => {
        closeModal(button.dataset.close);
    });
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        $$('.modal.show').forEach(modal => {
            closeModal(modal.id);
        });
    }
});

// =====================================
// EDIT PROFIL MODAL
// =====================================

$('#editProfileButton')?.addEventListener('click', () => openModal('editProfileModal'));
$('#personalInfoButton')?.addEventListener('click', () => openModal('editProfileModal'));
$('#securityButton')?.addEventListener('click', () => openModal('securityModal'));
$('#logoutButton')?.addEventListener('click', () => openModal('logoutModal'));

// =====================================
// UPLOAD FOTO PROFIL KE LARAVEL
// =====================================

$('#uploadPhoto')?.addEventListener('change', async event => {
    const file = event.target.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        showToast('File harus berupa gambar.', true);
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        showToast('Ukuran foto maksimal 2 MB.', true);
        return;
    }

    const app = $('.profile-app');
    const uploadUrl = app?.dataset.photoUrl;
    const csrfToken = $('meta[name="csrf-token"]')?.content;

    if (!uploadUrl || !csrfToken) {
        showToast('Konfigurasi upload tidak ditemukan.', true);
        return;
    }

    const formData = new FormData();
    formData.append('foto_profil', file);

    try {
        const response = await fetch(uploadUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();

        if (!response.ok) {
            showToast(data.message || 'Gagal mengunggah foto profil.', true);
            return;
        }

        const freshPhotoUrl = data.photo_url + '?t=' + Date.now();
        $('#profileImage').src = freshPhotoUrl;

        const headerAvatar = $('#headerUserAvatar');
        if (headerAvatar) {
            headerAvatar.innerHTML = `<img src="${freshPhotoUrl}" alt="Foto profil" class="header-user-avatar">`;
        }

        showToast(data.message || 'Foto profil berhasil diperbarui!');
    } catch (error) {
        showToast('Terjadi kesalahan saat mengunggah foto.', true);
    }
});

// =====================================
// INITIALIZATION (FLASH MESSAGE / MODAL)
// =====================================

document.addEventListener('DOMContentLoaded', () => {
    const app = $('.profile-app');
    if (!app) return;

    if (app.dataset.success) {
        showToast(app.dataset.success);
    } else if (app.dataset.error) {
        showToast(app.dataset.error, true);
    }

    if (app.dataset.openModal) {
        openModal(app.dataset.openModal);
    }
});
