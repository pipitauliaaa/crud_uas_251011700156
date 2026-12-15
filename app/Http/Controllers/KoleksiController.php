<?php

namespace App\Http\Controllers;

use App\Models\KoleksiMuseum;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KoleksiController extends Controller
{
    public function index()
    {
        $koleksi = KoleksiMuseum::orderBy('created_at', 'desc')->get();
        return view('admin.koleksi.index', compact('koleksi'));
    }

    public function create()
    {
        return view('admin.koleksi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_koleksi' => 'required|string|max:30|unique:koleksi_museums,id_koleksi',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_koleksi' => 'required|string|max:150',
            'tahun' => 'required|integer|min:1|max:' . date('Y'),
            'kategori' => 'required|string|max:80',
            'lokasi_penyimpanan' => 'required|string|max:150',
            'asal_koleksi' => 'required|string|max:150',
        ], [
            'id_koleksi.required' => 'ID Koleksi wajib diisi.',
            'id_koleksi.unique' => 'ID Koleksi sudah terdaftar, gunakan ID lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_koleksi.required' => 'Nama Koleksi wajib diisi.',
            'tahun.required' => 'Tahun koleksi wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka bulat.',
            'tahun.max' => 'Tahun tidak boleh melebihi tahun saat ini.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'lokasi_penyimpanan.required' => 'Lokasi Penyimpanan wajib diisi.',
            'asal_koleksi.required' => 'Asal Koleksi wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('koleksi', 'public');
        }

        KoleksiMuseum::create($validated);

        return redirect()->route('koleksi.index')
            ->with('success', 'Data koleksi museum berhasil ditambahkan!');
    }

    public function edit(KoleksiMuseum $koleksi)
    {
        return view('admin.koleksi.edit', compact('koleksi'));
    }

    public function update(Request $request, KoleksiMuseum $koleksi)
    {
        $validated = $request->validate([
            'id_koleksi' => 'required|string|max:30|unique:koleksi_museums,id_koleksi,' . $koleksi->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_koleksi' => 'required|string|max:150',
            'tahun' => 'required|integer|min:1|max:' . date('Y'),
            'kategori' => 'required|string|max:80',
            'lokasi_penyimpanan' => 'required|string|max:150',
            'asal_koleksi' => 'required|string|max:150',
        ], [
            'id_koleksi.required' => 'ID Koleksi wajib diisi.',
            'id_koleksi.unique' => 'ID Koleksi sudah digunakan data lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_koleksi.required' => 'Nama Koleksi wajib diisi.',
            'tahun.required' => 'Tahun koleksi wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka bulat.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'lokasi_penyimpanan.required' => 'Lokasi Penyimpanan wajib diisi.',
            'asal_koleksi.required' => 'Asal Koleksi wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($koleksi->gambar && Storage::disk('public')->exists($koleksi->gambar)) {
                Storage::disk('public')->delete($koleksi->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('koleksi', 'public');
        }

        $koleksi->update($validated);

        return redirect()->route('koleksi.index')
            ->with('success', 'Data koleksi museum berhasil diperbarui!');
    }

    public function destroy(KoleksiMuseum $koleksi)
    {
        if ($koleksi->gambar && Storage::disk('public')->exists($koleksi->gambar)) {
            Storage::disk('public')->delete($koleksi->gambar);
        }

        $koleksi->delete();

        return redirect()->route('koleksi.index')
            ->with('success', 'Data koleksi museum berhasil dihapus!');
    }

    public function exportPdf()
    {
        $koleksi = KoleksiMuseum::orderBy('id_koleksi', 'asc')->get();
        $pdf = Pdf::loadView('admin.koleksi.pdf', compact('koleksi'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-koleksi-museum.pdf');
    }
}
