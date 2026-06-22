<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogStok;
use App\Models\StokBensin;

class LogStokController extends Controller
{
    // Menampilkan seluruh log stok
    public function index()
    {
        $logs = LogStok::with('stok')->latest()->get();
        return view('log-stok.index', compact('logs'));
    }

    // Tambah stok (BBM masuk)
    public function tambahStok(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $stok = StokBensin::findOrFail($id);
        $stok->update(['jumlah' => $stok->jumlah + $request->jumlah]);

        LogStok::create([
            'stok_bensin_id' => $stok->id,
            'tipe' => 'masuk',
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan ?? 'Penambahan stok manual',
        ]);

        return redirect()->route('stok.index')->with('success', '✅ Stok berhasil ditambah!');
    }

    // Kurangi stok (BBM keluar)
    public function kurangStok(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $stok = StokBensin::findOrFail($id);

        if ($stok->jumlah < $request->jumlah) {
            return back()->with('error', '❌ Jumlah pengurangan melebihi stok yang tersedia!');
        }

        $stok->update(['jumlah' => $stok->jumlah - $request->jumlah]);

        LogStok::create([
            'stok_bensin_id' => $stok->id,
            'tipe' => 'keluar',
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan ?? 'Pengeluaran stok manual',
        ]);

        return redirect()->route('stok.index')->with('success', '✅ Stok berhasil dikurangi!');
    }
}
