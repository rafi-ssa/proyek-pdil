@extends('layout')

@section('content')
<div class="container mt-4 animate__animated animate__fadeIn">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-success text-white fw-bold">
            🚚 Tambah Jadwal Kedatangan Truk Tangki
        </div>

        <div class="card-body p-4">
            <form action="{{ route('jadwal-tanki.store') }}" method="POST">
                @csrf

                {{-- Jenis BBM --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis BBM</label>
                    <select name="stok_bensin_id" class="form-select" required>
                        <option value="">-- Pilih Jenis BBM --</option>
                        @foreach($stok as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->jenis_bbm }} (Stok: {{ $s->total_stok }} L)
                            </option>
                        @endforeach
                    </select>
                    @error('stok_bensin_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal dan Waktu Kedatangan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal & Waktu Kedatangan</label>
                    <input type="datetime-local" name="tanggal_kedatangan" class="form-control" required>
                    @error('tanggal_kedatangan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jumlah Liter --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Muatan Truk (Liter)</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                    @error('jumlah')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Supir --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Supir</label>
                    <input type="text" name="supir" class="form-control" placeholder="Masukkan nama supir" required>
                    @error('supir')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Plat Truk --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Plat Truk</label>
                    <input type="text" name="plat_truk" class="form-control" placeholder="Masukkan plat truk" required> {{-- ✅ diganti dari plat -> plat_truk --}}
                    @error('plat_truk')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Kedatangan</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="belum datang">Belum Datang</option>
                        <option value="dalam perjalanan">Dalam Perjalanan</option>
                        <option value="sudah datang">Sudah Datang</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('jadwal-tanki.index') }}" class="btn btn-secondary px-4">
                        ⬅️ Kembali
                    </a>
                    <button type="submit" id="btnSubmit" class="btn btn-success px-4 fw-semibold shadow-sm">
                        💾 Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Animasi masuk --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

{{-- JS buat ganti warna tombol otomatis --}}
<script>
document.getElementById('status').addEventListener('change', function() {
    const btn = document.getElementById('btnSubmit');
    btn.classList.remove('btn-success', 'btn-info', 'btn-warning');

    if (this.value === 'belum datang') btn.classList.add('btn-warning');
    else if (this.value === 'dalam perjalanan') btn.classList.add('btn-info');
    else if (this.value === 'sudah datang') btn.classList.add('btn-success');
});
</script>
@endsection
