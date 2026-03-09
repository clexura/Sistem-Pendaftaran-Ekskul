<?php
/**
 * Halaman Tambah Ekstrakurikuler.
 * Halaman ini menyediakan formulir bagi administrator untuk menambahkan data ekstrakurikuler baru ke dalam sistem.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/autoload.php';
session_start();

// Membatasi akses halaman ini hanya untuk administrator
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

// Memproses penyimpanan data jika formulir telah dikirimkan
if (isset($_POST['tambah'])) {
    $admin = new \App\Controllers\AdminController($pdo);
    $admin->tambahEkskul($_POST['nama'], $_POST['pembina']);
    
    // Mengalihkan pengguna kembali ke dashboard setelah data berhasil disimpan
    header("Location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Tambah Ekskul</title>
</head>
<body>

<div class="container">
    <h2>Tambah Ekskul Baru</h2>
    
    <form method="POST">
        <label>Nama Ekskul:</label>
        <input type="text" name="nama" required>
        
        <label>Pembina:</label>
        <input type="text" name="pembina" required>
        
        <button type="submit" name="tambah">Simpan Ekskul</button>
        <a href="admin_dashboard.php" style="margin-left: 10px;">Batal</a>
    </form>
</div>

</body>
</html>