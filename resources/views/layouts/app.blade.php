<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SIMRS Rawat Inap — Sistem Informasi Manajemen Rumah Sakit Modul Rawat Inap">

    <title>@yield('title', 'SIMRS Rawat Inap') — {{ config('app.name', 'SIMRS') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-logo">
            <div class="flex items-center gap-3">
                <div class="sidebar-logo-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <div>
                    <div class="sidebar-title">SIMRS Ranap</div>
                    <div class="sidebar-subtitle">Rawat Inap</div>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav" id="sidebar-nav">

            <div class="sidebar-section-label">Menu Utama</div>

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                id="nav-dashboard">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                </svg>
                Dashboard
            </a>

            <div class="sidebar-section-label" style="margin-top: 0.75rem;">Manajemen</div>

            <a href="{{ route('inacbg.index') }}" class="nav-link {{ request()->routeIs('inacbg.*') ? 'active' : '' }}"
                id="nav-inacbg">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                    <polyline points="10 9 9 9 8 9" />
                </svg>
                Tarif INA-CBG
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-footer-user">
                <div class="sidebar-avatar">RS</div>
                <div>
                    <div style="font-size: 0.8125rem; font-weight: 600; color: rgba(255,255,255,0.9);">
                        Admin
                    </div>
                    <div style="font-size: 0.6875rem; color: rgba(255,255,255,0.5);">
                        {{ now()->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">

        <header class="topbar">
            <div>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                <div class="topbar-breadcrumb">
                    Rawat Inap
                    @hasSection('page-breadcrumb')
                        <span style="margin: 0 4px; color: #cbd5e1;">›</span>
                        @yield('page-breadcrumb')
                    @endif
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem;">
                @yield('topbar-actions')

                <div style="font-size: 0.8125rem; color: #64748b; font-variant-numeric: tabular-nums;"
                    id="topbar-clock"></div>
            </div>
        </header>

        <main class="page-content">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer style="padding: 0.875rem 1.5rem; border-top: 1px solid #e2e8f0; background: #ffffff;">
            <p style="font-size: 0.75rem; color: #94a3b8; text-align: center;">
                SIMRS Rawat Inap &copy; {{ date('Y') }} — Sistem Informasi Manajemen Rumah Sakit
            </p>
        </footer>
    </div>

    <script>
        function updateClock() {
            const el = document.getElementById('topbar-clock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>

    @stack('scripts')

</body>

</html>
