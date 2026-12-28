<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgramStudy;
use App\Models\Student;

class PageController extends Controller
{
    public function beranda()
    {
        $menu = [
            [
                'judul' => 'Tentang',
                'teks' => 'Kenali tujuan dan versi aplikasi DataKita.',
                'route' => 'tentang',
            ],
            [
                'judul' => 'Mahasiswa',
                'teks' => 'Lihat daftar mahasiswa beserta nilainya.',
                'route' => 'mahasiswa',
            ],
            [
                'judul' => 'Kontak',
                'teks' => 'Hubungi pengelola aplikasi DataKita.',
                'route' => 'kontak',
            ],
            [
                'judul' => 'Bantuan',
                'teks' => 'Panduan Singkat Penggunaan Aplikasi DataKita.',
                'route' => 'beranda',
            ],
        ];

        return view('pages.beranda', compact('menu'));
    }

    public function tentang()
    {
        return view('pages.tentang', [
            'namaAplikasi' => 'DataKita',
            'deskripsi'    => 'Aplikasi informasi sederhana berbasis Laravel.',
            'versi'        => '1.1',
        ]);
    }

    public function mahasiswa()
    {
        $mahasiswa = Student::with('programStudy')->orderBy('name')->get();
        $prodi = ProgramStudy::withCount('students')->orderBy('name')->get();

        return view('pages.mahasiswa', compact('mahasiswa', 'prodi'));
    }

    public function kontak()
    {
        $email   = 'admin@datakita.test';
        $telepon = '0812-0000-0000';
        $alamat  = 'Kampus PLAI BMD';

        return view('pages.kontak', compact('email', 'telepon', 'alamat'));
    }
    public function kegiatan()
    {
        $kegiatan = [
            ['nama' => 'Orientasi Mahasiswa Baru', 'tanggal' => '2026-09-02', 'status' => 'Selesai'],
            ['nama' => 'Workshop Laravel Blade',    'tanggal' => '2026-10-15', 'status' => 'Selesai'],
            ['nama' => 'Seminar Basis Data',       'tanggal' => '2026-12-18', 'status' => 'Akan datang'],
            ['nama' => 'Pameran Proyek Akhir',     'tanggal' => '2027-01-20', 'status' => 'Akan datang'],
        ];

        return view('pages.kegiatan', compact('kegiatan'));
    }
}
