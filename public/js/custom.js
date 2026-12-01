
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // DATA CUSTOM BUKET
    // =====================================

    const customData = {
        category: 'Bunga Segar',
        categoryDescription: 'Harum & alami',
        categoryPrice: 0,

        size: 'Medium',
        sizePrice: 175000,

        color: 'Dusty Rose',

        wrapping: 'Korean Matte Cellophane',
        wrappingPrice: 0,

        ribbon: 'Matching Tone',
        ribbonPrice: 0,

        budget: '150000-250000',
        customBudget: 0,

        theme: 'Wisuda / Graduation',
        greeting: '',
        note: ''
    };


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
    // HITUNG TOTAL HARGA
    // =====================================

    function calculateTotal() {
        return (
            customData.sizePrice +
            customData.categoryPrice +
            customData.wrappingPrice +
            customData.ribbonPrice
        );
    }


    // =====================================
    // UPDATE PREVIEW
    // =====================================

    function updatePreview() {

        const total = calculateTotal();

        document.getElementById('previewPrice').textContent =
            formatRupiah(total);

        document.getElementById('checkoutPrice').textContent =
            formatRupiah(total);

        document.getElementById('previewFlowerName').textContent =
            customData.wrapping === 'Korean Matte Cellophane'
                ? 'Korean Matte Cell'
                : 'Kraft Vintage Paper';

        document.getElementById('previewDescription').innerHTML = `
            <i class="fa-solid fa-sparkles"></i>
            ${customData.category} • ${customData.size}
            • ${customData.color} • ${customData.wrapping}
        `;

        document.getElementById('selectedColorName').textContent =
            customData.color;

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

            const maximum = Number(
                customData.budget.split('-')[1]
            );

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

            updatePreview();
            updateProgress();
        });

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
            customData.sizePrice = Number(this.dataset.price);

            updatePreview();
            updateProgress();
        });

    });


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

            updatePreview();
            updateProgress();
        });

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

            updatePreview();
            updateProgress();
        });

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

            updatePreview();
            updateProgress();
        });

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

            const inputContainer =
                document.getElementById('customBudgetInput');

            if (customData.budget === 'custom') {

                inputContainer.classList.add('show');

            } else {

                inputContainer.classList.remove('show');
                customData.customBudget = 0;
            }

            updateBudgetDisplay();
            updateProgress();
        });

    });


    // INPUT CUSTOM BUDGET
    document.getElementById('budgetValue')
        .addEventListener('input', function () {

            customData.customBudget = Math.max(
                0,
                Number(this.value)
            );

            updateBudgetDisplay();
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

            updateProgress();
        });

    });


    // =====================================
    // PESAN KARTU UCAPAN
    // =====================================

    document.getElementById('greetingMessage')
        .addEventListener('input', function () {

            customData.greeting = this.value;

            document.getElementById('messageCount').textContent =
                this.value.length;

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

        const percentage = Math.min(
            100,
            (completed / 9) * 100
        );

        document.getElementById('progressBar').style.width =
            percentage + '%';

        document.getElementById('stepCounter').textContent =
            'Langkah ' + Math.min(completed, 7) + ' / 7';
    }


    // =====================================
    // TOAST
    // =====================================

    let toastTimer;

    function showToast(message) {

        const toast = document.getElementById('customToast');

        document.getElementById('customToastMessage')
            .textContent = message;

        clearTimeout(toastTimer);

        toast.classList.add('show');

        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }


    // =====================================
    // PESAN CUSTOM
    // =====================================

    document.getElementById('orderCustomButton')
        .addEventListener('click', function () {

            const total = calculateTotal();

            if (
                customData.budget === 'custom' &&
                customData.customBudget <= 0
            ) {
                showToast('Masukkan batas budget terlebih dahulu.');
                document.getElementById('budgetValue').focus();
                return;
            }

            const maximumBudget = customData.budget === 'custom'
                ? customData.customBudget
                : Number(customData.budget.split('-')[1]);

            if (total > maximumBudget) {
                showToast('Estimasi harga melebihi batas budget kamu.');
                return;
            }

            const orderData = {
                ...customData,
                totalPrice: total,
                createdAt: new Date().toISOString()
            };

            try {

                localStorage.setItem(
                    'tac_floristry_custom',
                    JSON.stringify(orderData)
                );

                showToast('Rancangan buket berhasil disimpan!');

            } catch (error) {

                showToast('Gagal menyimpan rancangan buket.');

            }

        });


    // =====================================
    // INITIALIZATION
    // =====================================

    updatePreview();
    updateProgress();

});
