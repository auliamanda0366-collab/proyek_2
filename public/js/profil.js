
// =====================================
// TAC FLORISTRY - PROFILE JAVASCRIPT
// =====================================

const $ = selector => document.querySelector(selector);
const $$ = selector => document.querySelectorAll(selector);

let toastTimer;


// =====================================
// TOAST NOTIFICATION
// =====================================

function showToast(message) {
    const toast = $('#profileToast');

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
// EDIT PROFIL
// =====================================

function showEditProfile() {
    $('#editName').value = $('#profileName').textContent;
    $('#editEmail').value = $('#profileEmail').textContent;
    $('#editPhone').value = $('#profilePhone').textContent;

    openModal('editProfileModal');
}

$('#editProfileButton').addEventListener('click', showEditProfile);

$('#personalInfoButton').addEventListener('click', showEditProfile);


// =====================================
// SIMPAN PROFIL
// =====================================

$('#profileForm').addEventListener('submit', event => {
    event.preventDefault();

    const name = $('#editName').value.trim();
    const email = $('#editEmail').value.trim();
    const phone = $('#editPhone').value.trim();

    if (!name || !email || !phone) {
        showToast('Lengkapi semua data profil.');
        return;
    }

    const profile = { name, email, phone };

    try {
        localStorage.setItem(
            'tac_profile',
            JSON.stringify(profile)
        );

        $('#profileName').textContent = name;
        $('#profileEmail').textContent = email;
        $('#profilePhone').textContent = phone;

        closeModal('editProfileModal');

        showToast('Profil berhasil diperbarui!');

    } catch (error) {
        showToast('Gagal menyimpan profil.');
    }
});


// =====================================
// LOAD DATA PROFIL
// =====================================

function loadProfile() {
    try {
        const saved = localStorage.getItem('tac_profile');

        if (!saved) return;

        const profile = JSON.parse(saved);

        if (profile.name) {
            $('#profileName').textContent = profile.name;
        }

        if (profile.email) {
            $('#profileEmail').textContent = profile.email;
        }

        if (profile.phone) {
            $('#profilePhone').textContent = profile.phone;
        }

    } catch (error) {
        console.error('Gagal memuat profil:', error);
    }
}


// =====================================
// UPLOAD FOTO PROFIL
// =====================================

$('#uploadPhoto').addEventListener('change', event => {
    const file = event.target.files[0];

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        showToast('File harus berupa gambar.');
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        showToast('Ukuran foto maksimal 2 MB.');
        return;
    }

    const reader = new FileReader();

    reader.onload = event => {
        const imageData = event.target.result;

        try {
            localStorage.setItem(
                'tac_profile_photo',
                imageData
            );

            $('#profileImage').src = imageData;

            showToast('Foto profil berhasil diperbarui!');

        } catch (error) {
            showToast('Foto gagal disimpan. Coba gambar lain.');
        }
    };

    reader.readAsDataURL(file);
});


// =====================================
// LOAD FOTO PROFIL
// =====================================

function loadProfilePhoto() {
    const savedPhoto = localStorage.getItem(
        'tac_profile_photo'
    );

    if (savedPhoto) {
        $('#profileImage').src = savedPhoto;
    }
}


// =====================================
// KEAMANAN AKUN
// =====================================

$('#securityButton').addEventListener('click', () => {
    openModal('securityModal');
});


// =====================================
// LOGOUT
// =====================================

$('#logoutButton').addEventListener('click', () => {
    openModal('logoutModal');
});

$('#confirmLogout').addEventListener('click', () => {
    closeModal('logoutModal');

    showToast(
        'Logout belum aktif. Hubungkan dengan autentikasi Laravel.'
    );
});


// =====================================
// BADGE KERANJANG
// =====================================

function updateCartCount() {
    try {
        const cart = JSON.parse(
            localStorage.getItem('tac_floristry_cart')
        ) || [];

        const count = cart.reduce((total, item) => {
            return total + Number(item.qty || 0);
        }, 0);

        const badge = $('#navCartCount');

        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';

    } catch (error) {
        $('#navCartCount').style.display = 'none';
    }
}


// =====================================
// INITIALIZATION
// =====================================

loadProfile();
loadProfilePhoto();
updateCartCount();
