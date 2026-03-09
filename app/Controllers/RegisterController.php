<?php
namespace App\Controllers;

/**
 * Menangani proses pendaftaran pengguna baru.
 * Kelas ini bertanggung jawab untuk menyimpan kredensial pengguna baru dengan aman ke dalam database.
 */
class RegisterController {
    private $db;

    /**
     * @param \PDO $pdo Objek koneksi database.
     */
    public function __construct($pdo) { 
        $this->db = $pdo; 
    }

    /**
     * Mendaftarkan pengguna baru dengan melakukan hashing pada password.
     *
     * @param string $username Username untuk akun baru.
     * @param string $password Password plaintext yang akan di-hash.
     * @param string $role Peran pengguna (misal: 'admin' atau 'siswa').
     * @return bool Mengembalikan true jika pendaftaran berhasil, false jika gagal.
     */
    public function register($username, $password, $role) {
        // Mengamankan password menggunakan algoritma hashing default (Bcrypt) sebelum disimpan ke database
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Menyimpan kredensial yang telah diamankan ke tabel users
        $stmt = $this->db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $hash, $role]);
    }
}