<?php

namespace App\Http\Controllers;

use App\Models\KoleksiMuseum;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KoleksiMuseumController extends Controller
{
    public const KATEGORI = [
        'Arkeologi', 'Etnografi', 'Sejarah', 'Numismatika',
        'Keramik', 'Seni Rupa', 'Geologi', 'Lainnya',
    ];

    public function index()
    {
        $koleksi = KoleksiMuseum::orderBy('id_koleksi')->get();

        return view('admin.koleksi.index', compact('koleksi'));
    }

    public function create()
    {
        return view('admin.koleksi.create', ['kategoris' => self::KATEGORI]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages()
        );

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('koleksi', 'public');
        }

        KoleksiMuseum::create($validated);

        return redirect()->route('koleksi.index')
            ->with('success', 'Data koleksi museum berhasil ditambahkan!');
    }

    public function edit(KoleksiMuseum $koleksi)
    {
        return view('admin.koleksi.edit', [
            'koleksi' => $koleksi,
            'kategoris' => self::KATEGORI,
        ]);
    }

    public function update(Request $request, KoleksiMuseum $koleksi)
    {
        $validated = $request->validate(
            $this->rules($koleksi->id),
            $this->messages()
        );

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($koleksi->gambar);
            $validated['gambar'] = $request->file('gambar')->store('koleksi', 'public');
        }

        $koleksi->update($validated);

        return redirect()->route('koleksi.index')
            ->with('success', 'Data koleksi museum berhasil diperbarui!');
    }

    public function destroy(KoleksiMuseum $koleksi)
    {
        $this->hapusGambar($koleksi->gambar);
        $koleksi->delete();

        return redirect()->route('koleksi.index')
            ->with('success', 'Data koleksi museum berhasil dihapus!');
    }

    public function exportPdf()
    {
        $koleksi = KoleksiMuseum::orderBy('id_koleksi')->get()->map(function ($item) {
            // Gambar disisipkan sebagai base64 supaya selalu tampil di PDF
            // (tidak bergantung pada symlink storage:link / URL).
            $item->gambar_base64 = $this->gambarBase64($item->gambar);

            return $item;
        });

        return Pdf::loadView('admin.koleksi.pdf', compact('koleksi'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-data-koleksi-museum.pdf');
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'id_koleksi' => [
                'required', 'string', 'max:30',
                'unique:koleksi_museums,id_koleksi' . ($ignoreId ? ',' . $ignoreId : ''),
            ],
            // jpg/png dipilih karena didukung penuh oleh DomPDF
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_koleksi' => ['required', 'string', 'max:150'],
            'tahun' => ['required', 'integer', 'min:1', 'max:' . date('Y')],
            'kategori' => ['required', 'in:' . implode(',', self::KATEGORI)],
            'lokasi_penyimpanan' => ['required', 'string', 'max:150'],
            'asal_koleksi' => ['required', 'string', 'max:150'],
        ];
    }

    private function messages(): array
    {
        return [
            'id_koleksi.required' => 'ID Koleksi wajib diisi.',
            'id_koleksi.unique' => 'ID Koleksi sudah terdaftar, gunakan ID lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, atau png.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_koleksi.required' => 'Nama Koleksi wajib diisi.',
            'tahun.required' => 'Tahun koleksi wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka bulat.',
            'tahun.min' => 'Tahun minimal 1.',
            'tahun.max' => 'Tahun tidak boleh melebihi tahun saat ini.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'lokasi_penyimpanan.required' => 'Lokasi Penyimpanan wajib diisi.',
            'asal_koleksi.required' => 'Asal Koleksi wajib diisi.',
        ];
    }

    private function hapusGambar(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function gambarBase64(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode(Storage::disk('public')->get($path));
    }
}
