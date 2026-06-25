let storeUrl = '';

function showError(msg) {
    const el = document.getElementById('modal-error');
    if (!el) return;
    el.textContent  = msg;
    el.style.display = 'block';
}

function hideError() {
    const el = document.getElementById('modal-error');
    if (!el) return;
    el.style.display = 'none';
    el.textContent   = '';
}

function openModal() {
    const titleEl      = document.getElementById('modal-title');
    const kdInput      = document.getElementById('input-kd-penyakit');
    const biayaInput   = document.getElementById('input-biaya');
    const methodInput  = document.getElementById('modal-method');
    const actionInput  = document.getElementById('modal-action-url');
    const overlay      = document.getElementById('modal-overlay');

    titleEl.textContent      = 'Tambah Tarif INA-CBG';
    kdInput.value            = '';
    kdInput.disabled         = false;
    biayaInput.value         = '';
    methodInput.value        = 'POST';
    actionInput.value        = storeUrl;

    hideError();
    overlay.classList.add('open');
    setTimeout(() => kdInput.focus(), 200);
}

/** Buka modal edit tarif yang sudah ada */
function openEditModal(kd, nm, biaya) {
    const titleEl     = document.getElementById('modal-title');
    const kdInput     = document.getElementById('input-kd-penyakit');
    const biayaInput  = document.getElementById('input-biaya');
    const methodInput = document.getElementById('modal-method');
    const actionInput = document.getElementById('modal-action-url');
    const overlay     = document.getElementById('modal-overlay');

    titleEl.textContent  = `Edit Tarif — ${kd}`;
    kdInput.value        = kd;
    kdInput.disabled     = true;
    biayaInput.value     = biaya;
    methodInput.value    = 'PUT';
    actionInput.value    = `/inacbg/${encodeURIComponent(kd)}`;

    hideError();
    overlay.classList.add('open');
    setTimeout(() => biayaInput.focus(), 200);
}

function closeModal() {
    const overlay = document.getElementById('modal-overlay');
    const kdInput = document.getElementById('input-kd-penyakit');

    overlay.classList.remove('open');
    if (kdInput) kdInput.disabled = false;
}

function closeOnOverlay(e) {
    const overlay = document.getElementById('modal-overlay');
    if (e.target === overlay) closeModal();
}

function submitForm(e) {
    e.preventDefault();
    hideError();

    const kdInput    = document.getElementById('input-kd-penyakit');
    const biayaInput = document.getElementById('input-biaya');
    const actionInput = document.getElementById('modal-action-url');
    const methodInput = document.getElementById('modal-method');
    const btnSimpan  = document.getElementById('btn-simpan');

    const kd     = kdInput.value.trim().toUpperCase();
    const biaya  = parseFloat(biayaInput.value);
    const url    = actionInput.value;
    const method = methodInput.value;

    if (!kd)                        return showError('Kode INA-CBG wajib diisi.');
    if (isNaN(biaya) || biaya < 0)  return showError('Tarif harus berupa angka positif.');

    btnSimpan.disabled = true;
    btnSimpan.innerHTML = `
        <svg class="spin" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 4 23 10 17 10"/>
            <polyline points="1 20 1 14 7 14"/>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
        </svg>
        Menyimpan...
    `;

    const body = new FormData();
    body.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    if (method === 'PUT') body.append('_method', 'PUT');
    body.append('kd_penyakit', kd);
    body.append('biaya', biaya);

    fetch(url, { method: 'POST', body })
        .then(async r => {
            const json = await r.json().catch(() => null);

            if (r.ok && json?.success) {
                const biayaCell = document.getElementById('biaya-' + kd);
                if (biayaCell) {
                    biayaCell.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(json.biaya);
                    const row = document.getElementById('row-' + kd);
                    if (row) {
                        row.classList.add('bg-green-50');
                        setTimeout(() => row.classList.remove('bg-green-50'), 1200);
                    }
                } else {
                    window.location.href = storeUrl.replace('/inacbg', '/inacbg') + '?success=1';
                    return;
                }
                closeModal();
            } else if (r.status === 422 && json?.errors) {
                const msgs = Object.values(json.errors).flat().join(' ');
                showError(msgs);
            } else if (r.redirected) {
                window.location.href = r.url;
            } else {
                showError('Terjadi kesalahan. Silakan coba lagi.');
            }
        })
        .catch(() => showError('Koneksi gagal. Silakan coba lagi.'))
        .finally(() => {
            btnSimpan.disabled = false;
            btnSimpan.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Simpan
            `;
        });
}

function hapusItem(kd) {
    if (!confirm(`Hapus tarif INA-CBG "${kd}"?\n\nTindakan ini tidak dapat dibatalkan.`)) return;

    const row = document.getElementById('row-' + kd);

    fetch(`/inacbg/${encodeURIComponent(kd)}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            _token:  document.querySelector('meta[name="csrf-token"]').content,
            _method: 'DELETE',
        }),
    })
        .then(r => r.json())
        .then(json => {
            if (json.success && row) {
                row.style.opacity   = '0';
                row.style.transform = 'translateX(20px)';
                row.style.transition = 'all 0.3s ease';
                setTimeout(() => row.remove(), 300);
            }
        })
        .catch(() => alert('Gagal menghapus. Silakan coba lagi.'));
}

function initFlashDismiss() {
    ['flash-success', 'flash-error'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        setTimeout(() => {
            el.style.opacity    = '0';
            el.style.transition = 'opacity 0.4s ease';
            setTimeout(() => el.remove(), 400);
        }, 4000);
    });
}

export function initInacbg(options = {}) {
    storeUrl = options.storeUrl || '/inacbg';

    window.openModal      = openModal;
    window.openEditModal  = openEditModal;
    window.closeModal     = closeModal;
    window.closeOnOverlay = closeOnOverlay;
    window.submitForm     = submitForm;
    window.hapusItem      = hapusItem;

    initFlashDismiss();

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeModal();
    });
}
