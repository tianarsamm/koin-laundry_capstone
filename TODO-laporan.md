# Laporan Total Lun as Only

## Plan:
- Information Gathered: LaporanController index() sums all pemasukan total, but need only 'lunas' status. Update when status changes? Controller already sums filtered.
- Plan: Edit LaporanController::index() to $pemasukanLaporan = Pemasukan::where('status_bayar', 'lunas')->whereBetween...
  $totalPemasukan = $pemasukanLaporan->sum('total'); already correct.
- Dependent: None (already dynamic, update status_bayar in pemasukan update/create handles it).
- Followup: Test /laporan

Confirm plan?
