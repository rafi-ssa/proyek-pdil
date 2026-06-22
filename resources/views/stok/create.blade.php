@extends('layout')

@section('content')

<div class="card shadow-sm">
    <div class="card-header text-white bg-primary">
        <h4 class="mb-0">Tambah Stok Bensin</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stok.store') }}" method="POST" id="formStok">
            @csrf

            <div class="mb-3">
                <label class="form-label">Jenis BBM</label>
                <select name="jenis_bbm" class="form-control" required>
                    <option value="">-- Pilih Jenis BBM --</option>
                    <option value="Pertalite">Pertalite</option>
                    <option value="Pertamax">Pertamax</option>
                    <option value="Pertamax Turbo">Pertamax Turbo</option>
                    <option value="Solar">Solar</option>
                    <option value="Dexlite">Dexlite</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Stok (Liter)</label>
                <input type="number" name="total_stok" class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas Tangki (Liter)</label>
                <input type="number" name="kapasitas_tangki" class="form-control" min="0" required>
            </div>

            <!-- Tambahan: Nama Truk / Nomor Polisi -->
            <div class="mb-3">
                <label class="form-label">Nama Truk / Nomor Polisi</label>
                <input type="text" name="truk" class="form-control" placeholder="Contoh: B 9123 XYZ">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('stok.index') }}" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

<script>
document.getElementById('formStok').addEventListener('submit', function(e){
    let stok = parseInt(document.querySelector('[name="total_stok"]').value);
    let kapasitas = parseInt(document.querySelector('[name="kapasitas_tangki"]').value);

    if(stok > kapasitas){
        alert("Total stok tidak boleh lebih besar dari kapasitas tangki!");
        e.preventDefault();
    }
});
</script>

@endsection
