<?php
/**
 * Halaman Dashboard Admin.
 * Menampilkan daftar ekstrakurikuler beserta statistik pendaftar dan menyediakan 
 * akses utama bagi administrator untuk mengelola data ekstrakurikuler.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/autoload.php';

session_start();

// Membatasi akses halaman ini hanya untuk pengguna dengan peran administrator
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

// Inisialisasi model dan pengambilan data statistik pendaftaran ekstrakurikuler
$ekskulModel = new \App\Models\Extracurricular($pdo);
$data = $ekskulModel->getAllWithCount(); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="header-info">
        <h2>Dashboard Admin</h2>
        <div style="margin-bottom: 20px;">
            <a href="tambah_ekskul.php" class="btn-daftar">+ Tambah Ekskul Baru</a>
            <a href="index.php" style="margin-left: 10px;">Kembali ke Beranda</a>
            <a href="logout.php" class="logout-link" style="margin-left: 10px;">Logout</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Ekskul</th>
                <th>Pembina</th>
                <th>Jumlah Siswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nama_ekskul']); ?></td>
                <td><?php echo htmlspecialchars($row['pembina']); ?></td>
                <td><?php echo $row['total_siswa']; ?> Siswa</td>
                <td>
                    <a href="edit_ekskul.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                    <a href="delete_ekskul.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>