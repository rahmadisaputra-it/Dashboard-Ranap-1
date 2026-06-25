const REFRESH_INTERVAL = 30;

let countdown = REFRESH_INTERVAL;
let countdownTimer = null;

/** Format angka ke notasi Rupiah tanpa simbol (misal: 1.250.000) */
function formatRp(val) {
    return new Intl.NumberFormat('id-ID').format(Math.round(val));
}

function statusBadge(status) {
    if (status === 'Tidak Aman') {
        return `<span class="badge badge-red">
            <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            Tidak Aman
        </span>`;
    }
    if (status === 'Mendekati') {
        return `<span class="badge badge-amber">
            <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            Mendekati
        </span>`;
    }
    return `<span class="badge badge-green">
        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        Aman
    </span>`;
}

function updateCards(summary) {
    document.getElementById('card-total-pasien').textContent = summary.total_pasien;
    document.getElementById('card-tidak-aman').textContent   = summary.tidak_aman;
    document.getElementById('card-mendekati').textContent    = summary.mendekati;
    document.getElementById('card-total-biaya').textContent  = 'Rp ' + formatRp(summary.total_biaya);
    document.getElementById('card-total-deposit').textContent = 'Rp ' + formatRp(summary.total_deposit);
}

/** Render ulang tbody tabel pasien dengan data baru */
function updateTable(data, totals) {
    const tbody = document.getElementById('tbody-pasien');
    const badge = document.getElementById('badge-jumlah');

    badge.textContent = data.length + ' pasien';

    if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="19">
            <div class="empty-state">
                <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <p>Tidak ada data pasien rawat inap aktif.</p>
            </div>
        </td></tr>`;
        return;
    }

    tbody.innerHTML = data.map((row, i) => `
        <tr>
            <td class="td-number">${i + 1}</td>
            <td class="td-code">${row.no_rawat}</td>
            <td class="td-code">${row.no_rkm_medis}</td>
            <td class="td-name">${row.nm_pasien}</td>
            <td>
                <div class="td-location-primary">${row.nm_bangsal}</div>
                <div class="td-location-secondary">${row.lokasi}</div>
            </td>
            <td class="td-small">${row.perujuk}</td>
            <td class="td-diagnosa" title="${row.diagnosa_awal || '-'}">${row.diagnosa_awal || '-'}</td>
            <td class="text-right text-money">${formatRp(row.registrasi)}</td>
            <td class="text-right text-money">${formatRp(row.laborat)}</td>
            <td class="text-right text-money">${formatRp(row.radiologi)}</td>
            <td class="text-right text-money">${formatRp(row.operasi)}</td>
            <td class="text-right text-money">${formatRp(row.tindakan)}</td>
            <td class="text-right text-money">${formatRp(row.obat)}</td>
            <td class="text-right text-money">${formatRp(row.kamar)}</td>
            <td class="text-right text-money td-total">${formatRp(row.jumlah)}</td>
            <td class="text-right text-money text-success">${formatRp(row.deposit)}</td>
            <td class="text-right text-money ${row.kekurangan < 0 ? 'text-danger' : 'text-success'}">${formatRp(row.kekurangan)}</td>
            <td class="text-right text-money td-indigo">${row.perkiraan_tarif > 0 ? formatRp(row.perkiraan_tarif) : '—'}</td>
            <td class="text-center no-wrap">${statusBadge(row.status_limit)}</td>
        </tr>
    `).join('');
}

function refreshData() {
    clearInterval(countdownTimer);

    const icon   = document.getElementById('refresh-icon');
    const dotEl  = document.getElementById('refresh-dot');

    icon?.classList.add('spin');
    if (dotEl) dotEl.style.background = '#d97706';

    const params = new URLSearchParams({
        search:  document.getElementById('input-search')?.value  || '',
        bangsal: document.getElementById('filter-bangsal')?.value || '',
        status:  document.getElementById('filter-status')?.value  || '',
    });

    fetch(`/api/data?${params}`)
        .then(r => r.json())
        .then(json => {
            updateCards(json.summary);
            updateTable(json.data, json.totals);

            const lastUpdEl = document.getElementById('last-updated');
            if (lastUpdEl) {
                lastUpdEl.textContent = new Date().toLocaleTimeString('id-ID');
            }

            if (dotEl) dotEl.style.background = '#16a34a';
        })
        .catch(() => {
            if (dotEl) dotEl.style.background = '#dc2626';
        })
        .finally(() => {
            icon?.classList.remove('spin');
            startCountdown();
        });
}

function startCountdown() {
    countdown = REFRESH_INTERVAL;
    clearInterval(countdownTimer);

    const countdownEl = document.getElementById('refresh-countdown');

    countdownTimer = setInterval(() => {
        countdown--;
        if (countdownEl) countdownEl.textContent = `Auto-refresh: ${countdown}s`;
        if (countdown <= 0) {
            clearInterval(countdownTimer);
            refreshData();
        }
    }, 1000);
}

export function initDashboard() {
    window.refreshData = refreshData;

    startCountdown();

    document.getElementById('filter-bangsal')?.addEventListener('change', () => {
        document.getElementById('filter-form').submit();
    });

    document.getElementById('filter-status')?.addEventListener('change', () => {
        document.getElementById('filter-form').submit();
    });
}
