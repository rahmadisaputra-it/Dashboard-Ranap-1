@extends('layouts.app')

@section('title', 'Dashboard — Perkiraan Biaya Rawat Inap')
@section('page-title', 'Perkiraan Biaya Rawat Inap')
@section('page-breadcrumb', 'Dashboard')

@section('topbar-actions')
    <button id="btn-refresh" class="btn btn-secondary btn-sm" onclick="refreshData()" title="Refresh data">
        <svg id="refresh-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 4 23 10 17 10" />
            <polyline points="1 20 1 14 7 14" />
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
        </svg>
        Refresh
    </button>
@endsection

@section('content')

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">

        <div class="stat-card blue">
            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                <div>
                    <div class="stat-card-label">Total Pasien</div>
                    <div class="stat-card-value" id="card-total-pasien">{{ $summary['total_pasien'] }}</div>
                    <div class="stat-card-sub">Pasien aktif rawat inap</div>
                </div>
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card red">
            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                <div>
                    <div class="stat-card-label">Tidak Aman</div>
                    <div class="stat-card-value" id="card-tidak-aman">{{ $summary['tidak_aman'] }}</div>
                    <div class="stat-card-sub">Biaya ≥ 100% perkiraan</div>
                </div>
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card amber">
            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                <div>
                    <div class="stat-card-label">Mendekati Limit</div>
                    <div class="stat-card-value" id="card-mendekati">{{ $summary['mendekati'] }}</div>
                    <div class="stat-card-sub">Biaya 80–99% perkiraan</div>
                </div>
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card indigo">
            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                <div>
                    <div class="stat-card-label">Total Biaya</div>
                    <div class="stat-card-value" style="font-size: 1.1rem;" id="card-total-biaya">
                        Rp {{ number_format($summary['total_biaya'], 0, ',', '.') }}
                    </div>
                    <div class="stat-card-sub">Akumulasi seluruh pasien</div>
                </div>
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card green">
            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                <div>
                    <div class="stat-card-label">Total Deposit</div>
                    <div class="stat-card-value" style="font-size: 1.1rem;" id="card-total-deposit">
                        Rp {{ number_format($summary['total_deposit'], 0, ',', '.') }}
                    </div>
                    <div class="stat-card-sub">Deposit terkumpul</div>
                </div>
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <form method="GET" action="{{ route('dashboard') }}" id="filter-form" style="flex: 1; width: auto;">
            {{-- Search --}}
            <div style="flex: 1; min-width: 200px;">
                <div style="position: relative;">
                    <svg style="position: absolute; left: 0.6rem; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; color: #94a3b8;"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" name="search" id="input-search" class="form-input"
                        style="padding-left: 2rem;" placeholder="Cari no. rawat, no. RM, nama pasien..."
                        value="{{ $search }}">
                </div>
            </div>

            <div style="min-width: 180px;">
                <select name="bangsal" id="filter-bangsal" class="form-select">
                    <option value="">Semua Bangsal</option>
                    @foreach ($bangsals as $b)
                        <option value="{{ $b }}" {{ $bangsal === $b ? 'selected' : '' }}>
                            {{ $b }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="min-width: 160px;">
                <select name="status" id="filter-status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Aman" {{ $status === 'Aman' ? 'selected' : '' }}>✅ Aman</option>
                    <option value="Mendekati" {{ $status === 'Mendekati' ? 'selected' : '' }}>⚠️ Mendekati Limit</option>
                    <option value="Tidak Aman" {{ $status === 'Tidak Aman' ? 'selected' : '' }}>🚨 Tidak Aman</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-sm" id="btn-filter">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
                Filter
            </button>

            @if ($search || $bangsal || $status)
                <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm" id="btn-reset">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                    Reset
                </a>
            @endif
        </form>

        <div
            style="font-size: 0.75rem; color: #94a3b8; display: flex; align-items: center; gap: 4px; width: 120px; justify-content: flex-end;">
            <div id="refresh-dot"
                style="width: 7px; height: 7px; border-radius: 50%; background: #16a34a; flex-shrink: 0;"></div>
            <span id="refresh-countdown" style="font-variant-numeric: tabular-nums;">Auto-refresh: 30s</span>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-title">
                Data Pasien Rawat Inap Aktif
                <span class="badge badge-blue" style="margin-left: 0.5rem;" id="badge-jumlah">
                    {{ count($data) }} pasien
                </span>
            </div>
            <div style="font-size: 0.75rem; color: #94a3b8;">
                Terakhir diperbarui: <span id="last-updated">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="table-ranap" id="tabel-pasien">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Rawat</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Lokasi / Bangsal</th>
                        <th>Perujuk</th>
                        <th>Diagnosa</th>
                        <th class="text-right">Registrasi</th>
                        <th class="text-right">Laborat</th>
                        <th class="text-right">Radiologi</th>
                        <th class="text-right">Operasi</th>
                        <th class="text-right">Tindakan</th>
                        <th class="text-right">Obat</th>
                        <th class="text-right">Kamar</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Deposit</th>
                        <th class="text-right">Kekurangan</th>
                        <th class="text-right">Perkiraan Tarif</th>
                        <th style="text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-pasien">
                    @forelse ($data as $i => $row)
                        <tr>
                            <td style="color: #94a3b8; font-size: 0.75rem;">{{ $i + 1 }}</td>
                            <td style="font-family: monospace; font-size: 0.8rem; color: #475569;">
                                {{ $row['no_rawat'] }}
                            </td>
                            <td style="font-family: monospace; font-size: 0.8rem; color: #475569;">
                                {{ $row['no_rkm_medis'] }}
                            </td>
                            <td style="font-weight: 500; color: #0f172a; min-width: 140px;">
                                {{ $row['nm_pasien'] }}
                            </td>
                            <td>
                                <div style="font-weight: 500; color: #334155; font-size: 0.8rem;">
                                    {{ $row['nm_bangsal'] }}
                                </div>
                                <div style="font-size: 0.725rem; color: #94a3b8;">
                                    {{ $row['lokasi'] }}
                                </div>
                            </td>
                            <td
                                style="font-size: 0.8rem; color: #64748b; max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $row['perujuk'] }}
                            </td>
                            <td
                                style="font-size: 0.8rem; color: #475569; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                title="{{ $row['diagnosa_awal'] ?: '-' }}">
                                {{ $row['diagnosa_awal'] ?: '-' }}
                            </td>
                            <td class="text-right text-money">{{ number_format($row['registrasi'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['laborat'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['radiologi'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['operasi'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['tindakan'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['obat'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['kamar'], 0, ',', '.') }}</td>
                            <td class="text-right text-money" style="font-weight: 600; color: #0f172a;">
                                {{ number_format($row['jumlah'], 0, ',', '.') }}
                            </td>
                            <td class="text-right text-money text-success">
                                {{ number_format($row['deposit'], 0, ',', '.') }}
                            </td>
                            <td
                                class="text-right text-money {{ $row['kekurangan'] < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($row['kekurangan'], 0, ',', '.') }}
                            </td>
                            <td class="text-right text-money" style="color: #4f46e5;">
                                @if ($row['perkiraan_tarif'] > 0)
                                    {{ number_format($row['perkiraan_tarif'], 0, ',', '.') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                @if ($row['status_limit'] === 'Tidak Aman')
                                    <span class="badge badge-red">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" y1="8" x2="12" y2="12" />
                                            <line x1="12" y1="16" x2="12.01" y2="16" />
                                        </svg>
                                        Tidak Aman
                                    </span>
                                @elseif ($row['status_limit'] === 'Mendekati')
                                    <span class="badge badge-amber">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path
                                                d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                            <line x1="12" y1="9" x2="12" y2="13" />
                                            <line x1="12" y1="17" x2="12.01" y2="17" />
                                        </svg>
                                        Mendekati
                                    </span>
                                @else
                                    <span class="badge badge-green">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                        Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="19">
                                <div class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                    <p>Tidak ada data pasien rawat inap aktif.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if (count($data) > 0)
                    <tfoot>
                        <tr>
                            <td colspan="7" style="text-align: left; font-size: 0.75rem;">
                                Total ({{ count($data) }} pasien)
                            </td>
                            <td>{{ number_format($totals['registrasi'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['laborat'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['radiologi'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['operasi'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['tindakan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['obat'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['kamar'], 0, ',', '.') }}</td>
                            <td style="color: #1e40af;">{{ number_format($totals['all'], 0, ',', '.') }}</td>
                            <td style="color: #15803d;">{{ number_format($totals['deposit'], 0, ',', '.') }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const REFRESH_INTERVAL = 30;
        let countdown = REFRESH_INTERVAL;
        let refreshTimer = null;
        let countdownTimer = null;

        const countdownEl = document.getElementById('refresh-countdown');
        const dotEl = document.getElementById('refresh-dot');
        const lastUpdEl = document.getElementById('last-updated');

        function formatRp(val) {
            return new Intl.NumberFormat('id-ID').format(Math.round(val));
        }

        function refreshData() {
            clearInterval(refreshTimer);
            clearInterval(countdownTimer);

            const icon = document.getElementById('refresh-icon');
            icon.classList.add('spin');
            dotEl.style.background = '#d97706';

            const params = new URLSearchParams({
                search: document.getElementById('input-search')?.value || '',
                bangsal: document.getElementById('filter-bangsal')?.value || '',
                status: document.getElementById('filter-status')?.value || '',
            });

            fetch(`/api/data?${params}`)
                .then(r => r.json())
                .then(json => {
                    updateCards(json.summary);
                    updateTable(json.data, json.totals);
                    const now = new Date();
                    lastUpdEl.textContent = now.toLocaleTimeString('id-ID');
                    dotEl.style.background = '#16a34a';
                })
                .catch(() => {
                    dotEl.style.background = '#dc2626';
                })
                .finally(() => {
                    icon.classList.remove('spin');
                    startCountdown();
                });
        }

        function updateCards(s) {
            document.getElementById('card-total-pasien').textContent = s.total_pasien;
            document.getElementById('card-tidak-aman').textContent = s.tidak_aman;
            document.getElementById('card-mendekati').textContent = s.mendekati;
            document.getElementById('card-total-biaya').textContent = 'Rp ' + formatRp(s.total_biaya);
            document.getElementById('card-total-deposit').textContent = 'Rp ' + formatRp(s.total_deposit);
        }

        function statusBadge(status) {
            if (status === 'Tidak Aman') {
                return `<span class="badge badge-red">Tidak Aman</span>`;
            } else if (status === 'Mendekati') {
                return `<span class="badge badge-amber">Mendekati</span>`;
            }
            return `<span class="badge badge-green">Aman</span>`;
        }

        function updateTable(data, totals) {
            const tbody = document.getElementById('tbody-pasien');
            const badge = document.getElementById('badge-jumlah');
            badge.textContent = data.length + ' pasien';

            if (!data.length) {
                tbody.innerHTML =
                    `<tr><td colspan="19"><div class="empty-state"><p>Tidak ada data pasien rawat inap aktif.</p></div></td></tr>`;
                return;
            }

            tbody.innerHTML = data.map((row, i) => `
            <tr>
                <td style="color:#94a3b8;font-size:0.75rem;">${i + 1}</td>
                <td style="font-family:monospace;font-size:0.8rem;color:#475569;">${row.no_rawat}</td>
                <td style="font-family:monospace;font-size:0.8rem;color:#475569;">${row.no_rkm_medis}</td>
                <td style="font-weight:500;color:#0f172a;">${row.nm_pasien}</td>
                <td>
                    <div style="font-weight:500;color:#334155;font-size:0.8rem;">${row.nm_bangsal}</div>
                    <div style="font-size:0.725rem;color:#94a3b8;">${row.lokasi}</div>
                </td>
                <td style="font-size:0.8rem;color:#64748b;">${row.perujuk}</td>
                <td style="font-size:0.8rem;color:#475569;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${row.diagnosa_awal || '-'}">${row.diagnosa_awal || '-'}</td>
                <td class="text-right text-money">${formatRp(row.registrasi)}</td>
                <td class="text-right text-money">${formatRp(row.laborat)}</td>
                <td class="text-right text-money">${formatRp(row.radiologi)}</td>
                <td class="text-right text-money">${formatRp(row.operasi)}</td>
                <td class="text-right text-money">${formatRp(row.tindakan)}</td>
                <td class="text-right text-money">${formatRp(row.obat)}</td>
                <td class="text-right text-money">${formatRp(row.kamar)}</td>
                <td class="text-right text-money" style="font-weight:600;color:#0f172a;">${formatRp(row.jumlah)}</td>
                <td class="text-right text-money text-success">${formatRp(row.deposit)}</td>
                <td class="text-right text-money ${row.kekurangan < 0 ? 'text-danger' : 'text-success'}">${formatRp(row.kekurangan)}</td>
                <td class="text-right text-money" style="color:#4f46e5;">${row.perkiraan_tarif > 0 ? formatRp(row.perkiraan_tarif) : '—'}</td>
                <td style="text-align:center;">${statusBadge(row.status_limit)}</td>
            </tr>
        `).join('');
        }

        function startCountdown() {
            countdown = REFRESH_INTERVAL;
            clearInterval(countdownTimer);
            countdownTimer = setInterval(() => {
                countdown--;
                countdownEl.textContent = `Auto-refresh: ${countdown}s`;
                if (countdown <= 0) {
                    clearInterval(countdownTimer);
                    refreshData();
                }
            }, 1000);
        }

        startCountdown();

        document.getElementById('filter-bangsal')?.addEventListener('change', () => {
            document.getElementById('filter-form').submit();
        });
        document.getElementById('filter-status')?.addEventListener('change', () => {
            document.getElementById('filter-form').submit();
        });
    </script>
@endpush
