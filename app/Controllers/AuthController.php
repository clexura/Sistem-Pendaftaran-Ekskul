<?php
namespace App\Controllers;

/**
 * Mengelola proses autentikasi pengguna.
 * Kelas ini bertanggung jawab untuk memverifikasi kredensial login dan menginisialisasi sesi pengguna.
 */
class AuthController {
    private $db;

    /**
     * @param \PDO $pdo Objek koneksi database.
     */
    public function __construct($pdo) { 
        $this->db = $pdo; 
    }

    /**
     * Memproses login pengguna dengan memverifikasi username dan password.
     *
     * @param string $username Username yang dimasukkan.
     * @param string $password Password yang dimasukkan.
     * @return bool Mengembalikan true jika login berhasil, false jika kredensial tidak valid.
     */
    public function login($username, $password): bool {
        // Mengambil data pengguna dari database berdasarkan username
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Melanjutkan proses jika data user ditemukan
        if ($user) {
            // Membandingkan password yang dimasukkan dengan hash yang tersimpan di database
            if (password_verify($password, $user['password'])) {
                // Menginisialisasi variabel sesi jika verifikasi berhasil
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                return true;
            }
        }
        
        return false; // Gagal autentikasi: user tidak ditemukan atau password salah
    }
}