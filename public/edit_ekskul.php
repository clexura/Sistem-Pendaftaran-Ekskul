<?php
/**
 * Halaman Edit Data Ekstrakurikuler.
 * Halaman ini memfasilitasi pembaruan informasi ekstrakurikuler yang sudah ada
 * di dalam sistem melalui formulir yang telah terisi data sebelumnya.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/autoload.php';

session_start();

// Membatasi akses halaman ini hanya untuk administrator
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

// Mengambil data ekstrakurikuler berdasarkan ID dari URL untuk pre-filling formulir
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM extracurriculars WHERE id = ?");
$stmt->execute([$id]);
$ekskul = $stmt->fetch();

// Menangani pengiriman formulir pembaruan data
if (isset($_POST['update'])) {
    $admin = new \App\Controllers\AdminController($pdo);
    $admin->updateEkskul($id, $_POST['nama'], $_POST['pembina']);
    
    // Mengalihkan pengguna kembali ke dashboard setelah pembaruan berhasil
    header("Location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Edit Ekskul</title>
</head>
<body>

<div class="container">
    <h2>Edit Data Ekskul</h2>
    <form method="POST">
        <label>Nama Ekskul:</label>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($ekskul['nama_ekskul']); ?>" required>
        
        <label>Pembina:</label>
        <input type="text" name="pembina" value="<?php echo htmlspecialchars($ekskul['pembina']); ?>" required>
        
        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="admin_dashboard.php" style="margin-left: 10px;">Batal</a>
    </form>
</div>

</body>
</html>