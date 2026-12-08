<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    private const DATA_MAHASISWA = [
        'nama' => 'Irsyad Nurifan',
        'nim' => '25.230.0020',
        'prodi' => 'Sistem Informasi',
        'foto' => 'assets/img/foto-profil.jpeg',
        'tentang' => 'Saya tertarik pada pengembangan web dan senang belajar melalui proyek nyata. '
            . 'Saya ingin membuat aplikasi yang mudah digunakan.',
    ];

    public function dashboard(): string
    {
        return view('dashboard', [
            'judul' => 'Dashboard',
            'halaman' => 'dashboard',
            'mahasiswa' => self::DATA_MAHASISWA,
        ]);
    }

    public function profil(): string
    {
        return view('profil', [
            'judul' => 'Profil Mahasiswa',
            'halaman' => 'profil',
            'mahasiswa' => self::DATA_MAHASISWA,
        ]);
    }
}
