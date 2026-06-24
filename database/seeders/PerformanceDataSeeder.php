<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PerformanceData;

class PerformanceDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $years = [2024, 2025, 2026];

        foreach ($years as $year) {
            for ($month = 1; $month <= 12; $month++) {
                // Generate deterministic but realistic variation factor
                $factor = 1 + sin($month + ($year - 2024) * 12) * 0.1;

                $metrics = [
                    'pemeliharaan' => [
                        'target' => 95,
                        'realisasi' => round((92 + rand(0, 60)/10) * $factor * 10) / 10
                    ],
                    'penjualan' => [
                        'target' => round(150000000000 * $factor),
                        'realisasi' => round(155000000000 * $factor * (0.95 + rand(0, 100)/1000))
                    ],
                    'susut' => [
                        'target' => 6.2,
                        'realisasi' => round((6.4 - rand(0, 60)/100) * 100) / 100
                    ],
                    'listrik_desa' => [
                        'desa_target' => 85,
                        'desa_realisasi' => round((82 + rand(0, 100)/10) * 10) / 10,
                        'bpbl_target' => 90,
                        'bpbl_realisasi' => round((88 + rand(0, 80)/10) * 10) / 10
                    ],
                    'saidi' => [
                        'target' => 80,
                        'realisasi' => round((85 - rand(0, 150)/10) * $factor * 10) / 10
                    ],
                    'saifi' => [
                        'target' => 2.1,
                        'realisasi' => round((2.3 - rand(0, 50)/100) * 10) / 10
                    ],
                    'ruptl' => [
                        'jtm_target' => round(45 * $factor),
                        'jtm_realisasi' => round(42 * $factor * (0.9 + rand(0, 200)/1000)),
                        'jtr_target' => round(80 * $factor),
                        'jtr_realisasi' => round(85 * $factor * (0.9 + rand(0, 200)/1000)),
                        'gardu_target' => round(15 * $factor),
                        'gardu_realisasi' => round(14 * $factor * (0.9 + rand(0, 200)/1000)),
                        'kkp_target' => round(3 * $factor),
                        'kkp_realisasi' => round(2 + rand(0, 200)/100),
                        'ebt_target' => round(12 * $factor),
                        'ebt_realisasi' => round(10 * $factor * (0.95 + rand(0, 150)/1000))
                    ],
                    'layanan' => [
                        'response_time_target' => 45,
                        'response_time_realisasi' => round((48 - rand(0, 80)/10) * 10) / 10,
                        'feedback_rating_target' => 95,
                        'feedback_rating_realisasi' => round((93 + rand(0, 50)/10) * 10) / 10,
                        'gangguan_penyulang_target' => 10,
                        'gangguan_penyulang_realisasi' => round((8 + rand(0, 40)/10) * 10) / 10,
                        'trx_kali_target' => round(250000 * $factor),
                        'trx_kali_realisasi' => round(260000 * $factor * (0.9 + rand(0, 200)/1000)),
                        'trx_rupiah_target' => round(50000000000 * $factor),
                        'trx_rupiah_realisasi' => round(52000000000 * $factor * (0.9 + rand(0, 200)/1000))
                    ],
                    'percepatan' => [
                        'pelanggan_target' => round(12000 * $factor),
                        'pelanggan_realisasi' => round(12500 * $factor * (0.95 + rand(0, 100)/1000)),
                        'daya_target' => round(25 * $factor),
                        'daya_realisasi' => round(27 * $factor * (0.9 + rand(0, 200)/1000)),
                        'pendapatan_target' => 95,
                        'pendapatan_realisasi' => round((93 + rand(0, 50)/10) * 10) / 10
                    ],
                    'cash_in' => [
                        'saldo_target' => 90,
                        'saldo_realisasi' => round((88 + rand(0, 60)/10) * 10) / 10,
                        'pelunasan_target' => 85,
                        'pelunasan_realisasi' => round((83 + rand(0, 70)/10) * 10) / 10,
                        'penghapusan_target' => 95,
                        'penghapusan_realisasi' => round((92 + rand(0, 60)/10) * 10) / 10
                    ],
                    'anggaran' => [
                        'investasi_target' => 90,
                        'investasi_realisasi' => round((87 + rand(0, 80)/10) * 10) / 10,
                        'attb_target' => round(1200000000 * $factor),
                        'attb_realisasi' => round(1150000000 * $factor * (0.9 + rand(0, 200)/1000)),
                        'nac_target' => round(800000000 * $factor),
                        'nac_realisasi' => round(750000000 * $factor * (0.9 + rand(0, 200)/1000))
                    ],
                    'p2tl' => [
                        'target' => round(4500000 * $factor),
                        'realisasi' => round(4700000 * $factor * (0.95 + rand(0, 100)/1000))
                    ],
                    'eam' => [
                        'target' => round(1500000 * $factor),
                        'realisasi' => round(1550000 * $factor * (0.95 + rand(0, 100)/1000))
                    ],
                    'kepatuhan' => [
                        'compliance_target' => 100,
                        'compliance_realisasi' => 100,
                        'gcg_target' => 90,
                        'gcg_realisasi' => round((88 + rand(0, 50)/10) * 10) / 10,
                        'maturity_target' => 4.0,
                        'maturity_realisasi' => round((3.8 + rand(0, 40)/100) * 10) / 10
                    ]
                ];

                foreach ($metrics as $metric => $data) {
                    PerformanceData::updateOrCreate(
                        ['year' => $year, 'month' => $month, 'metric' => $metric],
                        ['data' => $data]
                    );
                }
            }
        }
    }
}
