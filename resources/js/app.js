import { initClock } from './modules/clock.js';
import { initDashboard } from './modules/dashboard.js';
import { initInacbg } from './modules/inacbg.js';

/** Format Rupiah — tersedia global untuk kebutuhan lain */
window.formatRupiah = function (angka) {
    if (!angka && angka !== 0) return '-';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(angka);
};

window.formatNumber = function (angka) {
    if (!angka && angka !== 0) return '-';
    return new Intl.NumberFormat('id-ID').format(angka);
};

// Inisialisasi komponen yang selalu aktif
initClock();

// Inisialisasi page-specific modules berdasarkan elemen penanda
if (document.getElementById('tbody-pasien')) {
    initDashboard();
}

if (document.getElementById('tabel-inacbg')) {
    const storeUrlMeta = document.querySelector('meta[name="inacbg-store-url"]');
    initInacbg({
        storeUrl: storeUrlMeta?.content || '/inacbg',
    });
}
