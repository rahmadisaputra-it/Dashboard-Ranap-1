window.formatRupiah = function(angka) {
    if (!angka && angka !== 0) return '-';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(angka);
};

window.formatNumber = function(angka) {
    if (!angka && angka !== 0) return '-';
    return new Intl.NumberFormat('id-ID').format(angka);
};
