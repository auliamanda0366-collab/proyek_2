document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // DATA CUSTOM BUKET (DARI OPSI TERPILIH DI DOM)
    // =====================================

    const initCategoryEl = document.querySelector('.category-option.selected') || document.querySelector('.category-option');
    const initSizeEl = document.querySelector('input[name="size"]:checked') || document.querySelector('input[name="size"]');
    const initColorEl = document.querySelector('.color-option.selected') || document.querySelector('.color-option');
    const initWrappingEl = document.querySelector('.wrapping-option.selected') || document.querySelector('.wrapping-option');
    const initRibbonEl = document.querySelector('.ribbon-option.selected') || document.querySelector('.ribbon-option');
    const initBudgetEl = document.querySelector('.budget-option.selected') || document.querySelector('.budget-option');
    const initThemeEl = document.querySelector('.theme-option.selected') || document.querySelector('.theme-option');

    const customData = {
        category: initCategoryEl?.dataset.category || 'Bunga Segar',
        customCategory: '',
        categoryDescription: initCategoryEl?.dataset.description || '',
        categoryPrice: Number(initCategoryEl?.dataset.price || 0),

        size: initSizeEl?.value || 'Medium',
        isCustomSize: initSizeEl?.dataset.isCustom === '1',
        customSize: '',

        color: initColorEl?.dataset.color || 'Dusty Rose',
        customColor: '',
        customColorHex: '#d4778a',

        wrapping: initWrappingEl?.dataset.wrapping || 'Korean Matte Cellophane',
        customWrapping: '',
        wrappingPrice: Number(initWrappingEl?.dataset.price || 0),

        ribbon: initRibbonEl?.dataset.ribbon || 'Matching Tone',
        customRibbon: '',
        ribbonPrice: Number(initRibbonEl?.dataset.price || 0),

        budget: initBudgetEl?.dataset.budget || '150000-250000',
        customBudget: 0,

        theme: initThemeEl?.dataset.theme || 'Wisuda / Graduation',
        customTheme: '',
        greeting: '',
        note: ''
    };

    // =====================================
    // HELPER RESOLVE NILAI CUSTOM
    // =====================================

    function resolveField(value, customValue, fallbackLabel) {
        if (value !== 'custom') {
            return value;
        }

        const trimmed = (customValue || '').trim();
        return trimmed !== '' ? trimmed : fallbackLabel;
    }

    function getResolvedValues() {
        return {
            category: resolveField(customData.category, customData.customCategory, 'Custom Kreasi'),
            size: customData.isCustomSize
                ? ((customData.customSize || '').trim() || customData.size || 'Custom Ukuran')
                : customData.size,
            color: customData.color === 'custom'
                ? ((customData.customColor || '').trim() || `Custom (${customData.customColorHex})`)
                : customData.color,
            wrapping: resolveField(customData.wrapping, customData.customWrapping, 'Custom Wrapping'),
            ribbon: resolveField(customData.ribbon, customData.customRibbon, 'Custom Pita'),
            theme: resolveField(customData.theme, customData.customTheme, 'Custom Tema'),
        };
    }

    // =====================================
    // FORMAT RUPIAH
    // =====================================

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    }

    // =====================================
    // HITUNG TOTAL HARGA (MENGIKUTI TARGET BUDGET)
    // =====================================

    function calculateTotal() {
        if (customData.budget === 'custom') {
            return Math.max(0, Number(customData.customBudget) || 0);
        }

        const parts = String(customData.budget).split('-');
        return Number(parts[1] || parts[0]) || 0;
    }

    // =====================================
    // UPDATE PREVIEW
    // =====================================

    function updatePreview() {
        const total = calculateTotal();
        const resolved = getResolvedValues();

        document.getElementById('previewPrice').textContent = formatRupiah(total);
        document.getElementById('checkoutPrice').textContent = formatRupiah(total);

        document.getElementById('previewFlowerName').textContent =
            resolved.wrapping === 'Korean Matte Cellophane'
                ? 'Korean Matte Cell'
                : resolved.wrapping;

        const previewDesc = document.getElementById('previewDescription');
        previewDesc.innerHTML = '<i class="fa-solid fa-sparkles"></i> ';
        previewDesc.appendChild(document.createTextNode(
            `${resolved.category} • ${resolved.size} • ${resolved.color} • ${resolved.wrapping} • ${resolved.ribbon}`
        ));

        document.getElementById('selectedColorName').textContent = resolved.color;

        const sizeLabel = document.getElementById('selectedSizeName');
        if (sizeLabel) {
            sizeLabel.textContent = resolved.size;
        }

        updateBudgetDisplay();
    }

    // =====================================
    // UPDATE BUDGET
    // =====================================

    function updateBudgetDisplay() {
        const budgetLimit = document.getElementById('budgetLimit');

        if (customData.budget === 'custom') {
            budgetLimit.textContent = customData.customBudget > 0
                ? formatRupiah(customData.customBudget)
                : 'Belum ditentukan';
        } else {
            const maximum = Number(customData.budget.split('-')[1]);
            budgetLimit.textContent = formatRupiah(maximum);
        }
    }

    // =====================================
    // PILIH KATEGORI
    // =====================================

    document.querySelectorAll('.category-option').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.category-option')
                .forEach(item => item.classList.remove('selected'));

            this.classList.add('selected');

            customData.category = this.dataset.category;
            customData.categoryDescription = this.dataset.description;
            customData.categoryPrice = Number(this.dataset.price);

            const box = document.getElementById('customCategoryInput');
            if (customData.category === 'custom') {
                box.classList.add('show');
                document.getElementById('customCategoryValue').focus();
            } else {
                box.classList.remove('show');
            }

            updatePreview();
            updateProgress();
        });
    });

    document.getElementById('customCategoryValue')
        .addEventListener('input', function () {
            customData.customCategory = this.value;
            updatePreview();
        });

    // =====================================
    // PILIH UKURAN
    // =====================================

    document.querySelectorAll('input[name="size"]').forEach(input => {
        input.addEventListener('change', function () {
            document.querySelectorAll('.size-option')
                .forEach(item => item.classList.remove('selected'));

            this.closest('.size-option').classList.add('selected');

            customData.size = this.value;
            customData.isCustomSize = this.dataset.isCustom === '1';

            const box = document.getElementById('customSizeInput');
            if (box) {
                if (customData.isCustomSize) {
                    box.classList.add('show');
                    document.getElementById('customSizeValue')?.focus();
                } else {
                    box.classList.remove('show');
                }
            }

            updatePreview();
            updateProgress();
        });
    });

    const customSizeValueInput = document.getElementById('customSizeValue');
    if (customSizeValueInput) {
        customSizeValueInput.addEventListener('input', function () {
            customData.customSize = this.value;
            updatePreview();
        });
    }

    // =====================================
    // PILIH WARNA
    // =====================================

    document.querySelectorAll('.color-option').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.color-option')
                .forEach(item => item.classList.remove('selected'));

            this.classList.add('selected');
            customData.color = this.dataset.color;

            document.querySelectorAll('.color-circle i')
                .forEach(icon => icon.remove());

            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-check';
            this.querySelector('.color-circle').appendChild(icon);

            const box = document.getElementById('customColorInput');
            if (customData.color === 'custom') {
                box.classList.add('show');
                document.getElementById('customColorValue').focus();
            } else {
                box.classList.remove('show');
            }

            updatePreview();
            updateProgress();
        });
    });

    document.getElementById('customColorPicker')
        .addEventListener('input', function () {
            customData.customColorHex = this.value;
            const textInput = document.getElementById('customColorValue');
            if (!textInput.value.trim()) {
                customData.customColor = this.value;
                textInput.value = this.value;
            }
            updatePreview();
        });

    document.getElementById('customColorValue')
        .addEventListener('input', function () {
            customData.customColor = this.value;
            updatePreview();
        });

    // =====================================
    // PILIH WRAPPING
    // =====================================

    document.querySelectorAll('.wrapping-option').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.wrapping-option')
                .forEach(item => item.classList.remove('selected'));

            this.classList.add('selected');

            customData.wrapping = this.dataset.wrapping;
            customData.wrappingPrice = Number(this.dataset.price);

            const box = document.getElementById('customWrappingInput');
            if (customData.wrapping === 'custom') {
                box.classList.add('show');
                document.getElementById('customWrappingValue').focus();
            } else {
                box.classList.remove('show');
            }

            updatePreview();
            updateProgress();
        });
    });

    document.getElementById('customWrappingValue')
        .addEventListener('input', function () {
            customData.customWrapping = this.value;
            updatePreview();
        });

    // =====================================
    // PILIH PITA
    // =====================================

    document.querySelectorAll('.ribbon-option').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.ribbon-option')
                .forEach(item => item.classList.remove('selected'));

            this.classList.add('selected');

            customData.ribbon = this.dataset.ribbon;
            customData.ribbonPrice = Number(this.dataset.price);

            const box = document.getElementById('customRibbonInput');
            if (customData.ribbon === 'custom') {
                box.classList.add('show');
                document.getElementById('customRibbonValue').focus();
            } else {
                box.classList.remove('show');
            }

            updatePreview();
            updateProgress();
        });
    });

    document.getElementById('customRibbonValue')
        .addEventListener('input', function () {
            customData.customRibbon = this.value;
            updatePreview();
        });

    // =====================================
    // PILIH BUDGET
    // =====================================

    document.querySelectorAll('.budget-option').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.budget-option')
                .forEach(item => item.classList.remove('selected'));

            this.classList.add('selected');
            customData.budget = this.dataset.budget;

            const inputContainer = document.getElementById('customBudgetInput');

            if (customData.budget === 'custom') {
                inputContainer.classList.add('show');
                document.getElementById('budgetValue').focus();
            } else {
                inputContainer.classList.remove('show');
                customData.customBudget = 0;
            }

            updatePreview();
            updateProgress();
        });
    });

    document.getElementById('budgetValue')
        .addEventListener('input', function () {
            customData.customBudget = Math.max(0, Number(this.value));
            updatePreview();
        });

    // =====================================
    // PILIH TEMA KARTU
    // =====================================

    document.querySelectorAll('.theme-option').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.theme-option')
                .forEach(item => item.classList.remove('selected'));

            this.classList.add('selected');
            customData.theme = this.dataset.theme;

            const box = document.getElementById('customThemeInput');
            if (customData.theme === 'custom') {
                box.classList.add('show');
                document.getElementById('customThemeValue').focus();
            } else {
                box.classList.remove('show');
            }

            updateProgress();
        });
    });

    document.getElementById('customThemeValue')
        .addEventListener('input', function () {
            customData.customTheme = this.value;
        });

    // =====================================
    // PESAN KARTU UCAPAN
    // =====================================

    document.getElementById('greetingMessage')
        .addEventListener('input', function () {
            customData.greeting = this.value;
            document.getElementById('messageCount').textContent = this.value.length;
            updateProgress();
        });

    // =====================================
    // CATATAN KHUSUS
    // =====================================

    document.getElementById('specialNote')
        .addEventListener('input', function () {
            customData.note = this.value;
            updateProgress();
        });

    // =====================================
    // PROGRESS PEMILIHAN
    // =====================================

    function updateProgress() {
        let completed = 2;

        if (customData.category) completed++;
        if (customData.size) completed++;
        if (customData.color) completed++;
        if (customData.wrapping) completed++;
        if (customData.ribbon) completed++;
        if (customData.budget) completed++;
        if (customData.theme) completed++;

        const percentage = Math.min(100, (completed / 9) * 100);

        document.getElementById('progressBar').style.width = percentage + '%';
        document.getElementById('stepCounter').textContent =
            'Langkah ' + Math.min(completed, 7) + ' / 7';
    }

    // =====================================
    // TOAST
    // =====================================

    let toastTimer;

    function showToast(message) {
        const toast = document.getElementById('customToast');
        document.getElementById('customToastMessage').textContent = message;

        clearTimeout(toastTimer);
        toast.classList.add('show');

        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // =====================================
    // VALIDASI INPUT CUSTOM
    // =====================================

    function validateCustomInputs() {
        const checks = [
            {
                active: customData.category === 'custom',
                value: customData.customCategory,
                inputId: 'customCategoryValue',
                message: 'Tuliskan kategori / isi buket custom terlebih dahulu.',
            },
            {
                active: customData.isCustomSize,
                value: customData.customSize,
                inputId: 'customSizeValue',
                message: 'Tuliskan ukuran buket custom terlebih dahulu.',
            },
            {
                active: customData.color === 'custom',
                value: customData.customColor,
                inputId: 'customColorValue',
                message: 'Pilih atau tuliskan warna custom terlebih dahulu.',
            },
            {
                active: customData.wrapping === 'custom',
                value: customData.customWrapping,
                inputId: 'customWrappingValue',
                message: 'Tuliskan jenis wrapping custom terlebih dahulu.',
            },
            {
                active: customData.ribbon === 'custom',
                value: customData.customRibbon,
                inputId: 'customRibbonValue',
                message: 'Tuliskan model pita custom terlebih dahulu.',
            },
            {
                active: customData.theme === 'custom',
                value: customData.customTheme,
                inputId: 'customThemeValue',
                message: 'Tuliskan tema kartu ucapan custom terlebih dahulu.',
            },
        ];

        for (const check of checks) {
            if (check.active && (!check.value || check.value.trim() === '')) {
                showToast(check.message);
                const el = document.getElementById(check.inputId);
                el?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el?.focus();
                return false;
            }
        }

        return true;
    }

    // =====================================
    // PESAN CUSTOM -> MASUK KERANJANG
    // =====================================

    const CART_KEY = 'tac_floristry_cart';

    function getCategoryImage(category) {
        const app = document.querySelector('.custom-app');
        const base = app?.dataset.imageBase || '/images';

        if (category === 'Buket Uang') {
            return `${base}/bunga-2.jpg`;
        }
        if (category === 'Buket Snack') {
            return `${base}/bunga-3.jpg`;
        }
        return `${base}/bunga-1.jpg`;
    }

    function buildCustomDetails(resolved, data) {
        const parts = [
            `Ukuran: ${resolved.size}`,
            `Warna: ${resolved.color}`,
            `Wrapping: ${resolved.wrapping}`,
            `Pita: ${resolved.ribbon}`,
            `Kartu: ${resolved.theme}`,
        ];

        if (data.greeting && data.greeting.trim() !== '') {
            parts.push(`Ucapan: "${data.greeting.trim()}"`);
        }

        if (data.note && data.note.trim() !== '') {
            parts.push(`Catatan: ${data.note.trim()}`);
        }

        return parts.join(' • ');
    }

    document.getElementById('orderCustomButton')
        .addEventListener('click', function () {
            if (!validateCustomInputs()) {
                return;
            }

            const total = calculateTotal();

            if (total <= 0) {
                showToast('Masukkan target budget terlebih dahulu.');
                document.getElementById('budgetValue')?.focus();
                return;
            }

            const resolved = getResolvedValues();

            const orderData = {
                ...customData,
                resolved,
                totalPrice: total,
                createdAt: new Date().toISOString()
            };

            const cartItem = {
                id: 'custom-' + Date.now(),
                name: `Custom Buket (${resolved.category})`,
                price: total,
                image: getCategoryImage(customData.category),
                stock: 99,
                qty: 1,
                isCustom: true,
                details: buildCustomDetails(resolved, orderData),
                customData: orderData
            };

            try {
                const existingCart = JSON.parse(
                    localStorage.getItem(CART_KEY)
                ) || [];

                existingCart.push(cartItem);
                localStorage.setItem(CART_KEY, JSON.stringify(existingCart));
                localStorage.setItem('tac_floristry_custom', JSON.stringify(orderData));

                window.dispatchEvent(new Event('cartUpdated'));
                showToast('Custom buket berhasil masuk ke keranjang!');

                const cartUrl = document.querySelector('.custom-app')?.dataset.cartUrl;
                if (cartUrl) {
                    setTimeout(() => {
                        window.location.href = cartUrl;
                    }, 700);
                }
            } catch (error) {
                showToast('Gagal menambahkan custom buket ke keranjang.');
            }
        });

    // =====================================
    // INITIALIZATION
    // =====================================

    updatePreview();
    updateProgress();

});
