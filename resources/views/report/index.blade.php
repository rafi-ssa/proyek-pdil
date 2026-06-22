@extends('layout')

@section('content')

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                📑 Laporan Monitoring SPBU
            </h2>

            <small class="text-muted">
                Ringkasan seluruh aktivitas stok BBM SPBU
            </small>

        </div>

        <a href="{{ route('report.pdf') }}"
            class="btn btn-danger shadow">

            🖨 Cetak PDF

        </a>

    </div>

    {{-- ===================== --}}
    {{-- CARD STATISTIK --}}
    {{-- ===================== --}}

    <div class="row g-4 mb-5">

        <div class="col-md-3">

            <div class="card border-0 shadow bg-primary text-white">

                <div class="card-body">

                    <h6>Total Jenis BBM</h6>

                    <h2 class="fw-bold">

                        {{ $totalJenis }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow bg-success text-white">

                <div class="card-body">

                    <h6>Total Stok</h6>

                    <h2 class="fw-bold">

                        {{ number_format($totalStok) }} L

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow bg-info text-white">

                <div class="card-body">

                    <h6>Total BBM Masuk</h6>

                    <h2 class="fw-bold">

                        {{ number_format($totalMasuk) }} L

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow bg-danger text-white">

                <div class="card-body">

                    <h6>Total BBM Keluar</h6>

                    <h2 class="fw-bold">

                        {{ number_format($totalKeluar) }} L

                    </h2>

                </div>

            </div>

        </div>

    </div>

    {{-- ===================== --}}
    {{-- GRAFIK --}}
    {{-- ===================== --}}

    <div class="row mb-5">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    📊 Grafik Total Stok BBM

                </div>

                <div class="card-body">

                    <canvas id="stokChart" height="120"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white">

                    🛢 Komposisi BBM

                </div>

                <div class="card-body">

                    <canvas id="pieChart"></canvas>

                </div>

            </div>

        </div>

    </div>

    {{-- ===================== --}}
    {{-- REPORT 1 --}}
    {{-- ===================== --}}

    <div class="card shadow mb-5">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                📋 Report Data Stok BBM

            </h5>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-secondary">

                    <tr>

                        <th>No</th>

                        <th>Jenis BBM</th>

                        <th>Total Stok</th>

                        <th>Kapasitas</th>

                        <th>Persentase</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($stok as $s)

                    @php

                    $persen = ($s->total_stok / $s->kapasitas_tangki) * 100;

                    @endphp

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $s->jenis_bbm }}</td>

                        <td>{{ number_format($s->total_stok) }} L</td>

                        <td>{{ number_format($s->kapasitas_tangki) }} L</td>

                        <td>

                            {{ number_format($persen,1) }}%

                        </td>

                        <td>

                            @if($persen>=75)

                            <span class="badge bg-success">

                                Aman

                            </span>

                            @elseif($persen>=40)

                            <span class="badge bg-warning text-dark">

                                Menurun

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Hampir Habis

                            </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    {{-- ===================== --}}
    {{-- REPORT 2 --}}
    {{-- ===================== --}}

    <div class="card shadow mb-5">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                📈 Report Log Masuk & Keluar BBM

            </h5>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>

                        <th>Tanggal</th>

                        <th>Jenis BBM</th>

                        <th>Tipe</th>

                        <th>Jumlah</th>

                        <th>Petugas</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($logs as $log)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $log->created_at->format('d M Y H:i') }}</td>

                        <td>{{ $log->stok->jenis_bbm ?? '-' }}</td>

                        <td>

                            @if($log->tipe=='masuk')

                            <span class="badge bg-success">

                                Masuk

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Keluar

                            </span>

                            @endif

                        </td>

                        <td>{{ number_format($log->jumlah) }} L</td>

                        <td>{{ $log->petugas }}</td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            Belum ada data log.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>





    {{-- ===================== --}}
    {{-- REPORT 3 --}}
    {{-- ===================== --}}

    <div class="card shadow mb-5">

        <div class="card-header bg-info text-white">

            <h5 class="mb-0">

                🚛 Report Jadwal Kedatangan Tanki

            </h5>

        </div>

        <div class="card-body">

            <table class="table table-hover table-bordered align-middle">

                <thead class="table-secondary">

                    <tr>

                        <th>No</th>

                        <th>Tanggal</th>

                        <th>Jenis BBM</th>

                        <th>Jumlah</th>

                        <th>Supir</th>

                        <th>Plat</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($jadwal as $j)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            {{ \Carbon\Carbon::parse($j->tanggal_kedatangan)->format('d M Y H:i') }}

                        </td>

                        <td>{{ $j->stok->jenis_bbm }}</td>

                        <td>{{ number_format($j->jumlah) }} L</td>

                        <td>{{ $j->supir }}</td>

                        <td>{{ $j->plat_truk }}</td>

                        <td>

                            @if($j->status=='belum datang')

                            <span class="badge bg-warning text-dark">

                                Belum Datang

                            </span>

                            @elseif($j->status=='dalam perjalanan')

                            <span class="badge bg-primary">

                                Dalam Perjalanan

                            </span>

                            @else

                            <span class="badge bg-success">

                                Sudah Datang

                            </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center">

                            Tidak ada jadwal.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>





    {{-- ===================== --}}
    {{-- REPORT 4 --}}
    {{-- ===================== --}}

    <div class="card shadow mb-5">

        <div class="card-header bg-danger text-white">

            <h5 class="mb-0">

                ⚠ Report Stok Menipis

            </h5>

        </div>

        <div class="card-body">

            <table class="table table-bordered align-middle">

                <thead class="table-danger">

                    <tr>

                        <th>No</th>

                        <th>Jenis BBM</th>

                        <th>Total Stok</th>

                        <th>Kapasitas</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($stokMenipis as $s)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $s->jenis_bbm }}</td>

                        <td>{{ number_format($s->total_stok) }} L</td>

                        <td>{{ number_format($s->kapasitas_tangki) }} L</td>

                        <td>

                            <span class="badge bg-danger">

                                Perlu Pengisian

                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center text-success fw-bold">

                            ✅ Semua stok masih dalam kondisi aman

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- ===================== --}}
    {{-- REPORT 5 --}}
    {{-- ===================== --}}

    <div class="card shadow mb-5">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                📊 Ringkasan Statistik SPBU

            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <table class="table table-bordered">

                        <tr>

                            <th>Total Jenis BBM</th>

                            <td>{{ $totalJenis }}</td>

                        </tr>

                        <tr>

                            <th>Total Stok</th>

                            <td>{{ number_format($totalStok) }} Liter</td>

                        </tr>

                        <tr>

                            <th>Total BBM Masuk</th>

                            <td>{{ number_format($totalMasuk) }} Liter</td>

                        </tr>

                        <tr>

                            <th>Total BBM Keluar</th>

                            <td>{{ number_format($totalKeluar) }} Liter</td>

                        </tr>

                        <tr>

                            <th>Jadwal Hari Ini</th>

                            <td>{{ $jadwalHariIni }}</td>

                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <h6 class="mb-3">

                        Persentase Pengisian Tangki

                    </h6>

                    @foreach($stok as $s)

                    @php

                    $persen = ($s->kapasitas_tangki > 0)
                    ? ($s->total_stok / $s->kapasitas_tangki) * 100
                    : 0;

                    @endphp

                    <div class="mb-3">

                        <strong>{{ $s->jenis_bbm }}</strong>

                        <div class="progress">

                            <div class="progress-bar
                                @if($persen>=75)
                                    bg-success
                                @elseif($persen>=40)
                                    bg-warning
                                @else
                                    bg-danger
                                @endif"

                                role="progressbar"

                                style="width: {{ $persen }}%">

                                {{ number_format($persen,1) }}%

                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</div>

{{-- ===================== --}}
{{-- CHART JS --}}
{{-- ===================== --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const labels = @json($labels);

        const data = @json($data);

        // ===========================
        // BAR CHART
        // ===========================

        const stokCanvas = document.getElementById('stokChart');

        if (stokCanvas) {

            new Chart(stokCanvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Stok (Liter)',
                        data: data,
                        backgroundColor: [
                            '#0d6efd',
                            '#198754',
                            '#ffc107',
                            '#dc3545',
                            '#6f42c1'
                        ],
                        borderColor: [
                            '#0d6efd',
                            '#198754',
                            '#ffc107',
                            '#dc3545',
                            '#6f42c1'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

        }

        // ===========================
        // PIE CHART
        // ===========================

        const pieCanvas = document.getElementById('pieChart');

        if (pieCanvas) {

            new Chart(pieCanvas, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: [
                            '#0d6efd',
                            '#198754',
                            '#ffc107',
                            '#dc3545',
                            '#6f42c1'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

        }

    });
</script>

@endsection