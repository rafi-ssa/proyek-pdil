@extends('layout')

@section('content')
<div class="container mt-4 animate__animated animate__fadeIn">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">
            🚛 <span class="text-gradient">Jadwal Kedatangan Truk Tangki</span>
        </h2>
        <a href="{{ route('jadwal-tanki.create') }}" 
           class="btn btn-success shadow-lg px-4 py-2 rounded-3 fw-semibold hover-glow">
            + Tambah Jadwal
        </a>
    </div>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown shadow-sm" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
    <form method="GET" class="mb-4 animate__animated animate__fadeInUp">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <select name="status" class="form-select shadow-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <option value="belum datang" {{ request('status') == 'belum datang' ? 'selected' : '' }}>Belum Datang</option>
                    <option value="dalam perjalanan" {{ request('status') == 'dalam perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                    <option value="sudah datang" {{ request('status') == 'sudah datang' ? 'selected' : '' }}>Sudah Datang</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control shadow-sm"
                    placeholder="🔍 Cari jenis BBM..." />
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 hover-glow">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('jadwal-tanki.index') }}" class="btn btn-secondary w-100 hover-glow">Reset</a>
            </div>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive animate__animated animate__fadeInUpBig">
        <table class="table table-bordered align-middle table-hover shadow-sm rounded-4 overflow-hidden">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Tanggal Kedatangan</th>
                    <th>Jenis BBM</th>
                    <th>Jumlah (Liter)</th>
                    <th>Supir</th>
                    <th>Plat Truk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    use Carbon\Carbon;
                    $now = Carbon::now();
                @endphp

                @forelse($jadwal as $j)
                    @php
                        $tanggal = Carbon::parse($j->tanggal_kedatangan);
                        $isLate = $j->status != 'sudah datang' && $tanggal->lt($now);
                        $badgeColor = match ($j->status) {
                            'belum datang' => 'warning text-dark',
                            'dalam perjalanan' => 'info text-dark',
                            'sudah datang' => 'success',
                            default => 'secondary',
                        };
                    @endphp

                    <tr class="align-middle {{ $isLate ? 'table-danger animate__animated animate__pulse' : '' }} hover-row">
                        <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                        <td>{{ $tanggal->format('d M Y H:i') }}</td>
                        <td>{{ $j->stok->jenis_bbm ?? '-' }}</td>
                        <td class="text-end">{{ number_format($j->jumlah) }}</td>
                        <td>{{ $j->supir }}</td>
                        <td>{{ $j->plat_truk }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $badgeColor }} px-3 py-2 rounded-pill shadow-sm">
                                {{ ucfirst($j->status) }}
                            </span>
                            @if ($isLate)
                                <span class="badge bg-danger px-2 py-1 ms-1">⏰ Terlambat</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('jadwal-tanki.edit', $j->id) }}" 
                               class="btn btn-warning btn-sm rounded-3 shadow-sm hover-glow">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('jadwal-tanki.destroy', $j->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm rounded-3 shadow-sm hover-glow"
                                    onclick="return confirm('Yakin ingin hapus jadwal ini?')">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            🚫 <em>Belum ada jadwal kedatangan truk tangki.</em>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Animate.css + Custom CSS Glow --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
.text-gradient {
    background: linear-gradient(90deg, #0072ff, #00c6ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.hover-row:hover {
    background-color: #f0f9ff !important;
    transition: all 0.3s ease;
}
.hover-glow:hover {
    box-shadow: 0 0 12px rgba(0, 255, 170, 0.6);
    transform: translateY(-2px);
    transition: all 0.3s ease;
}
.btn {
    transition: all 0.25s ease;
}
.table {
    border-radius: 12px;
    overflow: hidden;
}
</style>
@endsection
