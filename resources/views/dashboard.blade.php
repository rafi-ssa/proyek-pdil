@extends('layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Dashboard Stok Bensin</h1>

    <!-- Total Stok -->
    <div class="card text-white bg-primary mb-4" style="max-width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">Total Stok</h5>
            <p class="card-text fs-2">{{ $totalStok }} L</p>
        </div>
    </div>

    <!-- Chart Stok per Jenis BBM -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            Stok Per Jenis BBM
        </div>
        <div class="card-body">
            <canvas id="stokChart" height="100"></canvas>
        </div>
    </div>

    <!-- Tabel Data Stok -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Data Stok Bensin
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Jenis BBM</th>
                        <th>Total Stok (L)</th>
                        <th>Kapasitas Tangki (L)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokBensin as $stok)
                    <tr>
                        <td>{{ $stok->id }}</td>
                        <td>{{ $stok->jenis_bbm }}</td>
                        <td>{{ $stok->total_stok }}</td>
                        <td>{{ $stok->kapasitas_tangki }}</td>
                        <td>
                            @php
                                $persentase = $stok->kapasitas_tangki > 0 ? ($stok->total_stok / $stok->kapasitas_tangki) * 100 : 0;
                            @endphp
                            @if($persentase >= 75)
                                <span class="badge bg-success">Aman</span>
                            @elseif($persentase >= 40)
                                <span class="badge bg-warning text-dark">Menurun</span>
                            @else
                                <span class="badge bg-danger">Hampir Habis</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Jadwal Kedatangan Truk Tangki -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            Jadwal Kedatangan Truk Tangki
        </div>
        <div class="card-body">
            @if($jadwalTruk->isEmpty())
                <p class="text-muted">Belum ada jadwal kedatangan truk tangki.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Supir</th>
                            <th>Plat Truk</th>
                            <th>Tanggal Kedatangan</th>
                            <th>Jenis BBM</th>
                            <th>Jumlah (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalTruk as $index => $truk)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $truk->supir ?? '-' }}</td>
                            <td>{{ $truk->plat_truk ?? '-' }}</td> <!-- ✅ ini fix-nya -->
                            <td>{{ \Carbon\Carbon::parse($truk->tanggal_kedatangan)->format('d M Y H:i') }}</td>
                            <td>{{ $truk->stok->jenis_bbm ?? '-' }}</td>
                            <td>{{ $truk->jumlah ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('stokChart').getContext('2d');
    const stokChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Jumlah Stok (L)',
                data: @json($data),
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
