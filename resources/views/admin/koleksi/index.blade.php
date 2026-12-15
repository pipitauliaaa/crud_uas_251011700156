@extends('layouts.admin')

@section('title', 'Data Koleksi Museum')
@section('page-title', 'Data Koleksi Museum')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="mb-0 fw-bold">Daftar Koleksi Museum</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('koleksi.create') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </a>
            <a href="{{ route('koleksi.exportPdf') }}" class="btn btn-danger btn-sm fw-semibold">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelKoleksi" class="table table-striped table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>ID Koleksi</th>
                        <th>Gambar</th>
                        <th>Nama Koleksi</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Lokasi Penyimpanan</th>
                        <th>Asal Koleksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($koleksi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $item->id_koleksi }}</td>
                            <td>
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}"
                                         alt="{{ $item->nama_koleksi }}"
                                         width="60" height="45"
                                         class="rounded object-fit-cover border">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td>{{ $item->nama_koleksi }}</td>
                            <td>{{ $item->tahun }}</td>
                            <td><span class="badge bg-info text-dark">{{ $item->kategori }}</span></td>
                            <td>{{ $item->lokasi_penyimpanan }}</td>
                            <td>{{ $item->asal_koleksi }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('koleksi.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('koleksi.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus koleksi {{ $item->nama_koleksi }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabelKoleksi').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    });
</script>
@endpush
