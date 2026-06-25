@extends('layouts.app')

@section('title', 'Manajemen Tarif INA-CBG')
@section('page-title', 'Manajemen Tarif INA-CBG')
@section('page-breadcrumb', 'INA-CBG')

@section('topbar-actions')
    <button class="btn btn-primary btn-sm" id="btn-tambah-inacbg" onclick="openModal()">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Tambah Tarif
    </button>

    <meta name="inacbg-store-url" content="{{ route('inacbg.store') }}">
@endsection

@section('content')

    <x-flash-alert />

    <div class="page-header">
        <h1>Tarif INA-CBG</h1>
        <p>Kelola tarif paket INA-CBG (Indonesian Case Base Groups) untuk perhitungan perkiraan biaya BPJS/asuransi.</p>
    </div>

    <div class="filter-bar">
        <form method="GET" action="{{ route('inacbg.index') }}" id="search-form" class="filter-bar-form">

            <div class="filter-bar-search max-w-sm">
                <svg class="form-search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input type="text" name="search" id="input-search-inacbg" class="form-input form-input--search"
                    placeholder="Cari kode penyakit atau nama penyakit..." value="{{ $search }}">
            </div>

            <button type="submit" class="btn btn-secondary btn-sm" id="btn-cari-inacbg">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                Cari
            </button>

            @if ($search)
                <a href="{{ route('inacbg.index') }}" class="btn btn-secondary btn-sm" id="btn-reset-inacbg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                    Reset
                </a>
            @endif

            <div class="filter-bar-total">
                Total: <strong>{{ $items->count() }}</strong> tarif
            </div>

        </form>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-title">
                Daftar Tarif INA-CBG
                <span class="badge badge-blue ml-2">
                    {{ $items->count() }} data
                </span>
            </div>
            <div class="table-card-meta">
                Tarif digunakan sebagai perkiraan biaya berbasis ICD-10
            </div>
        </div>

        <div class="table-scroll">
            <table class="table-ranap" id="tabel-inacbg">
                <thead>
                    <tr>
                        <th class="w-12">No</th>
                        <th class="w-32">Kode INA-CBG</th>
                        <th>Nama Penyakit / Diagnosis</th>
                        <th class="text-right w-44">Tarif (Rp)</th>
                        <th class="text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $i => $item)
                        <tr id="row-{{ $item->kd_penyakit }}">
                            <td class="td-number">{{ $i + 1 }}</td>
                            <td>
                                <span class="badge badge-blue badge-code">
                                    {{ $item->kd_penyakit }}
                                </span>
                            </td>
                            <td class="text-slate-700">{{ $item->nm_penyakit ?? '—' }}</td>
                            <td class="text-right font-semibold td-blue text-money" id="biaya-{{ $item->kd_penyakit }}">
                                Rp {{ number_format($item->biaya, 0, ',', '.') }}
                            </td>
                            <td class="text-center no-wrap">
                                <button class="btn btn-secondary btn-sm btn-icon" id="btn-edit-{{ $item->kd_penyakit }}"
                                    onclick="openEditModal('{{ $item->kd_penyakit }}', '{{ $item->nm_penyakit ?? '' }}', {{ $item->biaya }})"
                                    title="Edit tarif">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </button>

                                <button class="btn btn-danger btn-sm btn-icon" id="btn-hapus-{{ $item->kd_penyakit }}"
                                    onclick="hapusItem('{{ $item->kd_penyakit }}')" title="Hapus tarif">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                    <p>
                                        @if ($search)
                                            Tidak ada tarif INA-CBG yang cocok dengan "{{ $search }}". Coba ubah kata
                                            kunci pencarian.
                                        @else
                                            Belum ada data tarif INA-CBG. Klik <strong>Tambah Tarif</strong> untuk
                                            menambahkan.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-overlay" title="Tambah Tarif INA-CBG">

        <form id="modal-form" onsubmit="submitForm(event)">
            @csrf
            <input type="hidden" id="modal-method" name="_method" value="POST">
            <input type="hidden" id="modal-action-url" value="{{ route('inacbg.store') }}">

            <div class="modal-body">

                <div class="mb-4">
                    <label for="input-kd-penyakit" class="form-label">
                        Kode INA-CBG / ICD-10
                        <span class="form-label-required">*</span>
                    </label>
                    <input type="text" id="input-kd-penyakit" name="kd_penyakit" class="form-input form-input--code"
                        placeholder="Contoh: A00, J18.9, I21..." maxlength="10" required>
                    <p class="form-hint">Kode penyakit ICD-10 maksimal 10 karakter.</p>
                </div>

                <div class="mb-2">
                    <label for="input-biaya" class="form-label">
                        Tarif (Rp)
                        <span class="form-label-required">*</span>
                    </label>
                    <div class="relative">
                        <span class="form-prefix">Rp</span>
                        <input type="number" id="input-biaya" name="biaya" class="form-input form-input--currency"
                            placeholder="0" min="0" step="1000" required>
                    </div>
                </div>

                <div id="modal-error" class="modal-error"></div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()" id="btn-batal">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary" id="btn-simpan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    Simpan
                </button>
            </div>
        </form>

    </x-modal>

@endsection
