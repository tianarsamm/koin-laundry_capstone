<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $pemasukanToday = \App\Models\Pemasukan::totalToday();
        $pengeluaranToday = \App\Models\Pengeluaran::totalToday();
        $labaToday = $pemasukanToday - $pengeluaranToday;

        $pemasukanMonth = \App\Models\Pemasukan::totalThisMonth();
        $pengeluaranMonth = \App\Models\Pengeluaran::totalThisMonth();
        $labaMonth = $pemasukanMonth - $pengeluaranMonth;

        $year = now()->year;
        $month = now()->month;
        $days = range(1, now()->daysInMonth);

        $dailyPemasukan = [];
        $dailyPengeluaran = [];
        foreach ($days as $day) {
            $dailyPemasukan[] = \App\Models\Pemasukan::whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->whereDay('tanggal', $day)
                ->sum('total');
            $dailyPengeluaran[] = \App\Models\Pengeluaran::whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->whereDay('tanggal', $day)
                ->sum('jumlah');
        }

        $recentPemasukan = \App\Models\Pemasukan::latest()->limit(5)->get();
        $recentPengeluaran = \App\Models\Pengeluaran::latest()->limit(5)->get();

        return view('dashboard', compact(
            'pemasukanToday', 'pengeluaranToday', 'labaToday',
            'pemasukanMonth', 'pengeluaranMonth', 'labaMonth',
            'recentPemasukan', 'recentPengeluaran',
            'days', 'dailyPemasukan', 'dailyPengeluaran'
        ));
    }
}

