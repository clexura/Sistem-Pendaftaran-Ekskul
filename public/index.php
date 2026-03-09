<?php
/**
 * Halaman Utama Dashboard Ekstrakurikuler.
 * Menampilkan daftar seluruh ekstrakurikuler yang tersedia dan menyediakan 
 * akses pendaftaran bagi siswa serta navigasi dashboard khusus bagi administrator.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/autoload.php';

session_start();

// Inisialisasi model untuk mengambil data daftar ekstrakurikuler dari database
$ekskulModel = new \App\Models\Extracurricular($pdo);
$ekskuls = $ekskulModel->getAll(); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Ekskul</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="header-info">
        <h2>Data Ekstrakurikuler</h2>
    </div>

    <p><a href="logout.php" class="logout-link">Logout</a></p>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <br><a href="admin_dashboard.php">Masuk ke Dashboard Admin</a>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Nama Ekskul</th>
                <th>Pembina</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ekskuls as $ekskul): ?>
            <tr>
                <td><?php echo htmlspecialchars($ekskul['nama_ekskul']); ?></td>
                <td><?php echo htmlspecialchars($ekskul['pembina']); ?></td>
                <td>
                    <a href="daftar.php?id=<?php echo $ekskul['id']; ?>" class="btn-daftar">Daftar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>