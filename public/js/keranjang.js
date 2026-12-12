
const CART_KEY = 'tac_floristry_cart';

function getCart() {
    return JSON.parse(localStorage.getItem(CART_KEY)) || [];
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateCartBadge();
    window.dispatchEvent(new Event('cartUpdated'));
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function formatRupiah(number) {
    return 'Rp' + Number(number).toLocaleString('id-ID');
}

function updateCartBadge() {
    const cart = getCart();
    const total = cart.reduce((sum, item) => sum + item.qty, 0);

    document.querySelectorAll('.cart-count').forEach(badge => {
        badge.textContent = total;
        badge.style.display = total > 0 ? 'inline-flex' : 'none';
    });
}

// Tambah produk dari katalog
function addToCart(button) {
    const id = String(button.dataset.id);
    const name = button.dataset.name;
    const price = Number(button.dataset.price);
    const image = button.dataset.image;
    const stock = Number(button.dataset.stock);

    let cart = getCart();
    const existing = cart.find(item => item.id === id);

    if (stock <= 0) {
        alert('Maaf, produk sedang habis.');
        return;
    }

    if (existing) {
        if (existing.qty >= stock) {
            alert('Jumlah sudah mencapai batas stok.');
            return;
        }
        existing.qty += 1;
    } else {
        cart.push({
            id,
            name,
            price,
            image,
            stock,
            qty: 1
        });
    }

    saveCart(cart);
    alert(name + ' berhasil ditambahkan ke keranjang!');
}

// Ubah jumlah produk di keranjang
function changeQty(id, change) {
    let cart = getCart();
    const item = cart.find(product => product.id === String(id));

    if (!item) return;

    const newQty = item.qty + change;

    if (newQty < 1) return;

    item.qty = newQty;
    saveCart(cart);
    renderCart();
}

// Hapus produk
function removeFromCart(id) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== String(id));

    saveCart(cart);
    renderCart();
}

// Tampilkan isi keranjang
function renderCart() {
    const container = document.getElementById('cartItems');
    if (!container) return;

    const cart = getCart();

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-cart">
                <i class="fa-solid fa-basket-shopping"></i>
                <h3>Keranjangmu masih kosong</h3>
                <p>Yuk, pilih bouquet favoritmu!</p>
                <a href="/produk">Lihat Katalog</a>
            </div>
        `;

        document.getElementById('cartTotal').textContent = formatRupiah(0);
        document.getElementById('checkoutButton').style.display = 'none';
        return;
    }

    let total = 0;

    container.innerHTML = cart.map(item => {
        const subtotal = item.price * item.qty;
        total += subtotal;

        return `
            <div class="cart-item">
                <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">

                <div class="cart-detail">
                    <h3>${escapeHtml(item.name)}</h3>
                    ${item.details ? `<p class="cart-custom-details" style="font-size:12px;color:#78676d;margin:4px 0 8px;line-height:1.4;">${escapeHtml(item.details)}</p>` : ''}
                    <p class="cart-price">${formatRupiah(item.price)}</p>

                    <div class="quantity-control">
                        <button onclick="changeQty('${escapeHtml(item.id)}', -1)">−</button>
                        <span>${item.qty}</span>
                        <button onclick="changeQty('${escapeHtml(item.id)}', 1)">+</button>
                    </div>

                    <strong>Subtotal: ${formatRupiah(subtotal)}</strong>
                    <button class="remove-btn"
                        onclick="removeFromCart('${escapeHtml(item.id)}')">
                        Hapus
                    </button>
                </div>
            </div>
        `;
    }).join('');

    document.getElementById('cartTotal').textContent = formatRupiah(total);
    document.getElementById('checkoutButton').style.display = 'block';
}

// Tampilkan ringkasan checkout
function renderCheckout() {
    const container = document.getElementById('checkoutItems');
    if (!container) return;

    const cart = getCart();

    if (cart.length === 0) {
        window.location.href = '/keranjang';
        return;
    }

    let total = 0;

    container.innerHTML = cart.map(item => {
        const subtotal = item.price * item.qty;
        total += subtotal;

        return `
            <div class="checkout-product">
                <div>
                    <span>${escapeHtml(item.name)} × ${item.qty}</span>
                    ${item.details ? `<small style="display:block;color:#78676d;font-size:11px;margin-top:2px;">${escapeHtml(item.details)}</small>` : ''}
                </div>
                <strong>${formatRupiah(subtotal)}</strong>
            </div>
        `;
    }).join('');

    document.getElementById('checkoutTotal').textContent = formatRupiah(total);
}

// Simulasi checkout frontend
function submitCheckout(event) {
    event.preventDefault();

    const cart = getCart();

    if (cart.length === 0) {
        alert('Keranjang masih kosong.');
        return;
    }

    alert('Tampilan checkout berhasil dicoba! Transaksi belum disimpan ke database.');

    // Tidak menghapus keranjang karena belum ada proses transaksi backend.
}

document.addEventListener('DOMContentLoaded', () => {
    updateCartBadge();
    renderCart();
    renderCheckout();
});
