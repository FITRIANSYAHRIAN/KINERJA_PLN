@extends('layouts.app')

@section('title', 'Dashboard Kinerja')

@php
    // Sparkline data generators - only for available months
    $months = $availableMonths;
    sort($months);
    
    $getSparkData = function($metricGroup, $key) use ($months) {
        $data = [];
        foreach ($months as $m) {
            $record = $metricGroup ? $metricGroup->first(fn($item) => $item->month == $m) : null;
            $data[] = $record ? ($record->data[$key] ?? 0) : 0;
        }
        return $data;
    };

    $getPct = function($real, $target) {
        if (!$target) return 0;
        return round(($real / $target) * 100);
    };

    $varColor = function($pct) {
        if ($pct >= 100) return 'var(--success)';
        if ($pct >= 90) return 'var(--pln-yellow)';
        return 'var(--danger)';
    };

    $varColorInverse = function($pct) {
        if ($pct <= 100) return 'var(--success)';
        if ($pct <= 110) return 'var(--pln-yellow)';
        return 'var(--danger)';
    };

    // Serialize metric group records
    $penjualanSpark = $getSparkData($yearData->get('penjualan'), 'realisasi');
    $susutSpark = $getSparkData($yearData->get('susut'), 'realisasi');
    $desaSpark = $getSparkData($yearData->get('listrik_desa'), 'desa_realisasi');
    $bpblSpark = $getSparkData($yearData->get('listrik_desa'), 'bpbl_realisasi');
    $saidiSpark = $getSparkData($yearData->get('saidi'), 'realisasi');
    $saifiSpark = $getSparkData($yearData->get('saifi'), 'realisasi');
    $jtmSpark = $getSparkData($yearData->get('ruptl'), 'jtm_realisasi');
    $jtrSpark = $getSparkData($yearData->get('ruptl'), 'jtr_realisasi');
    $rtSpark = $getSparkData($yearData->get('layanan'), 'response_time_realisasi');
    $dayaSpark = $getSparkData($yearData->get('percepatan'), 'daya_realisasi');
    
    // Active month numbers
    $activePenjualan = $activeData->get('penjualan')->data ?? ['realisasi' => 0, 'target' => 1];
    $activeSusut = $activeData->get('susut')->data ?? ['realisasi' => 0, 'target' => 1];
    $activeListrikDesa = $activeData->get('listrik_desa')->data ?? ['desa_realisasi' => 0, 'desa_target' => 1, 'bpbl_realisasi' => 0, 'bpbl_target' => 1];
    $activeSaidi = $activeData->get('saidi')->data ?? ['realisasi' => 0, 'target' => 1];
    $activeSaifi = $activeData->get('saifi')->data ?? ['realisasi' => 0, 'target' => 1];
    $activeRuptl = $activeData->get('ruptl')->data ?? ['jtm_realisasi' => 0, 'jtr_realisasi' => 0];
    $activeLayanan = $activeData->get('layanan')->data ?? ['response_time_realisasi' => 0, 'response_time_target' => 1];
    $activePercepatan = $activeData->get('percepatan')->data ?? ['daya_realisasi' => 0, 'daya_target' => 1];
@endphp

@section('content')

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="notice-box warning">
            <i data-lucide="help-circle" style="width: 16px; height: 16px;"></i>
            <span>Dasbor Kinerja Utama menampilkan pencapaian realisasi vs target kumulatif serta tren data 12 bulan untuk periode {{ $filters['year'] }}.</span>
        </div>

        <div class="charts-grid">
            
            <!-- Card 1: Penjualan Tenaga Listrik -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">1. Penjualan Tenaga Listrik</h3>
                        <p style="font-size: 1.25rem; font-weight: 800; color: var(--pln-blue); marginTop: 4px;">
                            {{ isset($activeData['penjualan']) ? 'Rp ' . number_format($activePenjualan['realisasi'] / 1e9, 1, ',', '.') . ' Milyar' : 'Rp 0' }}
                        </p>
                    </div>
                    @php $pPct = $getPct($activePenjualan['realisasi'], $activePenjualan['target']); @endphp
                    <span style="font-size: 0.8rem; color: {{ $varColor($pPct) }}; font-weight: 700;">
                        {{ $pPct }}% target
                    </span>
                </div>
                <div style="height: 100px;">
                    <canvas id="penjualanSpark"></canvas>
                </div>
            </div>

            <!-- Card 2: Susut Distribusi -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">2. Susut Distribusi Tanpa E-min</h3>
                        <p style="font-size: 1.25rem; font-weight: 800; color: var(--success); marginTop: 4px;">
                            {{ $activeSusut['realisasi'] }}%
                        </p>
                    </div>
                    @php $sPct = $getPct($activeSusut['realisasi'], $activeSusut['target']); @endphp
                    <span style="font-size: 0.8rem; color: {{ $varColorInverse($sPct) }}; font-weight: 700;">
                        Target: {{ $activeSusut['target'] }}%
                    </span>
                </div>
                <div style="height: 100px;">
                    <canvas id="susutSpark"></canvas>
                </div>
            </div>

            <!-- Card 3: Listrik Desa & BPBL -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">3. Program Listrik Desa & BPBL (Realisasi)</h3>
                        <p style="font-size: 1rem; font-weight: 600; color: #fff; marginTop: 4px;">
                            Desa: {{ $activeListrikDesa['desa_realisasi'] }}% | BPBL: {{ $activeListrikDesa['bpbl_realisasi'] }}%
                        </p>
                    </div>
                </div>
                <div style="height: 100px;">
                    <canvas id="lisdesSpark"></canvas>
                </div>
            </div>

            <!-- Card 4: SAIDI -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">4. SAIDI (Durasi Padam)</h3>
                        <p style="font-size: 1.25rem; font-weight: 800; color: var(--danger); marginTop: 4px;">
                            {{ $activeSaidi['realisasi'] }} menit/pel.
                        </p>
                    </div>
                    @php $saidiPct = $getPct($activeSaidi['realisasi'], $activeSaidi['target']); @endphp
                    <span style="font-size: 0.8rem; color: {{ $varColorInverse($saidiPct) }}; font-weight: 700;">
                        Target: {{ $activeSaidi['target'] }}
                    </span>
                </div>
                <div style="height: 100px;">
                    <canvas id="saidiSpark"></canvas>
                </div>
            </div>

            <!-- Card 5: SAIFI -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">5. SAIFI (Frekuensi Padam)</h3>
                        <p style="font-size: 1.25rem; font-weight: 800; color: var(--pln-yellow); marginTop: 4px;">
                            {{ $activeSaifi['realisasi'] }} kali/pel.
                        </p>
                    </div>
                    @php $saifiPct = $getPct($activeSaifi['realisasi'], $activeSaifi['target']); @endphp
                    <span style="font-size: 0.8rem; color: {{ $varColorInverse($saifiPct) }}; font-weight: 700;">
                        Target: {{ $activeSaifi['target'] }}
                    </span>
                </div>
                <div style="height: 100px;">
                    <canvas id="saifiSpark"></canvas>
                </div>
            </div>

            <!-- Card 6: RUPTL -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">6. RUPTL Jaringan JTM & JTR</h3>
                        <p style="font-size: 1rem; font-weight: 600; color: #fff; marginTop: 4px;">
                            JTM: {{ $activeRuptl['jtm_realisasi'] }} Kms | JTR: {{ $activeRuptl['jtr_realisasi'] }} Kms
                        </p>
                    </div>
                </div>
                <div style="height: 100px;">
                    <canvas id="ruptlSpark"></canvas>
                </div>
            </div>

            <!-- Card 7: Peningkatan Layanan -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">7. Response Time Gangguan</h3>
                        <p style="font-size: 1.25rem; font-weight: 800; color: var(--pln-blue); marginTop: 4px;">
                            {{ $activeLayanan['response_time_realisasi'] }} menit
                        </p>
                    </div>
                    @php $rtPct = $getPct($activeLayanan['response_time_realisasi'], $activeLayanan['response_time_target']); @endphp
                    <span style="font-size: 0.8rem; color: {{ $varColorInverse($rtPct) }}; font-weight: 700;">
                        Target: {{ $activeLayanan['response_time_target'] }}m
                    </span>
                </div>
                <div style="height: 100px;">
                    <canvas id="layananSpark"></canvas>
                </div>
            </div>

            <!-- Card 8: Percepatan Penyambungan -->
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3 style="font-size: 0.95rem;">8. Daya Tersambung Baru</h3>
                        <p style="font-size: 1.25rem; font-weight: 800; color: var(--success); marginTop: 4px;">
                            {{ $activePercepatan['daya_realisasi'] }} MVA
                        </p>
                    </div>
                    @php $dPct = $getPct($activePercepatan['daya_realisasi'], $activePercepatan['daya_target']); @endphp
                    <span style="font-size: 0.8rem; color: {{ $varColor($dPct) }}; font-weight: 700;">
                        {{ $dPct }}% target
                    </span>
                </div>
                <div style="height: 100px;">
                    <canvas id="percepatanSpark"></canvas>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('scripts')
<script>
    const sparkLabels = @json($months); // only months with data


    // Sparkline configuration helper
    function createSparkline(elementId, data, color) {
        new Chart(document.getElementById(elementId).getContext('2d'), {
            type: 'line',
            data: {
                labels: sparkLabels,
                datasets: [{
                    data: data,
                    borderColor: color,
                    borderWidth: 2,
                    fill: true,
                    backgroundColor: color + '15',
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: true } },
                scales: {
                    x: { display: false },
                    y: { display: false }
                }
            }
        });
    }

    // Initialize all 8 sparklines
    createSparkline('penjualanSpark', @json($penjualanSpark), '#00a2e8');
    createSparkline('susutSpark', @json($susutSpark), '#10b981');
    
    // Double dataset for Listrik Desa / BPBL spark
    new Chart(document.getElementById('lisdesSpark').getContext('2d'), {
        type: 'bar',
        data: {
            labels: sparkLabels,
            datasets: [
                {
                    data: @json($desaSpark),
                    backgroundColor: '#fcd116',
                    borderRadius: 2
                },
                {
                    data: @json($bpblSpark),
                    backgroundColor: '#00a2e8',
                    borderRadius: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { display: false }, y: { display: false } }
        }
    });

    createSparkline('saidiSpark', @json($saidiSpark), '#ef4444');
    createSparkline('saifiSpark', @json($saifiSpark), '#fcd116');

    // Double dataset for RUPTL JTM / JTR
    new Chart(document.getElementById('ruptlSpark').getContext('2d'), {
        type: 'line',
        data: {
            labels: sparkLabels,
            datasets: [
                {
                    data: @json($jtmSpark),
                    borderColor: 'rgba(255,255,255,0.4)',
                    borderWidth: 1.5,
                    pointRadius: 0,
                    tension: 0.3
                },
                {
                    data: @json($jtrSpark),
                    borderColor: '#00a2e8',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { display: false }, y: { display: false } }
        }
    });

    createSparkline('layananSpark', @json($rtSpark), '#00a2e8');
    createSparkline('percepatanSpark', @json($dayaSpark), '#10b981');
</script>
@endsection
