<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Pemantauan dan Pelaporan Kinerja PLN Terintegrasi">
    <title>Sistem Informasi Kinerja PLN</title>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Lucide Icons via CDN for simplicity -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <div class="app-container">
        
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <div class="logo-icon">PLN</div>
                    <div class="logo-text">
                        <h1>Kinerja PLN</h1>
                        <p>Portal Sistem Informasi</p>
                    </div>
                </div>

                <!-- Role Selector Quick Form -->
                <form action="{{ route('filters.update') }}" method="POST" class="role-selector-form" id="roleFilterForm">
                    @csrf
                    <div class="role-selector">
                        <button type="submit" name="role" value="admin" class="role-btn {{ $filters['role'] === 'admin' ? 'active admin' : '' }}">
                            <i data-lucide="unlock" style="width: 12px; height: 12px;"></i> Admin
                        </button>
                        <button type="submit" name="role" value="masyarakat" class="role-btn {{ $filters['role'] === 'masyarakat' ? 'active' : '' }}">
                            <i data-lucide="lock" style="width: 12px; height: 12px;"></i> Publik
                        </button>
                    </div>
                </form>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('beranda') }}" class="menu-item {{ Request::routeIs('beranda') ? 'active' : '' }}">
                    <i data-lucide="home" style="width: 18px; height: 18px;"></i> Beranda
                </a>
                <a href="{{ route('dashboard') }}" class="menu-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" style="width: 18px; height: 18px;"></i> Dashboard
                </a>
                
                <hr style="border: 0; border-top: 1px solid var(--border-glass); margin: 0.5rem 0;">
                
                <a href="{{ route('detail', 'pemeliharaan') }}" class="menu-item {{ Request::is('kinerja/pemeliharaan') ? 'active' : '' }}">
                    <i data-lucide="wrench" style="width: 18px; height: 18px;"></i> Pemeliharaan
                </a>
                <a href="{{ route('detail', 'penjualan') }}" class="menu-item {{ Request::is('kinerja/penjualan') ? 'active' : '' }}">
                    <i data-lucide="zap" style="width: 18px; height: 18px;"></i> Penjualan Tenaga Listrik
                </a>
                <a href="{{ route('detail', 'susut') }}" class="menu-item {{ Request::is('kinerja/susut') ? 'active' : '' }}">
                    <i data-lucide="trending-down" style="width: 18px; height: 18px;"></i> Susut Distribusi
                </a>
                <a href="{{ route('detail', 'listrik_desa') }}" class="menu-item {{ Request::is('kinerja/listrik_desa') ? 'active' : '' }}">
                    <i data-lucide="award" style="width: 18px; height: 18px;"></i> Listrik Desa & BPBL
                </a>
                <a href="{{ route('detail', 'saidi') }}" class="menu-item {{ Request::is('kinerja/saidi') ? 'active' : '' }}">
                    <i data-lucide="clock" style="width: 18px; height: 18px;"></i> SAIDI
                </a>
                <a href="{{ route('detail', 'saifi') }}" class="menu-item {{ Request::is('kinerja/saifi') ? 'active' : '' }}">
                    <i data-lucide="activity" style="width: 18px; height: 18px;"></i> SAIFI
                </a>
                <a href="{{ route('detail', 'ruptl') }}" class="menu-item {{ Request::is('kinerja/ruptl') ? 'active' : '' }}">
                    <i data-lucide="file-text" style="width: 18px; height: 18px;"></i> Eksekusi RUPTL
                </a>
                <a href="{{ route('detail', 'layanan') }}" class="menu-item {{ Request::is('kinerja/layanan') ? 'active' : '' }}">
                    <i data-lucide="heart-handshake" style="width: 18px; height: 18px;"></i> Peningkatan Layanan
                </a>
                <a href="{{ route('detail', 'percepatan') }}" class="menu-item {{ Request::is('kinerja/percepatan') ? 'active' : '' }}">
                    <i data-lucide="users" style="width: 18px; height: 18px;"></i> Percepatan Penyambungan
                </a>
                <a href="{{ route('detail', 'cash_in') }}" class="menu-item {{ Request::is('kinerja/cash_in') ? 'active' : '' }}">
                    <i data-lucide="trending-up" style="width: 18px; height: 18px;"></i> Management Cash In
                </a>
                <a href="{{ route('detail', 'anggaran') }}" class="menu-item {{ Request::is('kinerja/anggaran') ? 'active' : '' }}">
                    <i data-lucide="credit-card" style="width: 18px; height: 18px;"></i> Pengendalian Anggaran
                </a>
                <a href="{{ route('detail', 'p2tl') }}" class="menu-item {{ Request::is('kinerja/p2tl') ? 'active' : '' }}">
                    <i data-lucide="zap" style="width: 18px; height: 18px;"></i> Transaksi Energi P2TL
                </a>
                <a href="{{ route('detail', 'eam') }}" class="menu-item {{ Request::is('kinerja/eam') ? 'active' : '' }}">
                    <i data-lucide="database" style="width: 18px; height: 18px;"></i> Digitalisasi EAM
                </a>
                <a href="{{ route('detail', 'kepatuhan') }}" class="menu-item {{ Request::is('kinerja/kepatuhan') ? 'active' : '' }}">
                    <i data-lucide="shield-alert" style="width: 18px; height: 18px;"></i> Kepatuhan & GRC
                </a>
                
                <form action="{{ route('logout') }}" method="POST" style="width: 100%; margin-top: auto;">
                    @csrf
                    <button type="submit" class="menu-item logout">
                        <i data-lucide="log-out" style="width: 18px; height: 18px;"></i> Keluar (Logout)
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content">
            
            <!-- Top Header Bar -->
            <header class="top-header">
                <div class="page-title">
                    <h2>@yield('title')</h2>
                    <p>Wilayah Distribusi Kinerja PLN • Tahun Kinerja {{ $filters['year'] }}</p>
                </div>

                <form action="{{ route('filters.update') }}" method="POST" class="header-filters" id="filterForm">
                    @csrf
                    
                    @yield('extra-filters')

                    <!-- Month Filter — only months that have data -->
                    @if(!Request::is('kinerja/penjualan'))
                    @if(!empty($availableMonths))
                    <select name="month" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        @php
                            $monthNames = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                        @endphp
                        @foreach($availableMonths as $mNum)
                            <option value="{{ $mNum }}" {{ $filters['month'] == $mNum ? 'selected' : '' }}>
                                {{ $monthNames[$mNum] }}
                            </option>
                        @endforeach
                    </select>
                    @else
                    <span class="filter-select" style="color: var(--text-muted); cursor: default; opacity: 0.5;">Belum ada data</span>
                    @endif
                    @endif

                    <!-- Year Filter — dynamic from DB -->
                    <select name="year" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        @foreach($availableYears as $y)
                            <option value="{{ $y }}" {{ $filters['year'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>

                    <!-- Add New Year Button (Admin only) -->
                    @if($filters['role'] === 'admin')
                    <button type="button" onclick="document.getElementById('addYearModal').style.display='flex'" 
                        title="Tambah Tahun Baru"
                        style="background: rgba(252,209,22,0.15); border: 1px solid var(--pln-yellow); color: var(--pln-yellow); padding: 0.5rem 0.75rem; border-radius: 8px; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 0.35rem; font-family: var(--font-family); transition: var(--transition-smooth);">
                        <i data-lucide="plus-circle" style="width: 14px; height: 14px;"></i> Tahun Baru
                    </button>
                    @endif
                </form>
            </header>

            <!-- Notifications -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <i data-lucide="alert-triangle" style="width: 18px; height: 18px;"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')

        </main>
        
    </div>

    <!-- Add New Year Modal -->
    <div id="addYearModal" style="display:none; position: fixed; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: linear-gradient(145deg, var(--bg-secondary) 0%, #060a12 100%); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; width: 380px; box-shadow: 0 20px 50px rgba(0,0,0,0.6);">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                <i data-lucide="calendar-plus" style="color: var(--pln-yellow); width: 22px; height: 22px;"></i>
                <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--pln-yellow);">Tambah Tahun Data Baru</h3>
            </div>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1.25rem;">Masukkan tahun baru untuk mulai menginputkan data kinerja. Data bulan akan ditambahkan secara bertahap setelah tahun dibuat.</p>
            <form action="{{ route('year.add') }}" method="POST">
                @csrf
                <div style="display: flex; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <input type="number" name="new_year" placeholder="Contoh: 2027" min="2000" max="2100"
                        value="{{ $filters['year'] + 1 }}"
                        class="form-input" style="flex: 1;">
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <button type="button" onclick="document.getElementById('addYearModal').style.display='none'"
                        style="flex: 1; padding: 0.75rem; background: rgba(255,255,255,0.05); border: 1px solid var(--border-glass); color: var(--text-muted); border-radius: 8px; font-family: var(--font-family); cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary" style="flex: 1; justify-content: center;">
                        <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    
    <!-- Global Chart.js configuration for modern aesthetics -->
    <script>
        if (typeof Chart !== 'undefined') {
            Chart.defaults.color = '#94a3b8';
            Chart.defaults.font.family = "'Outfit', sans-serif";
            Chart.defaults.scale.grid.color = 'rgba(255, 255, 255, 0.05)';
        }
    </script>

    @yield('scripts')

</body>
</html>
