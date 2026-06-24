<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PerformanceData;

class KinerjaController extends Controller
{
    /**
     * Helper to get active session filters.
     */
    private function getFilters()
    {
        return [
            'year' => session('selected_year', 2025),
            'month' => session('selected_month', 6),
            'role' => session('selected_role', 'admin')
        ];
    }

    /**
     * Get list of all years that have data in the DB, plus a sensible default.
     */
    private function getAvailableYears()
    {
        return PerformanceData::select('year')
            ->distinct()
            ->orderBy('year')
            ->pluck('year')
            ->toArray();
    }

    /**
     * Get list of months (as integers) that have been entered for a given year.
     */
    private function getAvailableMonths($year)
    {
        return PerformanceData::where('year', $year)
            ->select('month')
            ->distinct()
            ->orderBy('month')
            ->pluck('month')
            ->toArray();
    }

    /**
     * Update active filters (Year, Month, Role) in session.
     */
    public function updateFilters(Request $request)
    {
        if ($request->has('year')) {
            $newYear = intval($request->year);
            session(['selected_year' => $newYear]);

            // Auto-reset month to first available month in this year
            $availableMonths = $this->getAvailableMonths($newYear);
            if (!empty($availableMonths) && !in_array(session('selected_month', 6), $availableMonths)) {
                session(['selected_month' => $availableMonths[0]]);
            }
        }
        if ($request->has('month')) {
            session(['selected_month' => intval($request->month)]);
        }
        if ($request->has('role')) {
            session(['selected_role' => $request->role]);
        }
        return redirect()->back();
    }

    /**
     * Add a new year (Admin only). Switches session to that year so data can be entered.
     */
    public function addYear(Request $request)
    {
        $filters = $this->getFilters();
        if ($filters['role'] !== 'admin') {
            return redirect()->back()->with('error', 'Hanya Admin yang dapat menambah tahun baru.');
        }

        $request->validate(['new_year' => 'required|integer|min:2000|max:2100']);
        $newYear = intval($request->new_year);

        // Check if year already exists
        $exists = PerformanceData::where('year', $newYear)->exists();
        if ($exists) {
            return redirect()->back()->with('error', "Tahun {$newYear} sudah ada dalam sistem.");
        }

        // Switch session to the new year, month 1
        session(['selected_year' => $newYear, 'selected_month' => 1]);

        return redirect()->route('detail', 'pemeliharaan')
            ->with('success', "Tahun {$newYear} berhasil ditambahkan! Silakan mulai memasukkan data bulan pertama.");
    }

    /**
     * Simulation of logging out (clears selected role).
     */
    public function logout()
    {
        session()->forget('selected_role');
        return redirect()->route('login.view');
    }

    /**
     * Render the custom entry/login gateway.
     */
    public function loginView()
    {
        return view('login');
    }

    /**
     * Set active role on login gateway.
     */
    public function login(Request $request)
    {
        $request->validate(['role' => 'required|in:admin,masyarakat']);
        session(['selected_role' => $request->role]);
        return redirect()->route('beranda');
    }

    /**
     * Render Halaman Beranda.
     */
    public function beranda()
    {
        if (!session()->has('selected_role')) {
            return redirect()->route('login.view');
        }
        $filters = $this->getFilters();
        $availableYears = $this->getAvailableYears();
        $availableMonths = $this->getAvailableMonths($filters['year']);

        // Auto-correct selected month if not available for this year
        if (!empty($availableMonths) && !in_array($filters['month'], $availableMonths)) {
            $lastMonth = end($availableMonths);
            session(['selected_month' => $lastMonth]);
            $filters['month'] = $lastMonth;
        }

        // Get metric records for the active month/year
        $activeData = PerformanceData::where('year', $filters['year'])
            ->where('month', $filters['month'])
            ->get()
            ->keyBy('metric');

        // Get all monthly data for the selected year — ONLY months with actual data
        $yearData = PerformanceData::where('year', $filters['year'])
            ->orderBy('month')
            ->get()
            ->groupBy('month');

        // --- Cumulative Total Customers across ALL years and ALL months in DB ---
        $BASE_CUSTOMERS = 1500000;
        $allPercepatan = PerformanceData::where('metric', 'percepatan')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $totalAllCustomers = $BASE_CUSTOMERS;
        foreach ($allPercepatan as $rec) {
            $totalAllCustomers += $rec->data['pelanggan_realisasi'] ?? 0;
        }

        return view('beranda', compact('filters', 'activeData', 'yearData', 'availableYears', 'availableMonths', 'totalAllCustomers'));
    }

    /**
     * Render Halaman Dashboard (Trend mini sparkline).
     */
    public function dashboard()
    {
        if (!session()->has('selected_role')) {
            return redirect()->route('login.view');
        }
        $filters = $this->getFilters();
        $availableYears = $this->getAvailableYears();
        $availableMonths = $this->getAvailableMonths($filters['year']);

        // Auto-correct selected month
        if (!empty($availableMonths) && !in_array($filters['month'], $availableMonths)) {
            $lastMonth = end($availableMonths);
            session(['selected_month' => $lastMonth]);
            $filters['month'] = $lastMonth;
        }

        $activeData = PerformanceData::where('year', $filters['year'])
            ->where('month', $filters['month'])
            ->get()
            ->keyBy('metric');

        // Fetch ONLY months with data for mini charts
        $yearData = PerformanceData::where('year', $filters['year'])
            ->orderBy('month')
            ->get()
            ->groupBy('metric');

        return view('dashboard', compact('filters', 'activeData', 'yearData', 'availableYears', 'availableMonths'));
    }

    /**
     * Render Halaman Detail Kinerja.
     */
    public function detail($metric)
    {
        if (!session()->has('selected_role')) {
            return redirect()->route('login.view');
        }
        $filters = $this->getFilters();
        $availableYears = $this->getAvailableYears();
        $availableMonths = $this->getAvailableMonths($filters['year']);

        // Auto-correct selected month
        if (!empty($availableMonths) && !in_array($filters['month'], $availableMonths)) {
            $lastMonth = end($availableMonths);
            session(['selected_month' => $lastMonth]);
            $filters['month'] = $lastMonth;
        }

        // Get target/realisasi for active month
        $activeMetric = PerformanceData::where('year', $filters['year'])
            ->where('month', $filters['month'])
            ->where('metric', $metric)
            ->first();

        // Get ONLY months with data for the chart
        $yearMetric = PerformanceData::where('year', $filters['year'])
            ->where('metric', $metric)
            ->orderBy('month')
            ->get();

        return view('detail', compact('filters', 'metric', 'activeMetric', 'yearMetric', 'availableYears', 'availableMonths'));
    }

    /**
     * Update target & realisasi for a metric (Admin only).
     */
    public function updateKinerja(Request $request, $metric)
    {
        $filters = $this->getFilters();
        if ($filters['role'] !== 'admin') {
            return redirect()->back()->with('error', 'Masyarakat tidak diizinkan mengubah data.');
        }

        $payload = $request->except('_token');

        // Clean input values and parse to numeric types
        foreach ($payload as $key => $val) {
            if (is_numeric($val)) {
                $payload[$key] = (strpos($val, '.') !== false) ? floatval($val) : intval($val);
            }
        }

        PerformanceData::updateOrCreate(
            ['year' => $filters['year'], 'month' => $filters['month'], 'metric' => $metric],
            ['data' => $payload]
        );

        return redirect()->back()->with('success', 'Data Kinerja ' . strtoupper($metric) . ' berhasil diperbarui!');
    }
}
