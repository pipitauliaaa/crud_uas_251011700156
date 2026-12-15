@extends('layouts.admin')

@section('title', 'Dashboard - Koleksi Museum')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Koleksi</div>
                    <div class="fs-3 fw-bold text-dark">{{ $totalKoleksi }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="bi bi-collection fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Jumlah Kategori</div>
                    <div class="fs-3 fw-bold text-dark">{{ $totalKategori }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                    <i class="bi bi-tags fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Koleksi Dengan Foto</div>
                    <div class="fs-3 fw-bold text-dark">{{ $koleksiDenganFoto }}</div>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                    <i class="bi bi-image fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Koleksi Tahun Tertua</div>
                    <div class="fs-3 fw-bold text-dark">{{ $tahunTertua ?? '-' }}</div>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Koleksi Terbaru Ditambahkan</h6>
                <a href="{{ route('koleksi.index') }}" class="btn btn-sm btn-outline-primary">
                    Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID Koleksi</th>
                                <th>Nama Koleksi</th>
                                <th>Kategori</th>
                                <th>Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($koleksiTerbaru as $item)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $item->id_koleksi }}</td>
                                    <td>{{ $item->nama_koleksi }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $item->kategori }}</span></td>
                                    <td>{{ $item->tahun }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data koleksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Aksi Cepat</h6>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('koleksi.create') }}" class="btn btn-primary fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Koleksi Baru
                </a>
                <a href="{{ route('koleksi.index') }}" class="btn btn-outline-dark fw-semibold">
                    <i class="bi bi-table me-1"></i> Kelola Data Koleksi
                </a>
                <a href="{{ route('koleksi.exportPdf') }}" class="btn btn-danger fw-semibold">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export Laporan PDF
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Ringkasan per Kategori</h6>
            </div>
            <div class="card-body">
                @forelse($statistikKategori as $stat)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small">{{ $stat->kategori }}</span>
                        <span class="badge bg-secondary">{{ $stat->total }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
