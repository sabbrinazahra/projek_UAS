function confirmDelete(id) {
    if (confirm(t('confirm_delete'))) {
        window.location.href = 'hapus.php?id=' + id;
    }
}

function previewImage(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function formatRupiah(number) {
    return formatPrice(number, getCurrentLang());
}

function nl2br(text) {
    return String(text ?? '').replace(/\n/g, '<br>');
}

const KF_STORAGE_THEME = 'kf_theme';
const KF_STORAGE_LANG = 'kf_lang';

const KF_I18N = {
    id: {
        page_home_title: 'Katalog Fashion',
        nav_home: 'Home',
        nav_add: 'Tambah Produk',
        theme_light: 'Light',
        theme_dark: 'Dark',
        hero_eyebrow: 'Koleksi pilihan untuk gaya harianmu',
        hero_title: 'Katalog Fashion Terbaru',
        hero_desc: 'Jelajahi item terbaru, cek kategori dan harga, lalu lihat detail dalam satu klik.',
        hero_cta_catalog: 'Jelajahi Koleksi',
        hero_cta_add: 'Kelola Produk',
        meta_products: 'Produk',
        meta_mode: 'Koleksi',
        meta_mode_value: 'Musim Ini',
        section_title: 'Koleksi Terbaru',
        section_subtitle: 'Klik “Detail” untuk melihat kategori, harga, dan deskripsi tanpa pindah halaman.',
        filter_search_placeholder: 'Cari produk...',
        filter_search_aria: 'Cari produk',
        filter_category_all: 'Semua Kategori',
        sort_newest: 'Terbaru',
        sort_price_asc: 'Harga Termurah',
        sort_price_desc: 'Harga Termahal',
        sort_name_asc: 'Nama A–Z',
        btn_apply_filters: 'Terapkan',
        btn_reset_filters: 'Reset',
        results_prefix: 'Menampilkan',
        results_suffix: 'produk',
        no_results_title: 'Tidak ada hasil',
        no_results_text: 'Coba ubah kata kunci atau pilih kategori lain.',
        btn_add: 'Tambah Produk',
        empty_title: 'Belum ada produk',
        empty_text: 'Tambahkan produk pertama Anda agar katalog tampil di halaman ini.',
        btn_detail: 'Detail',
        btn_edit: 'Edit',
        btn_delete: 'Hapus',
        modal_open_page: 'Buka Halaman Detail',
        modal_close: 'Tutup',
        modal_loading: 'Memuat...',
        modal_error_title: 'Terjadi kesalahan',
        modal_error_desc: 'Tidak bisa memuat detail produk.',
        footer_text: '© 2024 Katalog Fashion',
        footer_simple: '© 2024 Katalog Fashion',
        detail_category: 'Kategori:',
        detail_description: 'Deskripsi:',
        detail_back: 'Kembali ke Katalog',
        admin_add_title: 'Tambah Produk - Admin',
        admin_edit_title: 'Edit Produk - Admin',
        admin_add_heading: 'Tambah Produk Baru',
        admin_edit_heading: 'Edit Produk',
        form_name: 'Nama Produk',
        form_price: 'Harga (Rp)',
        form_category: 'Kategori',
        form_description: 'Deskripsi',
        form_image: 'Gambar Produk',
        btn_save_product: 'Simpan Produk',
        btn_update_product: 'Update Produk',
        btn_cancel: 'Batal',
        category_men: 'Pria',
        category_women: 'Wanita',
        category_kids: 'Anak-anak',
        category_accessories: 'Aksesoris',
        confirm_delete: 'Apakah Anda yakin ingin menghapus produk ini?'
    },
    en: {
        page_home_title: 'Fashion Catalog',
        nav_home: 'Home',
        nav_add: 'Add Product',
        theme_light: 'Light',
        theme_dark: 'Dark',
        hero_eyebrow: 'Curated picks for your everyday style',
        hero_title: 'Latest Fashion Catalog',
        hero_desc: 'Browse new arrivals, check category and price, then open details in one click.',
        hero_cta_catalog: 'Browse Collection',
        hero_cta_add: 'Manage Products',
        meta_products: 'Products',
        meta_mode: 'Collection',
        meta_mode_value: 'This Season',
        section_title: 'New Arrivals',
        section_subtitle: 'Click “Detail” to view category, price, and description without leaving the page.',
        filter_search_placeholder: 'Search products...',
        filter_search_aria: 'Search products',
        filter_category_all: 'All Categories',
        sort_newest: 'Newest',
        sort_price_asc: 'Lowest Price',
        sort_price_desc: 'Highest Price',
        sort_name_asc: 'Name A–Z',
        btn_apply_filters: 'Apply',
        btn_reset_filters: 'Reset',
        results_prefix: 'Showing',
        results_suffix: 'items',
        no_results_title: 'No results',
        no_results_text: 'Try a different keyword or choose another category.',
        btn_add: 'Add Product',
        empty_title: 'No products yet',
        empty_text: 'Add your first product so it appears in this catalog.',
        btn_detail: 'Detail',
        btn_edit: 'Edit',
        btn_delete: 'Delete',
        modal_open_page: 'Open Detail Page',
        modal_close: 'Close',
        modal_loading: 'Loading...',
        modal_error_title: 'Something went wrong',
        modal_error_desc: 'Unable to load product details.',
        footer_text: '© 2024 Fashion Catalog',
        footer_simple: '© 2024 Fashion Catalog',
        detail_category: 'Category:',
        detail_description: 'Description:',
        detail_back: 'Back to Catalog',
        admin_add_title: 'Add Product - Admin',
        admin_edit_title: 'Edit Product - Admin',
        admin_add_heading: 'Add New Product',
        admin_edit_heading: 'Edit Product',
        form_name: 'Product Name',
        form_price: 'Price (IDR)',
        form_category: 'Category',
        form_description: 'Description',
        form_image: 'Product Image',
        btn_save_product: 'Save Product',
        btn_update_product: 'Update Product',
        btn_cancel: 'Cancel',
        category_men: 'Men',
        category_women: 'Women',
        category_kids: 'Kids',
        category_accessories: 'Accessories',
        confirm_delete: 'Are you sure you want to delete this product?'
    }
};

const KF_CATEGORY_MAP = {
    Pria: { id: 'Pria', en: 'Men' },
    Wanita: { id: 'Wanita', en: 'Women' },
    'Anak-anak': { id: 'Anak-anak', en: 'Kids' },
    Aksesoris: { id: 'Aksesoris', en: 'Accessories' }
};

function normalizeLang(value) {
    return value === 'en' ? 'en' : 'id';
}

function translateCategory(value, lang) {
    const v = String(value ?? '').trim();
    if (!v) return '';
    const map = KF_CATEGORY_MAP[v];
    if (!map) return v;
    return lang === 'en' ? map.en : map.id;
}

function getCurrentLang() {
    let stored = null;
    try {
        stored = localStorage.getItem(KF_STORAGE_LANG);
    } catch (e) {}
    return normalizeLang(document.documentElement.getAttribute('lang') || stored || 'id');
}

function t(key) {
    const lang = getCurrentLang();
    return (KF_I18N[lang] && KF_I18N[lang][key]) || (KF_I18N.id && KF_I18N.id[key]) || key;
}

function formatPrice(number, lang) {
    const n = Number(number) || 0;
    const locale = lang === 'en' ? 'en-US' : 'id-ID';
    try {
        return new Intl.NumberFormat(locale, { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n);
    } catch (e) {
        const formatted = n.toLocaleString(locale);
        return (lang === 'en' ? 'IDR ' : 'Rp ') + formatted;
    }
}

function applyTheme(theme) {
    const value = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', value);
    try {
        localStorage.setItem(KF_STORAGE_THEME, value);
    } catch (e) {}

    const btns = document.querySelectorAll('[data-theme-value]');
    btns.forEach(btn => {
        const isActive = btn.getAttribute('data-theme-value') === value;
        btn.classList.toggle('is-active', isActive);
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
}

function applyLang(lang) {
    const value = normalizeLang(lang);
    document.documentElement.setAttribute('lang', value);
    try {
        localStorage.setItem(KF_STORAGE_LANG, value);
    } catch (e) {}

    const select = document.getElementById('langSelect');
    if (select && select.value !== value) select.value = value;

    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (!key) return;
        el.textContent = t(key);
    });

    document.querySelectorAll('[data-i18n-aria]').forEach(el => {
        const key = el.getAttribute('data-i18n-aria');
        if (!key) return;
        el.setAttribute('aria-label', t(key));
    });

    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (!key) return;
        el.setAttribute('placeholder', t(key));
    });

    document.querySelectorAll('.badge').forEach(el => {
        const text = (el.textContent || '').trim();
        const translated = translateCategory(text, value);
        if (translated) el.textContent = translated;
    });

    const modalCategory = document.getElementById('modalCategory');
    if (modalCategory && modalCategory.style.display !== 'none') {
        const raw = modalCategory.getAttribute('data-raw-category') || modalCategory.textContent || '';
        const translated = translateCategory(raw, value);
        if (translated) modalCategory.textContent = translated;
    }

    const catValueEls = document.querySelectorAll('.js-category-value');
    catValueEls.forEach(el => {
        const raw = el.getAttribute('data-category') || el.textContent || '';
        const translated = translateCategory(raw, value);
        if (translated) el.textContent = translated;
    });

    const filterSelect = document.querySelector('.catalog-controls select[name="kategori"]');
    if (filterSelect) {
        Array.from(filterSelect.options).forEach(opt => {
            const raw = opt.getAttribute('data-raw-category') || opt.value || opt.textContent || '';
            if (!opt.getAttribute('data-raw-category')) opt.setAttribute('data-raw-category', raw);
            if (opt.value === '') return;
            const translated = translateCategory(raw, value);
            if (translated) opt.textContent = translated;
        });
    }

    const detailTitle = document.querySelector('.detail-info h2');
    if (detailTitle) {
        const name = (detailTitle.textContent || '').trim();
        if (name) {
            document.title = `${value === 'en' ? 'Product Detail' : 'Detail Produk'} - ${name}`;
        } else {
            document.title = value === 'en' ? 'Product Detail' : 'Detail Produk';
        }
    }
}

function initThemeControls() {
    const btns = document.querySelectorAll('[data-theme-value]');
    if (!btns.length) return;

    let initial = 'light';
    try {
        const saved = localStorage.getItem(KF_STORAGE_THEME);
        if (saved === 'dark' || saved === 'light') initial = saved;
        else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) initial = 'dark';
    } catch (e) {
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) initial = 'dark';
    }

    applyTheme(initial);

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            const value = btn.getAttribute('data-theme-value');
            applyTheme(value);
        });
    });
}

function initLangControls() {
    const select = document.getElementById('langSelect');
    if (!select) return;

    let initial = 'id';
    try {
        initial = normalizeLang(localStorage.getItem(KF_STORAGE_LANG) || select.value || 'id');
    } catch (e) {
        initial = normalizeLang(select.value || 'id');
    }

    applyLang(initial);

    select.addEventListener('change', () => {
        applyLang(select.value);
    });
}

function initHeroSlider() {
    const hero = document.getElementById('hero');
    if (!hero) return;

    hero.classList.add('is-ready');

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) return;

    const slides = ['hero--slide-1', 'hero--slide-2', 'hero--slide-3'];
    let i = 0;
    setInterval(() => {
        i = (i + 1) % slides.length;
        hero.classList.remove(...slides);
        hero.classList.add(slides[i]);
    }, 6500);
}

function initRevealOnScroll() {
    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) {
        els.forEach(el => el.classList.add('is-visible'));
        return;
    }

    const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    els.forEach(el => io.observe(el));
}

function initModalDetail() {
    const modal = document.getElementById('productModal');
    if (!modal) return;

    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalPrice = document.getElementById('modalPrice');
    const modalDesc = document.getElementById('modalDesc');
    const modalCategory = document.getElementById('modalCategory');
    const modalOpenPage = document.getElementById('modalOpenPage');

    let lastFocus = null;

    function setLoading() {
        modalTitle.textContent = t('modal_loading');
        modalPrice.textContent = '';
        modalDesc.innerHTML = '';
        modalCategory.style.display = 'none';
        modalImage.alt = '';
        modalImage.src = '';
        modalOpenPage.href = '#';
    }

    function openModal() {
        lastFocus = document.activeElement;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        const closeBtn = modal.querySelector('[data-close-modal]');
        if (closeBtn) closeBtn.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    }

    async function loadProduct(id) {
        setLoading();
        openModal();

        const url = `detail.php?id=${encodeURIComponent(id)}&ajax=1`;
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('Gagal memuat data');
            const data = await res.json();

            modalTitle.textContent = data.nama_produk || '';
            modalPrice.textContent = formatPrice(data.harga, getCurrentLang());
            modalDesc.innerHTML = nl2br(data.deskripsi || '');
            modalImage.src = data.gambar_src || '';
            modalImage.alt = data.nama_produk || '';

            const kategori = (data.kategori || '').trim();
            if (kategori) {
                modalCategory.setAttribute('data-raw-category', kategori);
                modalCategory.textContent = translateCategory(kategori, getCurrentLang());
                modalCategory.style.display = 'inline-flex';
            } else {
                modalCategory.style.display = 'none';
            }

            modalOpenPage.href = `detail.php?id=${encodeURIComponent(id)}`;
        } catch (err) {
            modalTitle.textContent = t('modal_error_title');
            modalDesc.textContent = t('modal_error_desc');
        }
    }

    document.addEventListener('click', (e) => {
        const target = e.target;
        if (!(target instanceof Element)) return;

        const closeTrigger = target.closest('[data-close-modal]');
        if (closeTrigger) {
            e.preventDefault();
            closeModal();
            return;
        }

        const detailLink = target.closest('.js-detail');
        if (detailLink) {
            e.preventDefault();
            const id = detailLink.getAttribute('data-product-id');
            if (id) loadProduct(id);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            e.preventDefault();
            closeModal();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeControls();
    initLangControls();
    initHeroSlider();
    initRevealOnScroll();
    initModalDetail();
});
