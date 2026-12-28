<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformasiController extends Controller
{
    public function beranda()
    {
        $rekomendasi = [
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'sinopsis' => 'Kisah perjuangan sepuluh anak di Pulau Belitung dalam menggapai mimpi melalui pendidikan.',
                'status' => 'Tersedia',
            ],
            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'sinopsis' => 'Pengantar filsafat Stoikisme kuno yang relevan untuk mengatasi kecemasan mental di era modern.',
                'status' => 'Tersedia',
            ],
            [
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'sinopsis' => 'Roman sejarah yang mengangkat pergolakan pemikiran pribumi pada masa kolonial Hindia Belanda.',
                'status' => 'Dipinjam',
            ],
        ];

        return view('buku.beranda', compact('rekomendasi'));
    }

    public function katalog()
    {
        $daftarBuku = [
            ['judul' => 'Laskar Pelangi',   'penulis' => 'Andrea Hirata',          'kategori' => 'Fiksi',       'tahun' => 2005, 'status' => 'Tersedia'],
            ['judul' => 'Filosofi Teras',   'penulis' => 'Henry Manampiring',      'kategori' => 'Pengembangan','tahun' => 2018, 'status' => 'Tersedia'],
            ['judul' => 'Bumi Manusia',     'penulis' => 'Pramoedya Ananta Toer',  'kategori' => 'Sastra',      'tahun' => 1980, 'status' => 'Dipinjam'],
            ['judul' => 'Atomic Habits',    'penulis' => 'James Clear',            'kategori' => 'Pengembangan','tahun' => 2018, 'status' => 'Tersedia'],
            ['judul' => 'Laut Bercerita',   'penulis' => 'Leila S. Chudori',       'kategori' => 'Fiksi',       'tahun' => 2017, 'status' => 'Dipinjam'],
        ];

        return view('buku.katalog', compact('daftarBuku'));
    }

    public function tentang()
    {
        $info = [
            'nama' => 'PustakaNusa',
            'deskripsi' => 'Portal katalog buku digital untuk memudahkan pencarian referensi bacaan dan ketersediaan koleksi.',
            'email' => 'halo@pustakanusa.test',
            'alamat' => 'Jl. Kaliurang Km. 5, Sleman, Yogyakarta',
            'jam_buka' => 'Senin - Sabtu (08.00 - 17.00 WIB)',
            'buka_sekarang' => true,
        ];

        return view('buku.tentang', compact('info'));
    }
}
