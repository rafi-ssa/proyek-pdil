@extends('layout') <!-- ganti stok.layout jadi layout.blade.php -->

@section('content')

<div class="container mt-5">

    <!-- Alert sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header & tombol tambah -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Stok Bensin</h2>
        <a href="{{ route('stok.create') }}" class="btn btn-primary">+ Tambah Stok Baru</a>
    </div>

    <!-- Tabel stok bensin -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Jenis BBM</th>
                        <th>Total Stok (L)</th>
                        <th>Kapasitas Tangki (L)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stok as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->jenis_bbm }}</td>
                        <td>{{ $s->total_stok }}</td>
                        <td>{{ $s->kapasitas_tangki }}</td>

                        <!-- Status stok -->
                        <td>
                            @php
                                $persentase = $s->kapasitas_tangki > 0 ? ($s->total_stok / $s->kapasitas_tangki) * 100 : 0;
                            @endphp

                            @if($persentase >= 75)
                                <span class="badge bg-success">Aman</span>
                            @elseif($persentase >= 40)
                                <span class="badge bg-warning text-dark">Menurun</span>
                            @else
                                <span class="badge bg-danger">Hampir Habis</span>
                            @endif
                        </td>

                        <!-- Aksi edit & hapus -->
                        <td>
                            <a href="{{ route('stok.edit', $s->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('stok.destroy', $s->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
