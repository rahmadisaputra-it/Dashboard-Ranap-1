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

    <div class="stat-grid">
        <x-stat-card color="blue" label="Total Pasien" sub="Pasien aktif rawat inap" :value="$summary['total_pasien']"
            id="card-total-pasien">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </x-stat-card>

        <x-stat-card color="red" label="Tidak Aman" sub="Biaya ≥ 100% perkiraan" :value="$summary['tidak_aman']" id="card-tidak-aman">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </x-stat-card>

        <x-stat-card color="amber" label="Mendekati Limit" sub="Biaya 80–99% perkiraan" :value="$summary['mendekati']"
            id="card-mendekati">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                <line x1="12" y1="9" x2="12" y2="13" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
            </svg>
        </x-stat-card>

        <x-stat-card color="indigo" label="Total Biaya" sub="Akumulasi seluruh pasien" :value="'Rp ' . number_format($summary['total_biaya'], 0, ',', '.')"
            id="card-total-biaya" :small="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23" />
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
            </svg>
        </x-stat-card>

        <x-stat-card color="green" label="Total Deposit" sub="Deposit terkumpul" :value="'Rp ' . number_format($summary['total_deposit'], 0, ',', '.')" id="card-total-deposit"
            :small="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                <polyline points="17 6 23 6 23 12" />
            </svg>
        </x-stat-card>
    </div>

    <div class="filter-bar">
        <form method="GET" action="{{ route('dashboard') }}" id="filter-form" class="filter-bar-form">

            <div class="filter-bar-search">
                <svg class="form-search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input type="text" name="search" id="input-search" class="form-input form-input--search"
                    placeholder="Cari no. rawat, no. RM, nama pasien..." value="{{ $search }}">
            </div>

            <div class="filter-bar-select--wide">
                <select name="bangsal" id="filter-bangsal" class="form-select">
                    <option value="">Semua Bangsal</option>
                    @foreach ($bangsals as $b)
                        <option value="{{ $b }}" {{ $bangsal === $b ? 'selected' : '' }}>{{ $b }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-bar-select">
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

            <div class="filter-bar-count">
                <div id="refresh-dot" class="refresh-dot"></div>
                <span id="refresh-countdown" class="refresh-countdown">Auto-refresh: 30s</span>
            </div>

        </form>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-title">
                Data Pasien Rawat Inap Aktif
                <span class="badge badge-blue ml-2" id="badge-jumlah">
                    {{ count($data) }} pasien
                </span>
            </div>
            <div class="table-card-meta">
                Terakhir diperbarui: <span id="last-updated">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>

        <div class="table-scroll">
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
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-pasien">
                    @forelse ($data as $i => $row)
                        <tr>
                            <td class="td-number">{{ $i + 1 }}</td>
                            <td class="td-code">{{ $row['no_rawat'] }}</td>
                            <td class="td-code">{{ $row['no_rkm_medis'] }}</td>
                            <td class="td-name">{{ $row['nm_pasien'] }}</td>
                            <td>
                                <div class="td-location-primary">{{ $row['nm_bangsal'] }}</div>
                                <div class="td-location-secondary">{{ $row['lokasi'] }}</div>
                            </td>
                            <td class="td-small">{{ $row['perujuk'] }}</td>
                            <td class="td-diagnosa" title="{{ $row['diagnosa_awal'] ?: '-' }}">
                                {{ $row['diagnosa_awal'] ?: '-' }}
                            </td>
                            <td class="text-right text-money">{{ number_format($row['registrasi'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['laborat'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['radiologi'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['operasi'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['tindakan'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['obat'], 0, ',', '.') }}</td>
                            <td class="text-right text-money">{{ number_format($row['kamar'], 0, ',', '.') }}</td>
                            <td class="text-right text-money td-total">{{ number_format($row['jumlah'], 0, ',', '.') }}
                            </td>
                            <td class="text-right text-money text-success">
                                {{ number_format($row['deposit'], 0, ',', '.') }}</td>
                            <td
                                class="text-right text-money {{ $row['kekurangan'] < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($row['kekurangan'], 0, ',', '.') }}
                            </td>
                            <td class="text-right text-money td-indigo">
                                @if ($row['perkiraan_tarif'] > 0)
                                    {{ number_format($row['perkiraan_tarif'], 0, ',', '.') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center no-wrap">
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
                                    <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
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
                            <td colspan="7" class="text-left text-xs">Total ({{ count($data) }} pasien)</td>
                            <td>{{ number_format($totals['registrasi'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['laborat'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['radiologi'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['operasi'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['tindakan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['obat'], 0, ',', '.') }}</td>
                            <td>{{ number_format($totals['kamar'], 0, ',', '.') }}</td>
                            <td class="td-blue">{{ number_format($totals['all'], 0, ',', '.') }}</td>
                            <td class="td-green">{{ number_format($totals['deposit'], 0, ',', '.') }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

@endsection
