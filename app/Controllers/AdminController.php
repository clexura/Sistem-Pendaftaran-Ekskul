<?php
namespace App\Controllers;

/**
 * Mengelola operasi data untuk ekstrakurikuler.
 * Kelas ini menangani pembuatan, pembaruan, dan penghapusan data ekstrakurikuler.
 */
class AdminController {
    private $db;

    /**
     * @param \PDO $pdo Objek koneksi database.
     */
    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Menambahkan data ekstrakurikuler baru ke dalam database.
     *
     * @param string $nama Nama ekstrakurikuler.
     * @param string $pembina Nama pembina ekstrakurikuler.
     * @return bool Mengembalikan true jika berhasil, false sebaliknya.
     */
    public function tambahEkskul($nama, $pembina) {
        $stmt = $this->db->prepare("INSERT INTO extracurriculars (nama_ekskul, pembina) VALUES (?, ?)");
        return $stmt->execute([$nama, $pembina]);
    }

    /**
     * Memperbarui informasi ekstrakurikuler yang sudah ada.
     *
     * @param int $id ID ekstrakurikuler yang akan diubah.
     * @param string $nama Nama ekstrakurikuler baru.
     * @param string $pembina Nama pembina baru.
     * @return bool Mengembalikan true jika berhasil, false sebaliknya.
     */
    public function updateEkskul($id, $nama, $pembina) {
        $stmt = $this->db->prepare("UPDATE extracurriculars SET nama_ekskul = ?, pembina = ? WHERE id = ?");
        return $stmt->execute([$nama, $pembina, $id]);
    }

    /**
     * Menghapus ekstrakurikuler beserta seluruh riwayat pendaftarannya.
     *
     * @param int $id ID ekstrakurikuler yang akan dihapus.
     * @return bool Mengembalikan true jika berhasil, false sebaliknya.
     */
    public function deleteEkskul($id) {
        // Penghapusan data pendaftaran dilakukan terlebih dahulu untuk menjaga integritas referensial (foreign key constraint)
        $this->db->prepare("DELETE FROM registrations WHERE ekskul_id = ?")->execute([$id]);
        
        $stmt = $this->db->prepare("DELETE FROM extracurriculars WHERE id = ?");
        return $stmt->execute([$id]);
    }
}