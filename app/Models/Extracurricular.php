<?php
namespace App\Models;

/**
 * Model untuk menangani data ekstrakurikuler.
 * Kelas ini bertanggung jawab atas interaksi database yang berkaitan dengan informasi dan statistik ekstrakurikuler.
 */
class Extracurricular {
    private $db;

    /**
     * @param \PDO $pdo Objek koneksi database.
     */
    public function __construct($pdo) { 
        $this->db = $pdo; 
    }

    /**
     * Mengambil seluruh data ekstrakurikuler yang terdaftar.
     *
     * @return array Daftar lengkap data ekstrakurikuler.
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM extracurriculars");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil seluruh data ekstrakurikuler beserta total pendaftar siswa.
     *
     * @return array Daftar ekstrakurikuler yang menyertakan jumlah siswa (total_siswa).
     */
    public function getAllWithCount() {
        // Menggunakan LEFT JOIN agar ekstrakurikuler yang belum memiliki pendaftar tetap muncul dalam list
        $sql = "SELECT e.*, COUNT(r.student_id) as total_siswa 
                FROM extracurriculars e 
                LEFT JOIN registrations r ON e.id = r.ekskul_id 
                GROUP BY e.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}