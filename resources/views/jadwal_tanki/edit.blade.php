@extends('layout')

@section('content')
<div class="container mt-4 animate__animated animate__fadeIn">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-dark fw-bold">
            ✏️ Edit Jadwal Truk Tangki
        </div>

        <div class="card-body p-4">
            <form action="{{ route('jadwal-tanki.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Jenis BBM --}}
                <div class="mb-3">
                    <label for="stok_bensin_id" class="form-label fw-semibold">Jenis BBM</label>
                    <select name="stok_bensin_id" id="stok_bensin_id" class="form-select" required>
                        <option value="" disabled>-- Pilih Jenis BBM --</option>
                        @foreach($stok as $s)
                            <option value="{{ $s->id }}" {{ $jadwal->stok_bensin_id == $s->id ? 'selected' : '' }}>
                                {{ $s->jenis_bbm }}
                            </option>
                        @endforeach
                    </select>
                    @error('stok_bensin_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Kedatangan --}}
                <div class="mb-3">
                    <label for="tanggal_kedatangan" class="form-label fw-semibold">Tanggal & Waktu Kedatangan</label>
                    <input type="datetime-local" 
                        name="tanggal_kedatangan" 
                        id="tanggal_kedatangan" 
                        class="form-control" 
                        value="{{ \Carbon\Carbon::parse($jadwal->tanggal_kedatangan)->format('Y-m-d\TH:i') }}" 
                        required>
                    @error('tanggal_kedatangan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jumlah Bensin --}}
                <div class="mb-3">
                    <label for="jumlah" class="form-label fw-semibold">Jumlah (Liter)</label>
                    <input type="number" 
                        name="jumlah" 
                        id="jumlah" 
                        class="form-control" 
                        value="{{ $jadwal->jumlah }}" 
                        min="1"
                        required>
                    @error('jumlah')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Supir --}}
                <div class="mb-3">
                    <label for="supir" class="form-label fw-semibold">Nama Supir</label>
                    <input type="text" 
                        name="supir" 
                        id="supir" 
                        class="form-control" 
                        placeholder="Masukkan nama supir"
                        value="{{ $jadwal->supir }}"
                        required>
                    @error('supir')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Plat Truk (FIXED) --}}
                <div class="mb-3">
                    <label for="plat_truk" class="form-label fw-semibold">Plat Truk</label>
                    <input type="text" 
                        name="plat_truk" 
                        id="plat_truk" 
                        class="form-control" 
                        placeholder="Masukkan plat truk"
                        value="{{ $jadwal->plat_truk }}"
                        required>
                    @error('plat_truk')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status Kedatangan</label>
                    <select name="status" id="status" class="form-select">
                        <option value="belum datang" {{ $jadwal->status == 'belum datang' ? 'selected' : '' }}>Belum Datang</option>
                        <option value="dalam perjalanan" {{ $jadwal->status == 'dalam perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                        <option value="sudah datang" {{ $jadwal->status == 'sudah datang' ? 'selected' : '' }}>Sudah Datang</option>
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
                    <button type="submit" id="btnSubmit" class="btn btn-warning text-dark px-4 fw-semibold shadow-sm hover-glow">
                        💾 Update Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Animasi + Style --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
.hover-glow:hover {
    box-shadow: 0 0 12px rgba(255, 255, 0, 0.6);
    transform: translateY(-2px);
    transition: all 0.3s ease;
}
</style>

<script>
document.getElementById('status').addEventListener('change', function() {
    const btn = document.getElementById('btnSubmit');
    btn.classList.remove('btn-success', 'btn-info', 'btn-warning', 'text-dark');

    if (this.value === 'belum datang') btn.classList.add('btn-warning', 'text-dark');
    else if (this.value === 'dalam perjalanan') btn.classList.add('btn-info');
    else if (this.value === 'sudah datang') btn.classList.add('btn-success');
});
</script>
@endsection
