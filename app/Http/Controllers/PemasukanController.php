<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemasukanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pemasukan = Pemasukan::with('layanan')->latest()->paginate(10);
        
        return view('pemasukan.index', compact('pemasukan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $layanans = Layanan::all();
        return view('pemasukan.create', compact('layanans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_pelanggan' => 'required|string|max:255',
            'layanan' => 'required|array|min:1',
            'layanan.*' => 'required|exists:layanans,id',
            'koin' => 'required|array|min:1',
            'koin.*' => 'required|integer|min:1',
            'cuci_karyawan' => 'nullable|boolean',
            'lipat_pakaian' => 'nullable|boolean',
            'keterangan' => 'nullable|string',
        ], [
            'layanan.min' => 'Pilih minimal 1 layanan.',
        ]);

        DB::beginTransaction();
        try {
            $cuciKaryawan = $request->boolean('cuci_karyawan');
            $lipatPakaian = $request->boolean('lipat_pakaian');
            $addonFee = ($cuciKaryawan ? 10000 : 0) + ($lipatPakaian ? 10000 : 0);
            $total = $addonFee;

            $layananIds = $request->layanan;
            $koinList = $request->koin;

            if (count($layananIds) !== count($koinList)) {
                throw new \Exception('Jumlah layanan dan koin tidak cocok.');
            }

            foreach ($layananIds as $index => $layananId) {
                $layanan = Layanan::findOrFail($layananId);
                $koin = (int) $koinList[$index];
                $total += $layanan->harga_per_kg * $koin;
            }

            $pemasukan = Pemasukan::create([
                'tanggal' => $request->tanggal,
                'nama_pelanggan' => $request->nama_pelanggan,
                'total' => $total,
                'cuci_karyawan' => $cuciKaryawan,
                'lipat_pakaian' => $lipatPakaian,
                'keterangan' => $request->keterangan,
            ]);

            // Attach layanan
            foreach ($layananIds as $index => $layananId) {
                $pemasukan->layanan()->attach($layananId, [
                    'jumlah_koin' => (int) $koinList[$index]
                ]);
            }

            DB::commit();
            return redirect()->route('pemasukan.index')->with('success', 'Pemasukan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemasukan $pemasukan)
    {
        $pemasukan->load('layanan');
        return view('pemasukan.show', compact('pemasukan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemasukan $pemasukan)
    {
        $layanans = Layanan::all();
        $pemasukan->load('layanan');
        return view('pemasukan.edit', compact('pemasukan', 'layanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemasukan $pemasukan)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_pelanggan' => 'required|string|max:255',
            'layanan' => 'required|array|min:1',
            'layanan.*' => 'required|exists:layanans,id',
            'koin' => 'required|array|min:1',
            'koin.*' => 'required|integer|min:1',
            'cuci_karyawan' => 'nullable|boolean',
            'lipat_pakaian' => 'nullable|boolean',
            'keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $cuciKaryawan = $request->boolean('cuci_karyawan');
            $lipatPakaian = $request->boolean('lipat_pakaian');
            $addonFee = ($cuciKaryawan ? 10000 : 0) + ($lipatPakaian ? 10000 : 0);
            $total = $addonFee;

            $layananIds = $request->layanan;
            $koinList = $request->koin;

            if (count($layananIds) !== count($koinList)) {
                throw new \Exception('Jumlah layanan dan koin tidak cocok.');
            }

            foreach ($layananIds as $index => $layananId) {
                $layanan = Layanan::findOrFail($layananId);
                $koin = (int) $koinList[$index];
                $total += $layanan->harga_per_kg * $koin;
            }

            $pemasukan->update([
                'tanggal' => $request->tanggal,
                'nama_pelanggan' => $request->nama_pelanggan,
                'total' => $total,
                'cuci_karyawan' => $cuciKaryawan,
                'lipat_pakaian' => $lipatPakaian,
                'keterangan' => $request->keterangan,
            ]);

            // Sync layanan
            $syncData = [];
            foreach ($layananIds as $index => $layananId) {
                $syncData[$layananId] = ['jumlah_koin' => (int) $koinList[$index]];
            }
            $pemasukan->layanan()->sync($syncData);

            DB::commit();
            return redirect()->route('pemasukan.index')->with('success', 'Pemasukan berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemasukan $pemasukan)
    {
        $pemasukan->delete();
        return redirect()->route('pemasukan.index')->with('success', 'Pemasukan berhasil dihapus.');
    }
}

