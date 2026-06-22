<?php

namespace App\Http\Controllers;

use App\Models\StokBensin;
use App\Models\LogStok;
use App\Models\JadwalTanki;
use Illuminate\Http\Request;

class StokBensinController extends Controller
{
    public function index()
    {
        $stok = StokBensin::all();
        return view('stok.index', compact('stok'));
    }

    public function create()
    {
        return view('stok.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_bbm' => 'required',
            'total_stok' => 'required|numeric|min:0',
            'kapasitas_tangki' => 'required|numeric|min:0',
        ]);

        if ($request->total_stok > $request->kapasitas_tangki) {
            return back()->withErrors([
                'total_stok' => 'Total stok tidak boleh melebihi kapasitas tangki.'
            ])->withInput();
        }

        StokBensin::create([
            'jenis_bbm' => $request->jenis_bbm,
            'total_stok' => $request->total_stok,
            'kapasitas_tangki' => $request->kapasitas_tangki,
        ]);

        return redirect()->route('stok.index')->with('success', 'Data stok berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $stok = StokBensin::findOrFail($id);
        return view('stok.edit', compact('stok'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_bbm' => 'required',
            'total_stok' => 'required|numeric|min:0',
            'kapasitas_tangki' => 'required|numeric|min:0',
        ]);

        if ($request->total_stok > $request->kapasitas_tangki) {
            return back()->withErrors([
                'total_stok' => 'Total stok tidak boleh melebihi kapasitas tangki.'
            ])->withInput();
        }

        StokBensin::findOrFail($id)->update([
            'jenis_bbm' => $request->jenis_bbm,
            'total_stok' => $request->total_stok,
            'kapasitas_tangki' => $request->kapasitas_tangki,
        ]);

        return redirect()->route('stok.index')->with('success', 'Data stok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        StokBensin::findOrFail($id)->delete();
        return redirect()->route('stok.index')->with('success', 'Data stok berhasil dihapus.');
    }

    public function dashboard()
    {
        $stokBensin = StokBensin::all();
        $totalStok = $stokBensin->sum('total_stok');

        $labels = $stokBensin->pluck('jenis_bbm');
        $data = $stokBensin->pluck('total_stok');

        $logs = LogStok::where('created_at', '>=', now()->subDays(7))->get();
        $labelsLog = $logs->pluck('created_at')->map(fn($d) => $d->format('d M'));

        $masuk = $logs->where('tipe', 'masuk')->pluck('jumlah');
        $keluar = $logs->where('tipe', 'keluar')->pluck('jumlah');

        // ✅ Tambahan: Data Jadwal Tanki
        $jadwalTruk = JadwalTanki::with('stok')
            ->orderBy('tanggal_kedatangan', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stokBensin',
            'totalStok',
            'labels',
            'data',
            'labelsLog',
            'masuk',
            'keluar',
            'jadwalTruk'
        ));
    }
}
