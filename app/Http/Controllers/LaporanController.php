<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->date('start_date') ?? now()->subDays(30);
        $endDate = $request->date('end_date') ?? now();
        $days = $endDate->diffInDays($startDate) + 1;

$pemasukanLaporan = \App\Models\Pemasukan::whereBetween('tanggal', [$startDate, $endDate])->get();

        $pengeluaranLaporan = \App\Models\Pengeluaran::whereBetween('tanggal', [$startDate, $endDate])->get();

        $totalPemasukan = $pemasukanLaporan->sum('total');
        $totalPengeluaran = $pengeluaranLaporan->sum('jumlah');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        return view('laporan', compact(
            'pemasukanLaporan',
            'pengeluaranLaporan',
            'totalPemasukan',
            'totalPengeluaran',
            'labaBersih',
            'startDate',
            'endDate',
            'days'
        ));
    }
}
