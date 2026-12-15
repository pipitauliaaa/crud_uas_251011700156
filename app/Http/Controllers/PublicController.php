<?php

namespace App\Http\Controllers;

use App\Models\KoleksiMuseum;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $totalKoleksi = KoleksiMuseum::count();
        $totalKategori = KoleksiMuseum::distinct('kategori')->count('kategori');
        $koleksiUnggulan = KoleksiMuseum::orderBy('created_at', 'desc')->take(3)->get();

        return view('page.home', compact('totalKoleksi', 'totalKategori', 'koleksiUnggulan'));
    }

    public function koleksi(Request $request)
    {
        $query = KoleksiMuseum::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_koleksi', 'like', "%{$search}%")
                  ->orWhere('id_koleksi', 'like', "%{$search}%")
                  ->orWhere('asal_koleksi', 'like', "%{$search}%")
                  ->orWhere('lokasi_penyimpanan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $koleksi = $query->orderBy('created_at', 'desc')->get();
        $kategoris = KoleksiMuseum::select('kategori')->distinct()->pluck('kategori');
        $totalKoleksi = KoleksiMuseum::count();
        $totalKategori = $kategoris->count();

        return view('page.koleksi', compact('koleksi', 'kategoris', 'totalKoleksi', 'totalKategori'));
    }

    public function detail($id)
    {
        $koleksi = KoleksiMuseum::findOrFail($id);

        return view('page.detail-koleksi', compact('koleksi'));
    }

    public function about()
    {
        $totalKoleksi = KoleksiMuseum::count();
        $totalKategori = KoleksiMuseum::distinct('kategori')->count('kategori');

        return view('page.about', compact('totalKoleksi', 'totalKategori'));
    }

    public function kontak()
    {
        return view('page.kontak');
    }

    public function sendKontak(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subjek' => 'required|string|max:150',
            'pesan' => 'required|string|max:1000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subjek.required' => 'Subjek pesan wajib diisi.',
            'pesan.required' => 'Isi pesan wajib diisi.',
        ]);

        return redirect()->route('public.kontak')
            ->with('success', 'Terima kasih! Pesan Anda telah kami terima dan akan segera ditindaklanjuti.');
    }
}