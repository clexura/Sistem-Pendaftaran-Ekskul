<?php
namespace App\Models;

use App\Interfaces\CetakBukti;
use App\Models\User;

/**
 * Model data untuk entitas Siswa.
 * Kelas ini memperluas fungsionalitas User untuk menyimpan atribut spesifik siswa 
 * dan mengimplementasikan antarmuka CetakBukti untuk keperluan administrasi.
 */
class Student extends User implements CetakBukti {
    /** @var string Nomor Induk Siswa */
    private $nis;
    
    /** @var string Jurusan atau program studi siswa */
    private $jurusan;

    /**
     * @param int $id ID unik pengguna.
     * @param string $username Nama pengguna.
     * @param string $role Peran dalam sistem.
     * @param string $nis Nomor Induk Siswa.
     * @param string $jurusan Jurusan siswa.
     */
    public function __construct($id, $username, $role, $nis, $jurusan) {
        parent::__construct($id, $username, $role);
        $this->nis = $nis;
        $this->jurusan = $jurusan;
    }

    /**
     * Mengembalikan pesan antarmuka untuk dashboard siswa.
     * * @return string Pesan selamat datang atau navigasi dashboard.
     */
    public function tampilkanMenu(): string {
        return "Dashboard Siswa: Daftar Ekstrakurikuler";
    }

    /**
     * Mengimplementasikan kontrak dari CetakBukti untuk proses pembuatan PDF.
     * * @return string Status atau path proses pembuatan bukti pendaftaran.
     */
    public function unduhPDF(): string {
        return "Bukti pendaftaran sedang diproses menjadi PDF...";
    }
}