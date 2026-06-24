@extends('layouts.app')

@php
    // Get active metric data or empty defaults
    $data = $activeMetric ? $activeMetric->data : [];
    $val = function($key, $default = '') use ($data) {
        return $data[$key] ?? $default;
    };

    // Human readable page titles and units
    $metricNames = [
        'pemeliharaan' => ['title' => 'Pemeliharaan Jaringan', 'unit' => '%'],
        'penjualan' => ['title' => 'Penjualan Tenaga Listrik', 'unit' => 'Rp'],
        'susut' => ['title' => 'Susut Distribusi Tanpa E-min', 'unit' => '%'],
        'listrik_desa' => ['title' => 'Program Listrik Desa & BPBL', 'unit' => '%'],
        'saidi' => ['title' => 'Kinerja SAIDI', 'unit' => 'menit/pel.'],
        'saifi' => ['title' => 'Kinerja SAIFI', 'unit' => 'kali/pel.'],
        'ruptl' => ['title' => 'Penyelesaian Eksekusi RUPTL', 'unit' => 'Campuran'],
        'layanan' => ['title' => 'Peningkatan Layanan PLN Mobile', 'unit' => 'Campuran'],
        'percepatan' => ['title' => 'Percepatan Penyambungan Pelanggan', 'unit' => 'Campuran'],
        'cash_in' => ['title' => 'Management Cash In', 'unit' => '%'],
        'anggaran' => ['title' => 'Pengendalian Anggaran', 'unit' => 'Campuran'],
        'p2tl' => ['title' => 'Transaksi Energi - kWh P2TL', 'unit' => 'kWh'],
        'eam' => ['title' => 'Digitalisasi Aplikasi Korporat (EAM)', 'unit' => 'kWh'],
        'kepatuhan' => ['title' => 'Kepatuhan & Tata Kelola Perusahaan', 'unit' => 'Campuran']
    ];

    $title = $metricNames[$metric]['title'] ?? 'Kinerja Detail';
    
    // Set active month name
    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $activeMonthName = $monthNames[$filters['month']];
@endphp

@section('title', $title)

@section('content')

    <!-- Dynamic Form Panel depending on Role (Admin vs Masyarakat) -->
    <div class="input-panel {{ $filters['role'] !== 'admin' ? 'read-only' : '' }}">
        <div class="input-panel-header {{ $filters['role'] !== 'admin' ? 'view-only' : '' }}">
            @if($filters['role'] === 'admin')
                <i data-lucide="unlock" style="color: var(--pln-yellow); width: 18px; height: 18px;"></i>
                <h3>Input Target & Realisasi - Bulan {{ $activeMonthName }} {{ $filters['year'] }}</h3>
            @else
                <i data-lucide="lock" style="color: var(--pln-blue); width: 18px; height: 18px;"></i>
                <h3>Data Kinerja Publik - Bulan {{ $activeMonthName }} {{ $filters['year'] }}</h3>
            @endif
        </div>

        @if($filters['role'] !== 'admin')
            <div class="notice-box">
                <i data-lucide="lock" style="width: 16px; height: 16px;"></i>
                <span>Mode Masyarakat/Publik: Anda hanya dapat melihat visualisasi data. Untuk mengubah data, silakan aktifkan peran <strong>Admin</strong> di sidebar.</span>
            </div>
        @endif

        <form action="{{ route('detail.update', $metric) }}" method="POST" class="form-grid">
            @csrf
            
            <!-- 1. Pemeliharaan Inputs -->
            @if($metric === 'pemeliharaan')
                <div class="form-group">
                    <label>Target Pemeliharaan (%)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">%</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Realisasi Pemeliharaan (%)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">%</span>
                    </div>
                </div>

            <!-- 2. Penjualan Inputs -->
            @elseif($metric === 'penjualan')
                <div class="form-group">
                    <label>Target Penjualan (Rupiah)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">Rp</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Realisasi Penjualan (Rupiah)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">Rp</span>
                    </div>
                </div>

            <!-- 3. Susut Inputs -->
            @elseif($metric === 'susut')
                <div class="form-group">
                    <label>Target Susut Distribusi (%)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" step="0.01" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">%</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Realisasi Susut Distribusi (%)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" step="0.01" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">%</span>
                    </div>
                </div>

            <!-- 4. Listrik Desa Inputs -->
            @elseif($metric === 'listrik_desa')
                <div class="nested-form-section" style="grid-column: 1 / -1;">
                    <span class="nested-section-title">Program Listrik Desa</span>
                    <div class="form-grid" style="padding: 0;">
                        <div class="form-group">
                            <label>Target (%)</label>
                            <input type="number" name="desa_target" class="form-input" value="{{ $val('desa_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>Realisasi (%)</label>
                            <input type="number" name="desa_realisasi" class="form-input" value="{{ $val('desa_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                    </div>
                </div>
                <div class="nested-form-section" style="grid-column: 1 / -1;">
                    <span class="nested-section-title">Bantuan Pasang Baru Listrik (BPBL)</span>
                    <div class="form-grid" style="padding: 0;">
                        <div class="form-group">
                            <label>Target (%)</label>
                            <input type="number" name="bpbl_target" class="form-input" value="{{ $val('bpbl_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>Realisasi (%)</label>
                            <input type="number" name="bpbl_realisasi" class="form-input" value="{{ $val('bpbl_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                    </div>
                </div>

            <!-- 5. SAIDI Inputs -->
            @elseif($metric === 'saidi')
                <div class="form-group">
                    <label>Target Durasi Padam (menit/pelanggan)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">menit</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Realisasi Durasi Padam (menit/pelanggan)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">menit</span>
                    </div>
                </div>

            <!-- 6. SAIFI Inputs -->
            @elseif($metric === 'saifi')
                <div class="form-group">
                    <label>Target Frekuensi Padam (kali/pelanggan)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" step="0.1" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">kali</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Realisasi Frekuensi Padam (kali/pelanggan)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" step="0.1" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">kali</span>
                    </div>
                </div>

            <!-- 7. RUPTL Inputs -->
            @elseif($metric === 'ruptl')
                <div class="nested-form-section" style="grid-column: 1 / -1;">
                    <span class="nested-section-title">Kapasitas Jaringan Distribusi (JTM, JTR, Gardu)</span>
                    <div class="form-grid" style="padding: 0;">
                        <div class="form-group">
                            <label>JTM Target (Kms)</label>
                            <input type="number" name="jtm_target" class="form-input" value="{{ $val('jtm_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>JTM Realisasi (Kms)</label>
                            <input type="number" name="jtm_realisasi" class="form-input" value="{{ $val('jtm_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>JTR Target (Kms)</label>
                            <input type="number" name="jtr_target" class="form-input" value="{{ $val('jtr_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>JTR Realisasi (Kms)</label>
                            <input type="number" name="jtr_realisasi" class="form-input" value="{{ $val('jtr_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>Gardu Target (MVA)</label>
                            <input type="number" name="gardu_target" class="form-input" value="{{ $val('gardu_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>Gardu Realisasi (MVA)</label>
                            <input type="number" name="gardu_realisasi" class="form-input" value="{{ $val('gardu_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                    </div>
                </div>
                <div class="nested-form-section" style="grid-column: 1 / -1;">
                    <span class="nested-section-title">Kajian Kelayakan & Pembangkit EBT</span>
                    <div class="form-grid" style="padding: 0;">
                        <div class="form-group">
                            <label>KKP Target (Dokumen)</label>
                            <input type="number" name="kkp_target" class="form-input" value="{{ $val('kkp_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>KKP Realisasi (Dokumen)</label>
                            <input type="number" name="kkp_realisasi" class="form-input" value="{{ $val('kkp_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>EBT Target (MW)</label>
                            <input type="number" name="ebt_target" class="form-input" value="{{ $val('ebt_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>EBT Realisasi (MW)</label>
                            <input type="number" name="ebt_realisasi" class="form-input" value="{{ $val('ebt_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        </div>
                    </div>
                </div>

            <!-- 8. Layanan Inputs -->
            @elseif($metric === 'layanan')
                <div class="form-group">
                    <label>Response Time Target (Menit)</label>
                    <input type="number" name="response_time_target" class="form-input" value="{{ $val('response_time_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Response Time Realisasi (Menit)</label>
                    <input type="number" name="response_time_realisasi" class="form-input" value="{{ $val('response_time_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Rating Negatif Target (%)</label>
                    <input type="number" name="feedback_rating_target" class="form-input" value="{{ $val('feedback_rating_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Rating Negatif Realisasi (%)</label>
                    <input type="number" name="feedback_rating_realisasi" class="form-input" value="{{ $val('feedback_rating_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Gangguan Penyulang Target (%)</label>
                    <input type="number" name="gangguan_penyulang_target" class="form-input" value="{{ $val('gangguan_penyulang_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Gangguan Penyulang Realisasi (%)</label>
                    <input type="number" name="gangguan_penyulang_realisasi" class="form-input" value="{{ $val('gangguan_penyulang_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Trx Kali Target (Frekuensi)</label>
                    <input type="number" name="trx_kali_target" class="form-input" value="{{ $val('trx_kali_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Trx Kali Realisasi (Frekuensi)</label>
                    <input type="number" name="trx_kali_realisasi" class="form-input" value="{{ $val('trx_kali_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Trx Rupiah Target (Rp)</label>
                    <input type="number" name="trx_rupiah_target" class="form-input" value="{{ $val('trx_rupiah_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Trx Rupiah Realisasi (Rp)</label>
                    <input type="number" name="trx_rupiah_realisasi" class="form-input" value="{{ $val('trx_rupiah_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>

            <!-- 9. Percepatan Inputs -->
            @elseif($metric === 'percepatan')
                <div class="form-group">
                    <label>Penambahan Pelanggan Target</label>
                    <input type="number" name="pelanggan_target" class="form-input" value="{{ $val('pelanggan_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Penambahan Pelanggan Realisasi</label>
                    <input type="number" name="pelanggan_realisasi" class="form-input" value="{{ $val('pelanggan_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Daya Tersambung Target (MVA)</label>
                    <input type="number" name="daya_target" class="form-input" value="{{ $val('daya_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Daya Tersambung Realisasi (MVA)</label>
                    <input type="number" name="daya_realisasi" class="form-input" value="{{ $val('daya_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Pendapatan Target (%)</label>
                    <input type="number" name="pendapatan_target" class="form-input" value="{{ $val('pendapatan_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Pendapatan Realisasi (%)</label>
                    <input type="number" name="pendapatan_realisasi" class="form-input" value="{{ $val('pendapatan_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>

            <!-- 10. Cash In Inputs -->
            @elseif($metric === 'cash_in')
                <div class="form-group">
                    <label>Saldo Target (%)</label>
                    <input type="number" name="saldo_target" class="form-input" value="{{ $val('saldo_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Saldo Realisasi (%)</label>
                    <input type="number" name="saldo_realisasi" class="form-input" value="{{ $val('saldo_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Pelunasan Target (%)</label>
                    <input type="number" name="pelunasan_target" class="form-input" value="{{ $val('pelunasan_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Pelunasan Realisasi (%)</label>
                    <input type="number" name="pelunasan_realisasi" class="form-input" value="{{ $val('pelunasan_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Penghapusan Target (%)</label>
                    <input type="number" name="penghapusan_target" class="form-input" value="{{ $val('penghapusan_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Penghapusan Realisasi (%)</label>
                    <input type="number" name="penghapusan_realisasi" class="form-input" value="{{ $val('penghapusan_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>

            <!-- 11. Anggaran Inputs -->
            @elseif($metric === 'anggaran')
                <div class="form-group">
                    <label>Investasi RKAP Target (%)</label>
                    <input type="number" name="investasi_target" class="form-input" value="{{ $val('investasi_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Investasi RKAP Realisasi (%)</label>
                    <input type="number" name="investasi_realisasi" class="form-input" value="{{ $val('investasi_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Penghapusan ATTB Target (Rp)</label>
                    <input type="number" name="attb_target" class="form-input" value="{{ $val('attb_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Penghapusan ATTB Realisasi (Rp)</label>
                    <input type="number" name="attb_realisasi" class="form-input" value="{{ $val('attb_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Pengendalian NAC Target (Rp)</label>
                    <input type="number" name="nac_target" class="form-input" value="{{ $val('nac_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Pengendalian NAC Realisasi (Rp)</label>
                    <input type="number" name="nac_realisasi" class="form-input" value="{{ $val('nac_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>

            <!-- 12. P2TL Inputs -->
            @elseif($metric === 'p2tl')
                <div class="form-group">
                    <label>Target kWh P2TL (kWh)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">kWh</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Realisasi kWh P2TL (kWh)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">kWh</span>
                    </div>
                </div>

            <!-- 13. EAM Inputs -->
            @elseif($metric === 'eam')
                <div class="form-group">
                    <label>Asset Register TM/TR Target (kWh)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="target" class="form-input" value="{{ $val('target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">kWh</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Asset Register TM/TR Realisasi (kWh)</label>
                    <div class="form-input-wrapper">
                        <input type="number" name="realisasi" class="form-input" value="{{ $val('realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                        <span class="input-unit">kWh</span>
                    </div>
                </div>

            <!-- 14. Kepatuhan Inputs -->
            @elseif($metric === 'kepatuhan')
                <div class="form-group">
                    <label>Compliance Rate Target (%)</label>
                    <input type="number" name="compliance_target" class="form-input" value="{{ $val('compliance_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Compliance Rate Realisasi (%)</label>
                    <input type="number" name="compliance_realisasi" class="form-input" value="{{ $val('compliance_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>GCG Target Score (0-100)</label>
                    <input type="number" name="gcg_target" class="form-input" value="{{ $val('gcg_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>GCG Realisasi Score (0-100)</label>
                    <input type="number" name="gcg_realisasi" class="form-input" value="{{ $val('gcg_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Maturity Level Target (1-5)</label>
                    <input type="number" name="maturity_target" step="0.1" class="form-input" value="{{ $val('maturity_target') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
                <div class="form-group">
                    <label>Maturity Level Realisasi (1-5)</label>
                    <input type="number" name="maturity_realisasi" step="0.1" class="form-input" value="{{ $val('maturity_realisasi') }}" {{ $filters['role'] !== 'admin' ? 'disabled' : '' }}>
                </div>
            @endif

            @if($filters['role'] === 'admin')
                <div class="form-actions" style="grid-column: 1 / -1;">
                    <button type="submit" class="btn-primary">
                        <i data-lucide="save" style="width: 16px; height: 16px; margin-right: 4px;"></i>
                        Simpan Data Kinerja
                    </button>
                </div>
            @endif
        </form>
    </div>

    <!-- Double Bar Chart Section -->
    <div class="chart-card full-width">
        <div class="chart-header">
            <div class="chart-title">
                <h3>Visualisasi Kinerja Kategori: {{ $title }}</h3>
                <p>Periode Tahun Kinerja {{ $filters['year'] }}</p>
            </div>
        </div>
        <div class="chart-wrapper" style="height: 350px;">
            <canvas id="detailChart"></canvas>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    // Prepare dynamic Chart.js configurations based on the metric type
    const metric = @json($metric);
    const activeData = @json($data);
    const yearMetric = @json($yearMetric);

    const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

    // Only use months that have actual data (from yearMetric)
    const availableMonths = yearMetric.map(item => item.month);
    const chartLabels = availableMonths.map(m => monthLabels[m - 1]);

    // Extract trends — only for available months
    const trends = yearMetric.map(item => item.data || {});

    const ctx = document.getElementById('detailChart').getContext('2d');

    // Dynamic Chart rendering
    if (['pemeliharaan', 'susut', 'saidi', 'saifi', 'p2tl', 'eam', 'penjualan'].includes(metric)) {
        // 12-Month Single Trend comparing Target & Realisasi
        const targets = trends.map(d => d.target || 0);
        const realizations = trends.map(d => d.realisasi || 0);

        let color = '#00a2e8';
        if (metric === 'susut') color = '#10b981';
        if (metric === 'saidi') color = '#ef4444';
        if (metric === 'saifi') color = '#fcd116';

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Target',
                        data: targets,
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderColor: 'rgba(255, 255, 255, 0.3)',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: realizations,
                        backgroundColor: color,
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'listrik_desa') {
        // Listrik Desa & BPBL double bar grouped chart
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Listrik Desa', 'BPBL'],
                datasets: [
                    {
                        label: 'Target',
                        data: [activeData.desa_target || 0, activeData.bpbl_target || 0],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: [activeData.desa_realisasi || 0, activeData.bpbl_realisasi || 0],
                        backgroundColor: '#00a2e8',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'ruptl') {
        // RUPTL subcategories comparison
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['JTM (Kms)', 'JTR (Kms)', 'Gardu (MVA)', 'KKP (Doc)', 'EBT (MW)'],
                datasets: [
                    {
                        label: 'Target',
                        data: [
                            activeData.jtm_target || 0, activeData.jtr_target || 0, 
                            activeData.gardu_target || 0, activeData.kkp_target || 0, 
                            activeData.ebt_target || 0
                        ],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: [
                            activeData.jtm_realisasi || 0, activeData.jtr_realisasi || 0, 
                            activeData.gardu_realisasi || 0, activeData.kkp_realisasi || 0, 
                            activeData.ebt_realisasi || 0
                        ],
                        backgroundColor: '#fcd116',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'layanan') {
        // Layanan subcategories comparison
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Resp Time (menit)', 'Neg Rating (%)', 'Penyulang (%)', 'Trx (Kali/k)', 'Trx (Rp/M)'],
                datasets: [
                    {
                        label: 'Target',
                        data: [
                            activeData.response_time_target || 0, activeData.feedback_rating_target || 0, 
                            activeData.gangguan_penyulang_target || 0, (activeData.trx_kali_target || 0)/1000, 
                            (activeData.trx_rupiah_target || 0)/1e9
                        ],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: [
                            activeData.response_time_realisasi || 0, activeData.feedback_rating_realisasi || 0, 
                            activeData.gangguan_penyulang_realisasi || 0, (activeData.trx_kali_realisasi || 0)/1000, 
                            (activeData.trx_rupiah_realisasi || 0)/1e9
                        ],
                        backgroundColor: '#00a2e8',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'percepatan') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pelanggan (k)', 'Daya (MVA)', 'Pendapatan (%)'],
                datasets: [
                    {
                        label: 'Target',
                        data: [
                            (activeData.pelanggan_target || 0)/1000, activeData.daya_target || 0, 
                            activeData.pendapatan_target || 0
                        ],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: [
                            (activeData.pelanggan_realisasi || 0)/1000, activeData.daya_realisasi || 0, 
                            activeData.pendapatan_realisasi || 0
                        ],
                        backgroundColor: '#10b981',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'cash_in') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Saldo (%)', 'Pelunasan (%)', 'Penghapusan (%)'],
                datasets: [
                    {
                        label: 'Target',
                        data: [activeData.saldo_target || 0, activeData.pelunasan_target || 0, activeData.penghapusan_target || 0],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: [activeData.saldo_realisasi || 0, activeData.pelunasan_realisasi || 0, activeData.penghapusan_realisasi || 0],
                        backgroundColor: '#00a2e8',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'anggaran') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Investasi (%)', 'ATTB (Milyar)', 'NAC (Milyar)'],
                datasets: [
                    {
                        label: 'Target',
                        data: [activeData.investasi_target || 0, (activeData.attb_target || 0)/1e9, (activeData.nac_target || 0)/1e9],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)',
                        borderRadius: 4
                    },
                    {
                        label: 'Realisasi',
                        data: [activeData.investasi_realisasi || 0, (activeData.attb_realisasi || 0)/1e9, (activeData.nac_realisasi || 0)/1e9],
                        backgroundColor: '#fcd116',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } else if (metric === 'kepatuhan') {
        // Radar layout GRC metrics
        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Compliance Rate', 'GCG Score', 'Maturity x20'],
                datasets: [
                    {
                        label: 'Target',
                        data: [activeData.compliance_target || 0, activeData.gcg_target || 0, (activeData.maturity_target || 0)*20],
                        borderColor: 'rgba(255, 255, 255, 0.4)',
                        backgroundColor: 'rgba(255, 255, 255, 0.05)',
                        fill: true
                    },
                    {
                        label: 'Realisasi',
                        data: [activeData.compliance_realisasi || 0, activeData.gcg_realisasi || 0, (activeData.maturity_realisasi || 0)*20],
                        borderColor: '#00a2e8',
                        backgroundColor: 'rgba(0, 162, 232, 0.15)',
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        angleLines: { color: 'rgba(255, 255, 255, 0.05)' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        pointLabels: { color: '#94a3b8' },
                        ticks: { backdropColor: 'transparent', color: '#94a3b8' }
                    }
                }
            }
        });
    }
</script>
@endsection
