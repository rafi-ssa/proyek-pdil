@extends('layout')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">Edit Data Stok</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('stok.update', $stok->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Jenis BBM</label>
                <input type="text" name="jenis_bbm" class="form-control" value="{{ $stok->jenis_bbm }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Stok (Liter)</label>
                <input type="number" name="total_stok" class="form-control" value="{{ $stok->total_stok }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas Tangki</label>
                <input type="number" name="kapasitas_tangki" class="form-control" value="{{ $stok->kapasitas_tangki }}" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('stok.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

@endsection
