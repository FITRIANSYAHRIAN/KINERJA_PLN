@extends('layouts.app')

@section('title', 'Beranda')

@php
    // Prepare arrays for Chart.js - ONLY for months that have data
    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agt', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
    ];
    $labels = [];
    $penjualanTarget = [];
    $penjualanRealisasi = [];
    $saifiTarget = [];
    $saifiRealisasi = [];
    $saidiTarget = [];
    $saidiRealisasi = [];
    $customerGrowthTotal = [];
    $customerGrowthNew = [];
    
    $BASE_CUSTOMERS = 1500000;
    $runningTotal = $BASE_CUSTOMERS;

    // Sort available months and iterate only those with data
    $sortedMonthNums = $availableMonths;
    sort($sortedMonthNums);

    foreach ($sortedMonthNums as $m) {
        $labels[] = $months[$m];
        $monthRecords = isset($yearData[$m]) ? $yearData[$m]->keyBy('metric') : collect();
        
        $penjualanTarget[] = isset($monthRecords['penjualan']) ? $monthRecords['penjualan']->data['target'] : 0;
        $penjualanRealisasi[] = isset($monthRecords['penjualan']) ? $monthRecords['penjualan']->data['realisasi'] : 0;
        
        $saifiTarget[] = isset($monthRecords['saifi']) ? $monthRecords['saifi']->data['target'] : 0;
        $saifiRealisasi[] = isset($monthRecords['saifi']) ? $monthRecords['saifi']->data['realisasi'] : 0;
        
        $saidiTarget[] = isset($monthRecords['saidi']) ? $monthRecords['saidi']->data['target'] : 0;
        $saidiRealisasi[] = isset($monthRecords['saidi']) ? $monthRecords['saidi']->data['realisasi'] : 0;
        
        $newCust = isset($monthRecords['percepatan']) ? $monthRecords['percepatan']->data['pelanggan_realisasi'] : 0;
        $runningTotal += $newCust;
        $customerGrowthNew[] = $newCust;
        $customerGrowthTotal[] = $runningTotal;
    }

    // Helper functions for formatting in Blade
    function formatToRupiah($val) {
        if ($val >= 1e12) return 'Rp ' . number_format($val / 1e12, 2, ',', '.') . ' Triliun';
        if ($val >= 1e9) return 'Rp ' . number_format($val / 1e9, 2, ',', '.') . ' Milyar';
        if ($val >= 1e6) return 'Rp ' . number_format($val / 1e6, 2, ',', '.') . ' Juta';
        return 'Rp ' . number_format($val, 0, ',', '.');
    }
@endphp

@section('content')

    <!-- Informational Cards (KPI) -->
    <div class="stats-grid">
        <!-- KPI 1: Penjualan Listrik -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Penjualan Listrik</span>
                <span class="stat-value">
                    {{ isset($activeData['penjualan']) ? formatToRupiah($activeData['penjualan']->data['realisasi']) : 'Rp 0' }}
                </span>
                <span class="stat-change up">
                    Target: {{ isset($activeData['penjualan']) ? formatToRupiah($activeData['penjualan']->data['target']) : 'Rp 0' }}
                </span>
            </div>
            <div class="stat-icon"><i data-lucide="zap"></i></div>
        </div>

        <!-- KPI 2: SAIFI -->
        <div class="stat-card yellow">
            <div class="stat-info">
                <span class="stat-label">SAIFI (Frekuensi Padam)</span>
                <span class="stat-value">
                    {{ isset($activeData['saifi']) ? $activeData['saifi']->data['realisasi'] : 0 }} <span style="font-size: 0.9rem">kali/pel.</span>
                </span>
                <span class="stat-change down">
                    Target: {{ isset($activeData['saifi']) ? $activeData['saifi']->data['target'] : 0 }} kali/pel.
                </span>
            </div>
            <div class="stat-icon"><i data-lucide="activity"></i></div>
        </div>

        <!-- KPI 3: SAIDI -->
        <div class="stat-card red">
            <div class="stat-info">
                <span class="stat-label">SAIDI (Durasi Padam)</span>
                <span class="stat-value">
                    {{ isset($activeData['saidi']) ? $activeData['saidi']->data['realisasi'] : 0 }} <span style="font-size: 0.9rem">menit/pel.</span>
                </span>
                <span class="stat-change down">
                    Target: {{ isset($activeData['saidi']) ? $activeData['saidi']->data['target'] : 0 }} menit/pel.
                </span>
            </div>
            <div class="stat-icon"><i data-lucide="clock"></i></div>
        </div>

        <!-- KPI 4: Total Pelanggan + Penambahan Baru -->
        <div class="stat-card green" style="flex-direction: column; align-items: flex-start;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%; margin-bottom: 0.5rem;">
                <span class="stat-label">Total Seluruh Pelanggan PLN</span>
                <div class="stat-icon" style="flex-shrink: 0;"><i data-lucide="users"></i></div>
            </div>
            <!-- Total kumulatif semua tahun dengan font besar -->
            <span style="font-size: 2.5rem; font-weight: 900; letter-spacing: -1px; line-height: 1; color: #10b981;">
                {{ number_format($totalAllCustomers, 0, ',', '.') }}
            </span>
            <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; margin-bottom: 0.75rem;">pelanggan aktif (seluruh tahun)</span>
            <!-- Penambahan bulan aktif -->
            <div style="border-top: 1px solid rgba(255,255,255,0.07); padding-top: 0.6rem; width: 100%;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.78rem; color: var(--text-muted);">Penambahan bulan ini:</span>
                    <span style="font-size: 1rem; font-weight: 700; color: #10b981;">
                        +{{ number_format($activeData['percepatan']->data['pelanggan_realisasi'] ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.25rem;">
                    <span style="font-size: 0.78rem; color: var(--text-muted);">Target bulan ini:</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">
                        {{ number_format($activeData['percepatan']->data['pelanggan_target'] ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Double Bar Charts Grid -->
    <div class="charts-grid">
        
        <!-- Penjualan Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <h3>Target vs Realisasi Penjualan Tenaga Listrik</h3>
                    <p>Perbandingan Bulanan Tahun Kinerja {{ $filters['year'] }}</p>
                </div>
            </div>
            <div class="chart-wrapper">
                <canvas id="penjualanChart"></canvas>
            </div>
        </div>

        <!-- SAIFI Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <h3>Target vs Realisasi SAIFI</h3>
                    <p>Frekuensi Padam (kali/pelanggan) - Lebih Rendah Lebih Baik</p>
                </div>
            </div>
            <div class="chart-wrapper">
                <canvas id="saifiChart"></canvas>
            </div>
        </div>

        <!-- SAIDI Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <h3>Target vs Realisasi SAIDI</h3>
                    <p>Durasi Padam (menit/pelanggan) - Lebih Rendah Lebih Baik</p>
                </div>
            </div>
            <div class="chart-wrapper">
                <canvas id="saidiChart"></canvas>
            </div>
        </div>

        <!-- Customer Growth Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <h3>Grafik Tren Pertumbuhan Pelanggan</h3>
                    <p>Akumulatif Pelanggan Aktif & Penambahan Baru</p>
                </div>
            </div>
            <div class="chart-wrapper">
                <canvas id="customerChart"></canvas>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
<script>
    // Extract PHP arrays to JSON
    const labels = @json($labels);
    const penjualanTarget = @json($penjualanTarget);
    const penjualanRealisasi = @json($penjualanRealisasi);
    const saifiTarget = @json($saifiTarget);
    const saifiRealisasi = @json($saifiRealisasi);
    const saidiTarget = @json($saidiTarget);
    const saidiRealisasi = @json($saidiRealisasi);
    const customerGrowthTotal = @json($customerGrowthTotal);
    const customerGrowthNew = @json($customerGrowthNew);

    // Formatter helpers
    function formatBillions(value) {
        return 'Rp ' + (value / 1e9).toFixed(0) + ' M';
    }

    // 1. Penjualan Chart
    new Chart(document.getElementById('penjualanChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Target',
                    data: penjualanTarget,
                    backgroundColor: 'rgba(255, 255, 255, 0.2)',
                    borderColor: 'rgba(255, 255, 255, 0.3)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Realisasi',
                    data: penjualanRealisasi,
                    backgroundColor: '#00a2e8',
                    borderColor: '#008bca',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + Number(context.raw).toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) { return formatBillions(value); }
                    }
                }
            }
        }
    });

    // 2. SAIFI Chart
    new Chart(document.getElementById('saifiChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Target',
                    data: saifiTarget,
                    backgroundColor: 'rgba(255, 255, 255, 0.2)',
                    borderColor: 'rgba(255, 255, 255, 0.3)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Realisasi',
                    data: saifiRealisasi,
                    backgroundColor: '#fcd116',
                    borderColor: '#e5be10',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true }
            }
        }
    });

    // 3. SAIDI Chart
    new Chart(document.getElementById('saidiChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Target',
                    data: saidiTarget,
                    backgroundColor: 'rgba(255, 255, 255, 0.2)',
                    borderColor: 'rgba(255, 255, 255, 0.3)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Realisasi',
                    data: saidiRealisasi,
                    backgroundColor: '#ef4444',
                    borderColor: '#dc2626',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true }
            }
        }
    });

    // 4. Customer Growth Area + Line Chart
    new Chart(document.getElementById('customerChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Total Pelanggan',
                    data: customerGrowthTotal,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'Penambahan Baru',
                    data: customerGrowthNew,
                    borderColor: '#00a2e8',
                    backgroundColor: '#00a2e8',
                    type: 'line',
                    fill: false,
                    tension: 0.1,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    ticks: {
                        callback: function(value) { return (value/1e6).toFixed(2) + ' M'; }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
</script>
@endsection
