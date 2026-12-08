# CI4_Project_0020

Tugas Pemrograman Berbasis Web 2 oleh Irsyad Nurifan (25.230.0020), Program Studi Sistem Informasi. Folder proyek di PBW2 bernama `Tugas/CI4_Project_0020`.

## Jalankan di Laragon

1. Jika folder `vendor/` belum tersedia, jalankan `composer install` dari folder proyek.
2. Jalankan Apache di Laragon dengan `mod_rewrite` dan `AllowOverride All` aktif.
3. Buka `http://pbw2.test/index.html`, lalu pilih **Tugas CI4**. Jika memakai localhost, buka `http://localhost/PBW2/index.html`.

Dashboard tersedia di `Tugas/CI4_Project_0020/public/`, dan Profil Mahasiswa di `Tugas/CI4_Project_0020/public/profil`. Kedua halaman menggunakan data dari controller `Mahasiswa`. Sebagai alternatif, jalankan `php spark serve` dari folder proyek, lalu buka `http://localhost:8080/`.

Pilih **Lihat detail** pada kartu Proyek PBW 2 untuk membuka rute dan susunan layout. Tombol **Salin NIM** tersedia di Profil Mahasiswa.

## Struktur

- `app/Config/Routes.php` mendefinisikan rute Dashboard dan Profil Mahasiswa.
- `app/Views/layout/` memuat lima view layout. `dashboard.php` dan `profil.php` mewarisi `layout/main.php`.
- `public/assets/` menyimpan CSS, skrip, dan logo dari [AdminLTE 4.0.0](https://github.com/ColorlibHQ/AdminLTE/tree/v4.0.0), serta Bootstrap dan Bootstrap Icons. Lisensi masing-masing ada di `public/assets/vendor/`.

## Bukti tampilan

| Halaman | Desktop | HP (emulasi) |
| --- | --- | --- |
| Dashboard | [Lihat screenshot](screenshots/dashboard-desktop.png) | [Lihat screenshot](screenshots/dashboard-hp.png) |
| Profil Mahasiswa | [Lihat screenshot](screenshots/profil-desktop.png) | [Lihat screenshot](screenshots/profil-hp.png) |

Jalankan `php vendor/bin/phpunit --no-coverage` untuk menguji proyek.
