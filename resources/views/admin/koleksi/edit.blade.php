@extends('layouts.admin')

@section('title', 'Edit Koleksi Museum')
@section('page-title', 'Edit Data Koleksi Museum')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Form Edit Koleksi: {{ $koleksi->nama_koleksi }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('koleksi.update', $koleksi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="id_koleksi" class="form-label fw-semibold">ID Koleksi <span class="text-danger">*</span></label>
                    <input type="text" name="id_koleksi" id="id_koleksi"
                           class="form-control @error('id_koleksi') is-invalid @enderror"
                           value="{{ old('id_koleksi', $koleksi->id_koleksi) }}">
                    @error('id_koleksi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="nama_koleksi" class="form-label fw-semibold">Nama Koleksi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_koleksi" id="nama_koleksi"
                           class="form-control @error('nama_koleksi') is-invalid @enderror"
                           value="{{ old('nama_koleksi', $koleksi->nama_koleksi) }}">
                    @error('nama_koleksi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="tahun" class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                    <input type="number" name="tahun" id="tahun"
                           class="form-control @error('tahun') is-invalid @enderror"
                           value="{{ old('tahun', $koleksi->tahun) }}">
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Arkeologi', 'Etnografi', 'Sejarah', 'Numismatika', 'Keramik', 'Seni Rupa', 'Geologi', 'Lainnya'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $koleksi->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="gambar" class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($koleksi->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $koleksi->gambar) }}" width="80" class="rounded border">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label for="lokasi_penyimpanan" class="form-label fw-semibold">Lokasi Penyimpanan <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_penyimpanan" id="lokasi_penyimpanan"
                           class="form-control @error('lokasi_penyimpanan') is-invalid @enderror"
                           value="{{ old('lokasi_penyimpanan', $koleksi->lokasi_penyimpanan) }}">
                    @error('lokasi_penyimpanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="asal_koleksi" class="form-label fw-semibold">Asal Koleksi <span class="text-danger">*</span></label>
                    <input type="text" name="asal_koleksi" id="asal_koleksi"
                           class="form-control @error('asal_koleksi') is-invalid @enderror"
                           value="{{ old('asal_koleksi', $koleksi->asal_koleksi) }}">
                    @error('asal_koleksi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-save me-1"></i> Perbarui Data
                </button>
                <a href="{{ route('koleksi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
