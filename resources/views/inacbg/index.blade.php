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
@endsection

@section('content')

    @if (session('success'))
        <div class="flash-success" id="flash-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="flash-error" id="flash-error">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="page-header">
        <h1>Tarif INA-CBG</h1>
        <p>Kelola tarif paket INA-CBG (Indonesian Case Base Groups) untuk perhitungan perkiraan biaya BPJS/asuransi.</p>
    </div>

    {{-- Filter & Search --}}
    <div class="filter-bar" style="margin-bottom: 1rem;">
        <form method="GET" action="{{ route('inacbg.index') }}" id="search-form"
            style="display: flex; gap: 0.625rem; width: 100%; align-items: center;">
            <div style="flex: 1; max-width: 380px; position: relative;">
                <svg style="position: absolute; left: 0.6rem; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; color: #94a3b8;"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input type="text" name="search" id="input-search-inacbg" class="form-input" style="padding-left: 2rem;"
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                    Reset
                </a>
            @endif

            <div style="margin-left: auto; font-size: 0.75rem; color: #64748b;">
                Total:
                <strong style="color: #0f172a;">{{ $items->count() }}</strong> tarif
            </div>
        </form>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-title">
                Daftar Tarif INA-CBG
                <span class="badge badge-blue" style="margin-left: 0.5rem;">
                    {{ $items->count() }} data
                </span>
            </div>
            <div style="font-size: 0.75rem; color: #94a3b8;">
                Tarif digunakan sebagai perkiraan biaya berbasis ICD-10
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="table-ranap" id="tabel-inacbg">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 130px;">Kode INA-CBG</th>
                        <th>Nama Penyakit / Diagnosis</th>
                        <th class="text-right" style="width: 180px;">Tarif (Rp)</th>
                        <th style="text-align: center; width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $i => $item)
                        <tr id="row-{{ $item->kd_penyakit }}">
                            <td style="color: #94a3b8; font-size: 0.75rem;">{{ $i + 1 }}</td>
                            <td>
                                <span class="badge badge-blue" style="font-family: monospace; letter-spacing: 0.03em;">
                                    {{ $item->kd_penyakit }}
                                </span>
                            </td>
                            <td style="color: #334155;">
                                {{ $item->nm_penyakit ?? '—' }}
                            </td>
                            <td class="text-right"
                                style="font-weight: 600; color: #1e40af; font-variant-numeric: tabular-nums;"
                                id="biaya-{{ $item->kd_penyakit }}">
                                Rp {{ number_format($item->biaya, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                {{-- Edit --}}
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

                                {{-- Hapus --}}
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
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="16" y1="13" x2="8" y2="13" />
                                        <line x1="16" y1="17" x2="8" y2="17" />
                                    </svg>
                                    <p>Belum ada data tarif INA-CBG.
                                        @if ($search)
                                            Coba ubah kata kunci pencarian.
                                        @else
                                            Klik <strong>Tambah Tarif</strong> untuk menambahkan.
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

    <div class="modal-overlay" id="modal-overlay" onclick="closeOnOverlay(event)">
        <div class="modal-box" id="modal-box">
            <div class="modal-header">
                <div class="modal-title" id="modal-title">Tambah Tarif INA-CBG</div>
                <button class="btn btn-secondary btn-sm btn-icon" onclick="closeModal()" id="btn-modal-close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <form id="modal-form" onsubmit="submitForm(event)">
                @csrf
                <input type="hidden" id="modal-method" name="_method" value="POST">
                <input type="hidden" id="modal-action-url" value="{{ route('inacbg.store') }}">

                <div class="modal-body">

                    <div style="margin-bottom: 1rem;">
                        <label for="input-kd-penyakit"
                            style="display: block; font-size: 0.8125rem; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Kode INA-CBG / ICD-10
                            <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="text" id="input-kd-penyakit" name="kd_penyakit" class="form-input"
                            placeholder="Contoh: A00, J18.9, I21..." maxlength="10"
                            style="font-family: monospace; letter-spacing: 0.04em; text-transform: uppercase;" required>
                        <p style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">
                            Kode penyakit ICD-10 maksimal 10 karakter.
                        </p>
                    </div>

                    <div style="margin-bottom: 0.5rem;">
                        <label for="input-biaya"
                            style="display: block; font-size: 0.8125rem; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Tarif (Rp)
                            <span style="color: #dc2626;">*</span>
                        </label>
                        <div style="position: relative;">
                            <span
                                style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); font-size: 0.875rem; color: #64748b; font-weight: 500;">
                                Rp
                            </span>
                            <input type="number" id="input-biaya" name="biaya" class="form-input"
                                style="padding-left: 2.5rem; font-variant-numeric: tabular-nums;" placeholder="0"
                                min="0" step="1000" required>
                        </div>
                    </div>

                    <div id="modal-error"
                        style="display: none; background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; padding: 0.625rem 0.75rem; font-size: 0.8125rem; color: #b91c1c; margin-top: 0.75rem;">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()"
                        id="btn-batal">Batal</button>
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
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const overlay = document.getElementById('modal-overlay');
        const titleEl = document.getElementById('modal-title');
        const kdInput = document.getElementById('input-kd-penyakit');
        const biayaInput = document.getElementById('input-biaya');
        const methodInput = document.getElementById('modal-method');
        const actionUrlInput = document.getElementById('modal-action-url');
        const errorEl = document.getElementById('modal-error');
        const storeUrl = "{{ route('inacbg.store') }}";

        function openModal() {
            titleEl.textContent = 'Tambah Tarif INA-CBG';
            kdInput.value = '';
            kdInput.disabled = false;
            biayaInput.value = '';
            methodInput.value = 'POST';
            actionUrlInput.value = storeUrl;
            hideError();
            overlay.classList.add('open');
            setTimeout(() => kdInput.focus(), 200);
        }

        function openEditModal(kd, nm, biaya) {
            titleEl.textContent = `Edit Tarif — ${kd}`;
            kdInput.value = kd;
            kdInput.disabled = true;
            biayaInput.value = biaya;
            methodInput.value = 'PUT';
            actionUrlInput.value = `/inacbg/${encodeURIComponent(kd)}`;
            hideError();
            overlay.classList.add('open');
            setTimeout(() => biayaInput.focus(), 200);
        }

        function closeModal() {
            overlay.classList.remove('open');
            kdInput.disabled = false;
        }

        function closeOnOverlay(e) {
            if (e.target === overlay) closeModal();
        }

        function showError(msg) {
            errorEl.textContent = msg;
            errorEl.style.display = 'block';
        }

        function hideError() {
            errorEl.style.display = 'none';
            errorEl.textContent = '';
        }

        function submitForm(e) {
            e.preventDefault();
            hideError();

            const kd = kdInput.value.trim().toUpperCase();
            const biaya = parseFloat(biayaInput.value);
            const url = actionUrlInput.value;
            const method = methodInput.value;

            if (!kd) return showError('Kode INA-CBG wajib diisi.');
            if (isNaN(biaya) || biaya < 0) return showError('Tarif harus berupa angka positif.');

            const btnSimpan = document.getElementById('btn-simpan');
            btnSimpan.disabled = true;
            btnSimpan.innerHTML =
                '<svg class="spin" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg> Menyimpan...';

            const body = new FormData();
            body.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            if (method === 'PUT') body.append('_method', 'PUT');
            body.append('kd_penyakit', kd);
            body.append('biaya', biaya);

            fetch(url, {
                    method: 'POST',
                    body
                })
                .then(async r => {
                    const json = await r.json().catch(() => null);
                    if (r.ok && json?.success) {
                        const biayaCell = document.getElementById('biaya-' + kd);
                        if (biayaCell) {
                            biayaCell.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(json.biaya);
                            const row = document.getElementById('row-' + kd);
                            if (row) {
                                row.style.background = '#f0fdf4';
                                setTimeout(() => row.style.background = '', 1200);
                            }
                        } else {
                            // Tambah baru: reload halaman
                            window.location.href = "{{ route('inacbg.index') }}?success=1";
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
                    btnSimpan.innerHTML =
                        `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Simpan`;
                });
        }

        function hapusItem(kd) {
            if (!confirm(`Hapus tarif INA-CBG "${kd}"?\n\nTindakan ini tidak dapat dibatalkan.`)) return;

            const row = document.getElementById('row-' + kd);

            fetch(`/inacbg/${encodeURIComponent(kd)}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        _token: document.querySelector('meta[name="csrf-token"]').content,
                        _method: 'DELETE',
                    }),
                })
                .then(r => r.json())
                .then(json => {
                    if (json.success && row) {
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(20px)';
                        row.style.transition = 'all 0.3s ease';
                        setTimeout(() => row.remove(), 300);
                    }
                })
                .catch(() => alert('Gagal menghapus. Silakan coba lagi.'));
        }

        ['flash-success', 'flash-error'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                setTimeout(() => {
                    el.style.opacity = '0';
                    el.style.transition = 'opacity 0.4s ease';
                    setTimeout(() => el.remove(), 400);
                }, 4000);
            }
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal();
        });
    </script>
@endpush
