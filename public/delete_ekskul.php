<?php
/**
 * Halaman Pemrosesan Penghapusan Ekstrakurikuler.
 * Menangani permintaan penghapusan data ekstrakurikuler berdasarkan ID yang diterima melalui parameter URL.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/autoload.php';

session_start();

// Memvalidasi hak akses admin untuk memastikan hanya administrator yang dapat menghapus data
if ($_SESSION['role'] === 'admin' && isset($_GET['id'])) {
    // Inisialisasi controller untuk mengeksekusi logika penghapusan data
    $admin = new \App\Controllers\AdminController($pdo);
    $admin->deleteEkskul($_GET['id']);
}

// Mengarahkan kembali pengguna ke halaman dashboard admin setelah proses penghapusan selesai
header("Location: admin_dashboard.php");