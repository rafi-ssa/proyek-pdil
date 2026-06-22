<?php

namespace App\Http\Controllers;

use App\Models\JadwalTanki;
use App\Models\StokBensin;
use Illuminate\Http\Request;

class JadwalTankiController extends Controller
{
    /**
     * 🧾 Tampilkan semua jadwal kedatangan truk tangki
     */
    public function index()
    {
        $jadwal = JadwalTanki::with('stok')
            ->orderBy('tanggal_kedatangan', 'asc')
            ->get();

        return view('jadwal_tanki.index', compact('jadwal'));
    }

    /**
     * 🆕 Form tambah jadwal baru
     */
    public function create()
    {
        $stok = StokBensin::all();
        return view('jadwal_tanki.create', compact('stok'));
    }

    /**
     * 💾 Simpan jadwal baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'stok_bensin_id' => 'required|exists:stok_bensin,id',
            'tanggal_kedatangan' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'supir' => 'required|string|max:255',
            'plat_truk' => 'required|string|max:20', // ✅ perbaikan disini
            'status' => 'required|in:belum datang,dalam perjalanan,sudah datang',
        ]);

        JadwalTanki::create([
            'stok_bensin_id' => $request->stok_bensin_id,
            'tanggal_kedatangan' => $request->tanggal_kedatangan,
            'jumlah' => $request->jumlah,
            'supir' => $request->supir,
            'plat_truk' => $request->plat_truk, // ✅ disesuaikan dengan nama kolom di DB
            'status' => $request->status,
        ]);

        return redirect()
            ->route('jadwal-tanki.index')
            ->with('success', '✅ Jadwal kedatangan berhasil ditambahkan.');
    }

    /**
     * ✏️ Form edit jadwal
     */
    public function edit($id)
    {
        $jadwal = JadwalTanki::findOrFail($id);
        $stok = StokBensin::all();
        return view('jadwal_tanki.edit', compact('jadwal', 'stok'));
    }

    /**
     * 🔄 Update data jadwal
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'stok_bensin_id' => 'required|exists:stok_bensin,id',
            'tanggal_kedatangan' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'supir' => 'required|string|max:255',
            'plat_truk' => 'required|string|max:20', // ✅ fix disini juga
            'status' => 'required|in:belum datang,dalam perjalanan,sudah datang',
        ]);

        $jadwal = JadwalTanki::findOrFail($id);
        $jadwal->update([
            'stok_bensin_id' => $request->stok_bensin_id,
            'tanggal_kedatangan' => $request->tanggal_kedatangan,
            'jumlah' => $request->jumlah,
            'supir' => $request->supir,
            'plat_truk' => $request->plat_truk, // ✅ konsisten dengan kolom di DB
            'status' => $request->status,
        ]);

        return redirect()
            ->route('jadwal-tanki.index')
            ->with('success', '✅ Data jadwal berhasil diperbarui.');
    }

    /**
     * 🗑️ Hapus jadwal
     */
    public function destroy($id)
    {
        $jadwal = JadwalTanki::findOrFail($id);
        $jadwal->delete();

        return redirect()
            ->route('jadwal-tanki.index')
            ->with('success', '🗑️ Jadwal berhasil dihapus.');
    }
}
