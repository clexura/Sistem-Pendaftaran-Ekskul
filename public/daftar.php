<?php
/**
 * Halaman Pemrosesan Pendaftaran Ekstrakurikuler.
 * * Halaman ini memvalidasi sesi pengguna, mengidentifikasi profil siswa yang relevan,
 * dan mencatat entri pendaftaran baru ke dalam tabel registrasi database.
 */

session_start();
require_once __DIR__ . '/../config/database.php';

// Memverifikasi status login untuk memastikan hanya pengguna terautentikasi yang dapat mengakses fitur ini
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$ekskul_id = $_GET['id'] ?? null;
$message = "";
$is_success = false;

if ($ekskul_id) {
    try {
        // Mengidentifikasi ID siswa yang bersesuaian dengan ID pengguna yang sedang masuk
        $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $student = $stmt->fetch();

        if ($student) {
            $student_id = $student['id'];

            // Mencatat hubungan pendaftaran antara siswa dan ekstrakurikuler
            $insert = $pdo->prepare("INSERT INTO registrations (student_id, ekskul_id) VALUES (?, ?)");
            $insert->execute([$student_id, $ekskul_id]);

            $message = "Selamat! Anda telah berhasil terdaftar dalam ekskul ini.";
            $is_success = true;
        } else {
            // Kasus di mana pengguna belum memiliki profil siswa terkait
            $message = "Profil siswa tidak ditemukan. Silakan lengkapi profil Anda terlebih dahulu.";
        }
    } catch (PDOException $e) {
        // Menangani kegagalan operasi database
        $message = "Terjadi kesalahan sistem: " . $e->getMessage();
    }
} else {
    // Validasi parameter ID yang dikirimkan melalui URL
    $message = "ID Ekskul tidak valid.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Status Pendaftaran</title>
</head>
<body>

<div class="container" style="text-align: center; padding: 40px 20px;">
    <h2>Status Pendaftaran</h2>
    <p><?php echo $message; ?></p>
    
    <div style="margin-top: 25px;">
        <a href="index.php" class="btn-daftar">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>