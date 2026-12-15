<?php

namespace Database\Seeders;

use App\Models\KoleksiMuseum;
use Illuminate\Database\Seeder;

class KoleksiSeeder extends Seeder
{
    public function run(): void
    {
        $dataAwal = [
            [
                'id_koleksi' => 'KLS-001',
                'gambar' => 'koleksi/koleksi1.jpg',
                'nama_koleksi' => 'Keris Naga Sasra Sabuk Inten',
                'tahun' => 1540,
                'kategori' => 'Sejarah',
                'lokasi_penyimpanan' => 'Galeri Pusaka - Lemari A1',
                'asal_koleksi' => 'Yogyakarta, Jawa Tengah',
            ],
            [
                'id_koleksi' => 'KLS-002',
                'gambar' => 'koleksi/koleksi2.jpg',
                'nama_koleksi' => 'Arca Prajnaparamita',
                'tahun' => 1300,
                'kategori' => 'Arkeologi',
                'lokasi_penyimpanan' => 'Ruang Pamer Utama - Zona Klasik',
                'asal_koleksi' => 'Singhasari, Malang',
            ],
            [
                'id_koleksi' => 'KLS-003',
                'gambar' => 'koleksi/koleksi3.jpg',
                'nama_koleksi' => 'Guci Keramik Dinasti Ming',
                'tahun' => 1485,
                'kategori' => 'Keramik',
                'lokasi_penyimpanan' => 'Galeri Maritim - Etalase B3',
                'asal_koleksi' => 'Perairan Cirebon, Jawa Barat',
            ],
            [
                'id_koleksi' => 'KLS-004',
                'gambar' => 'koleksi/koleksi4.jpg',
                'nama_koleksi' => 'Koin Emas Dirham Samudera Pasai',
                'tahun' => 1297,
                'kategori' => 'Numismatika',
                'lokasi_penyimpanan' => 'Ruang Khazanah - Brankas C2',
                'asal_koleksi' => 'Lhokseumawe, Aceh',
            ],
            [
                'id_koleksi' => 'KLS-005',
                'gambar' => 'koleksi/koleksi5.jpg',
                'nama_koleksi' => 'Topeng Hudoq Dayak Bahau',
                'tahun' => 1920,
                'kategori' => 'Etnografi',
                'lokasi_penyimpanan' => 'Galeri Budaya Nusantara - Lantai 2',
                'asal_koleksi' => 'Kutai Barat, Kalimantan Timur',
            ],
            [
                'id_koleksi' => 'KLS-006',
                'gambar' => 'koleksi/koleksi6.jpg',
                'nama_koleksi' => 'Prasasti Tugu',
                'tahun' => 450,
                'kategori' => 'Arkeologi',
                'lokasi_penyimpanan' => 'Taman Prasasti - Area Terbuka',
                'asal_koleksi' => 'Cilincing, Jakarta Utara',
            ],
            [
                'id_koleksi' => 'KLS-007',
                'gambar' => 'koleksi/koleksi7.jpg',
                'nama_koleksi' => 'Wayang Kulit Purwa Arjuna',
                'tahun' => 1875,
                'kategori' => 'Etnografi',
                'lokasi_penyimpanan' => 'Galeri Seni Pertunjukan - Etalase D1',
                'asal_koleksi' => 'Surakarta, Jawa Tengah',
            ],
            [
                'id_koleksi' => 'KLS-008',
                'gambar' => 'koleksi/koleksi8.jpg',
                'nama_koleksi' => 'Lukisan Penangkapan Pangeran Diponegoro',
                'tahun' => 1857,
                'kategori' => 'Seni Rupa',
                'lokasi_penyimpanan' => 'Galeri Seni Rupa - Ruang A2',
                'asal_koleksi' => 'Magelang, Jawa Tengah',
            ],
            [
                'id_koleksi' => 'KLS-009',
                'gambar' => 'koleksi/koleksi9.jpg',
                'nama_koleksi' => 'Nekara Perunggu Pejeng',
                'tahun' => 300,
                'kategori' => 'Arkeologi',
                'lokasi_penyimpanan' => 'Ruang Prasejarah - Zona Perunggu',
                'asal_koleksi' => 'Gianyar, Bali',
            ],
            [
                'id_koleksi' => 'KLS-010',
                'gambar' => 'koleksi/koleksi10.jpg',
                'nama_koleksi' => 'Kain Songket Palembang Benang Emas',
                'tahun' => 1905,
                'kategori' => 'Etnografi',
                'lokasi_penyimpanan' => 'Galeri Tekstil - Lemari E4',
                'asal_koleksi' => 'Palembang, Sumatera Selatan',
            ],
        ];

        foreach ($dataAwal as $item) {
            KoleksiMuseum::updateOrCreate(
                ['id_koleksi' => $item['id_koleksi']],
                $item
            );
        }
    }
}
