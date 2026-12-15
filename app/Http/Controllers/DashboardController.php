<?php

namespace App\Http\Controllers;

use App\Models\KoleksiMuseum;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKoleksi = KoleksiMuseum::count();
        $totalKategori = KoleksiMuseum::distinct('kategori')->count('kategori');
        $koleksiDenganFoto = KoleksiMuseum::whereNotNull('gambar')->count();
        $tahunTertua = KoleksiMuseum::min('tahun');

        $koleksiTerbaru = KoleksiMuseum::orderBy('created_at', 'desc')->take(5)->get();
        $statistikKategori = KoleksiMuseum::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        return view('admin.dashboard', compact(
            'totalKoleksi',
            'totalKategori',
            'koleksiDenganFoto',
            'tahunTertua',
            'koleksiTerbaru',
            'statistikKategori'
        ));
    }
}
