# Sistem Pendaftaran Ekstrakurikuler Sekolah

Aplikasi berbasis web untuk mengelola pendaftaran siswa ke berbagai kegiatan ekstrakurikuler di sekolah. Sistem ini dibangun dengan arsitektur MVC (Model-View-Controller) sederhana untuk memastikan kode yang bersih, mudah dikembangkan, dan terstruktur.

## Fitur Utama
* **Otentikasi Pengguna**: Sistem login terpisah antara Siswa dan Admin.
* **Manajemen Ekstrakurikuler (Admin)**: Admin dapat menambah, mengedit, dan menghapus data ekstrakurikuler.
* **Pendaftaran Mandiri (Siswa)**: Siswa dapat melihat daftar ekskul yang tersedia dan melakukan pendaftaran.
* **Dashboard Statistik**: Admin dapat melihat jumlah pendaftar di setiap ekstrakurikuler secara real-time.

## Teknologi
* **Backend**: PHP (Native)
* **Database**: MySQL (via PDO)
* **Frontend**: CSS (Custom styling)
* **Arsitektur**: MVC Sederhana

## Cara Instalasi
1.  Pastikan XAMPP (Apache & MySQL) sudah terinstall dan berjalan.
2.  Salin folder proyek ini ke dalam direktori `htdocs` di XAMPP Anda (contoh: `C:/xampp/htdocs/ekskul_sekolah`).
3.  Buka `phpMyAdmin` dan buat database baru dengan nama `db_ekskul`.
4.  Import file `db_ekskul.sql` yang disertakan ke dalam database tersebut.
5.  Akses aplikasi melalui browser di alamat: `http://localhost/ekskul_sekolah/public/login.php`

## Akun untuk Pengujian (Demo Credentials)
Berikut adalah akun yang bisa digunakan untuk menguji fungsionalitas aplikasi:

| Peran | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` |
| **Siswa** | `budi` | `123` |

*Catatan: Akun ini dibuat khusus untuk keperluan demonstrasi aplikasi.*