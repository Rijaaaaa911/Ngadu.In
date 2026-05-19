<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $cv = [
            'nama' => 'Rasya Alriza',
            'role' => 'Software Engineer | Mobile & Web Developer',
            'kontak' => [
                'telepon' => '+62 888-9218-275',
                'email' => 'rasya4780.pplg1@smkprestasiprima.sch.id',
                'instagram' => '@rasya.alriza',
            ],
            'profil' => 'Seorang siswa jurusan Pengembangan Perangkat Lunak dan Game (PPLG) memiliki minat pada bidang pengembangan aplikasi mobile, Game Development, dan Pemrograman website. Memiliki pengalaman dalam merancang dan membangun sistem secara end-to-end, mulai dari perencanaan hingga implementasi database. Terbiasa bekerja mandiri maupun dalam tim, berkomitmen untuk melanjutkan studi bidang Teknik Informatika sebagai software engineer yang berdampak.',
            'keterampilan' => [
                [
                    'nama' => 'Pengembangan Aplikasi Android',
                    'deskripsi' => 'Membangun aplikasi mobile native menggunakan bahasa Java.',
                    'icon' => '📱',
                ],
                [
                    'nama' => 'Android Studio',
                    'deskripsi' => 'Berpengalaman menggunakan IDE Android Studio untuk development & debugging.',
                    'icon' => '🛠️',
                ],
                [
                    'nama' => 'CRUD Operations',
                    'deskripsi' => 'Menguasai operasi Create, Read, Update, Delete pada aplikasi.',
                    'icon' => '🔄',
                ],
                [
                    'nama' => 'SQLite / MySQL',
                    'deskripsi' => 'Pengelolaan database lokal dan server untuk penyimpanan data.',
                    'icon' => '🗄️',
                ],
                [
                    'nama' => 'Konsumsi REST API',
                    'deskripsi' => 'Mengintegrasikan aplikasi dengan layanan web melalui REST API.',
                    'icon' => '🌐',
                ],
            ],
            'pendidikan' => [
                [
                    'tahun' => '2021 - 2024',
                    'sekolah' => 'SMPN 283',
                    'lokasi' => 'Jakarta',
                    'deskripsi' => 'Menyelesaikan pendidikan menengah pertama.',
                ],
                [
                    'tahun' => '2025 - Sekarang',
                    'sekolah' => 'SMK Prestasi Prima',
                    'lokasi' => 'Jakarta Timur',
                    'jurusan' => 'Pengembangan Perangkat Lunak dan Game (PPLG)',
                    'deskripsi' => 'Menempuh pendidikan kejuruan di bidang pengembangan perangkat lunak.',
                ],
            ],
            'hobi' => ['Pengembangan Teknologi', 'Literasi'],
        ];

        return view('portfolio', compact('cv'));
    }
}
