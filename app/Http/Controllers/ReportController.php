<?php

namespace App\Http\Controllers;

use App\Models\StokBensin;
use App\Models\LogStok;
use App\Models\JadwalTanki;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $stok = StokBensin::all();

        $logs = LogStok::with('stok')
            ->latest()
            ->get();

        $jadwal = JadwalTanki::with('stok')
            ->orderBy('tanggal_kedatangan')
            ->get();

        $stokMenipis = StokBensin::whereRaw('(total_stok / kapasitas_tangki) < 0.4')->get();

        $totalJenis = StokBensin::count();

        $totalStok = StokBensin::sum('total_stok');

        $totalMasuk = LogStok::where('tipe', 'masuk')->sum('jumlah');

        $totalKeluar = LogStok::where('tipe', 'keluar')->sum('jumlah');

        $jadwalHariIni = JadwalTanki::whereDate('tanggal_kedatangan', today())->count();

        $labels = $stok->pluck('jenis_bbm')->values()->toArray();
        $data = $stok->pluck('total_stok')->values()->toArray();

        return view('report.index', compact(
            'stok',
            'logs',
            'jadwal',
            'stokMenipis',
            'totalJenis',
            'totalStok',
            'totalMasuk',
            'totalKeluar',
            'jadwalHariIni',
            'labels',
            'data'
        ));
    }

    public function pdf()
    {
        $stok = StokBensin::all();

        $logs = LogStok::with('stok')->latest()->get();

        $jadwal = JadwalTanki::with('stok')->get();

        $stokMenipis = StokBensin::whereRaw('(total_stok/kapasitas_tangki)<0.4')->get();

        $totalJenis = StokBensin::count();

        $totalStok = StokBensin::sum('total_stok');

        $totalMasuk = LogStok::where('tipe', 'masuk')->sum('jumlah');

        $totalKeluar = LogStok::where('tipe', 'keluar')->sum('jumlah');

        $jadwalHariIni = JadwalTanki::whereDate('tanggal_kedatangan', today())->count();

        $pdf = Pdf::loadView('report.pdf', compact(
            'stok',
            'logs',
            'jadwal',
            'stokMenipis',
            'totalJenis',
            'totalStok',
            'totalMasuk',
            'totalKeluar',
            'jadwalHariIni'
        ));

        return $pdf->download('Laporan_SPBU.pdf');
    }
}
