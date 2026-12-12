// =====================================
// DATA PRODUK
// =====================================

let selectedProduct = null;
let selectedSize = 'Small';
let modalQuantity = 1;
let toastTimer;


// =====================================
// FORMAT RUPIAH
// =====================================

function formatRupiah(number) {
    return 'Rp' + Number(number).toLocaleString('id-ID');
}


// =====================================
// CUSTOM TOAST NOTIFICATION
// =====================================

function showToast(message, title = 'Berhasil!') {
    const toast = document.getElementById('toastNotification');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');

    if (!toast || !toastTitle || !toastMessage) return;

    toastTitle.textContent = title;
    toastMessage.textContent = message;

    clearTimeout(toastTimer);

    toast.classList.remove('show');
    void toast.offsetWidth;
    toast.classList.add('show');

    toastTimer = setTimeout(hideToast, 3000);
}

function hideToast() {
    const toast = document.getElementById('toastNotification');

    if (toast) {
        toast.classList.remove('show');
    }

    clearTimeout(toastTimer);
}


// =====================================
// AMBIL DATA KERANJANG
// =====================================

function getCart() {
    try {
        return JSON.parse(
            localStorage.getItem('tac_floristry_cart')
        ) || [];
    } catch (error) {
        return [];
    }
}


// =====================================
// SIMPAN DATA KERANJANG
// =====================================

function saveCart(cart) {
    localStorage.setItem(
        'tac_floristry_cart',
        JSON.stringify(cart)
    );

    updateCartCount();
    window.dispatchEvent(new Event('cartUpdated'));
}


// =====================================
// UPDATE JUMLAH KERANJANG
// =====================================

function updateCartCount() {
    const cart = getCart();

    const total = cart.reduce(
        (sum, item) => sum + Number(item.qty),
        0
    );

    document.querySelectorAll('.cart-count').forEach(badge => {
        badge.textContent = total;
        badge.style.display = total > 0 ? 'inline-flex' : 'none';
    });
}


// =====================================
// DETAIL PRODUK
// =====================================

function showProductDetail(button) {
    const modal = document.getElementById('productModal');
    const fallbackPrice = Number(button.dataset.price || 0);
    const priceSmall = button.dataset.priceSmall !== undefined ? Number(button.dataset.priceSmall) : fallbackPrice;
    const priceMedium = button.dataset.priceMedium !== undefined ? Number(button.dataset.priceMedium) : fallbackPrice;
    const priceLarge = button.dataset.priceLarge !== undefined ? Number(button.dataset.priceLarge) : fallbackPrice;

    selectedProduct = {
        id: String(button.dataset.id),
        name: button.dataset.name,
        category: button.dataset.category,
        description: button.dataset.description,
        price: priceSmall,
        prices: {
            Small: priceSmall,
            Medium: priceMedium,
            Large: priceLarge
        },
        image: button.dataset.image
    };

    modalQuantity = 1;

    document.getElementById('modalImage').src =
        selectedProduct.image;

    document.getElementById('modalName').textContent =
        selectedProduct.name;

    document.getElementById('modalCategory').textContent =
        selectedProduct.category;

    document.getElementById('modalDescription').textContent =
        selectedProduct.description || 'Belum ada deskripsi produk.';

    const smallEl = document.getElementById('sizePriceSmall');
    const mediumEl = document.getElementById('sizePriceMedium');
    const largeEl = document.getElementById('sizePriceLarge');
    if (smallEl) smallEl.textContent = formatRupiah(priceSmall);
    if (mediumEl) mediumEl.textContent = formatRupiah(priceMedium);
    if (largeEl) largeEl.textContent = formatRupiah(priceLarge);

    selectModalSize('Small');

    document.getElementById('modalStatus').textContent =
        'Tersedia';

    document.getElementById('modalQty').textContent =
        modalQuantity;

    const addButton = document.getElementById('addCartButton');
    addButton.disabled = false;
    addButton.innerHTML = '<i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang';

    updateQuantityButtons();

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function selectModalSize(size) {
    if (!selectedProduct || !selectedProduct.prices) return;
    const validSize = Object.prototype.hasOwnProperty.call(selectedProduct.prices, size) ? size : 'Small';
    selectedSize = validSize;
    selectedProduct.price = Number(selectedProduct.prices[validSize] || 0);

    const priceEl = document.getElementById('modalPrice');
    if (priceEl) {
        priceEl.textContent = formatRupiah(selectedProduct.price);
    }

    const sizeLabelEl = document.getElementById('modalSelectedSizeLabel');
    if (sizeLabelEl) {
        sizeLabelEl.textContent = 'Ukuran ' + validSize;
    }

    document.querySelectorAll('.modal-size-btn').forEach(btn => {
        const isActive = btn.dataset.size === validSize;
        btn.classList.toggle('active', isActive);
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
}


// =====================================
// TUTUP DETAIL PRODUK
// =====================================

function closeProductDetail() {
    document.getElementById('productModal').classList.remove('show');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeProductDetail();
    }
});


// =====================================
// JUMLAH PRODUK
// =====================================

function changeModalQty(change) {
    if (!selectedProduct) return;

    const newQuantity = modalQuantity + change;

    if (newQuantity < 1) return;

    modalQuantity = newQuantity;

    document.getElementById('modalQty').textContent =
        modalQuantity;

    updateQuantityButtons();
}


// =====================================
// UPDATE TOMBOL JUMLAH
// =====================================

function updateQuantityButtons() {
    if (!selectedProduct) return;

    document.getElementById('minusButton').disabled =
        modalQuantity <= 1;

    document.getElementById('plusButton').disabled = false;
}


// =====================================
// TAMBAH KE KERANJANG
// =====================================

function addToCart() {
    if (!selectedProduct) return;

    let cart = getCart();
    const cartItemId = selectedProduct.id + '-' + selectedSize;
    const activePrice = selectedProduct.prices && selectedProduct.prices[selectedSize] !== undefined
        ? Number(selectedProduct.prices[selectedSize])
        : Number(selectedProduct.price);

    const existingProduct = cart.find(item =>
        String(item.id) === String(cartItemId)
    );

    if (existingProduct) {
        existingProduct.qty += modalQuantity;
        existingProduct.price = activePrice;
    } else {
        cart.push({
            id: cartItemId,
            productId: selectedProduct.id,
            name: selectedProduct.name + ' (' + selectedSize + ')',
            size: selectedSize,
            details: 'Ukuran: ' + selectedSize,
            price: activePrice,
            image: selectedProduct.image,
            qty: modalQuantity
        });
    }

    saveCart(cart);

    showToast(
        selectedProduct.name + ' (' + selectedSize + ') berhasil ditambahkan ke keranjang!',
        'Berhasil ditambahkan!'
    );

    closeProductDetail();
}


// =====================================
// SEARCH, FILTER, DAN SORT
// =====================================

const searchInput = document.getElementById('searchInput');
const categoryButtons = document.querySelectorAll('.filter-chip');
const sortProduct = document.getElementById('sortProduct');
const productGrid = document.querySelector('.product-grid');
const productCount = document.getElementById('productCount');
const noResult = document.getElementById('noResult');

let selectedCategory = 'all';


function filterProducts() {
    const keyword = searchInput.value.toLowerCase();

    const cards = Array.from(
        productGrid.querySelectorAll('.product-card')
    );

    let visibleCards = [];

    cards.forEach(card => {
        const matchSearch =
            card.dataset.name.includes(keyword) ||
            card.dataset.description.includes(keyword);

        const matchCategory =
            selectedCategory === 'all' ||
            card.dataset.category === selectedCategory;

        if (matchSearch && matchCategory) {
            visibleCards.push(card);
        }
    });

    // Pengurutan produk
    const sort = sortProduct.value;

    visibleCards.sort((a, b) => {
        if (sort === 'low') {
            return Number(a.dataset.price) -
                Number(b.dataset.price);
        }

        if (sort === 'high') {
            return Number(b.dataset.price) -
                Number(a.dataset.price);
        }

        if (sort === 'az') {
            return a.dataset.name.localeCompare(b.dataset.name);
        }

        return 0;
    });

    // Sembunyikan semua produk
    cards.forEach(card => {
        card.style.display = 'none';
    });

    // Tampilkan produk hasil filter
    visibleCards.forEach(card => {
        card.style.display = '';
        productGrid.appendChild(card);
    });

    productCount.textContent =
        `Menampilkan ${visibleCards.length} Produk`;

    noResult.style.display =
        visibleCards.length === 0 ? 'block' : 'none';
}


// =====================================
// FILTER KATEGORI
// =====================================

categoryButtons.forEach(button => {
    button.addEventListener('click', function() {
        categoryButtons.forEach(btn => {
            btn.classList.remove('active');
        });

        this.classList.add('active');

        selectedCategory = this.dataset.category;

        filterProducts();
    });
});


// =====================================
// EVENT SEARCH DAN SORT
// =====================================

searchInput.addEventListener('input', filterProducts);
sortProduct.addEventListener('change', filterProducts);


// =====================================
// SAAT HALAMAN DIBUKA
// =====================================

document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

updateCartCount();