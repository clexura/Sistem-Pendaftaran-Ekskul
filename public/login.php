<?php
/**
 * Halaman Login Pengguna.
 * Menangani antarmuka login dan proses autentikasi pengguna melalui AuthController.
 */

require_once __DIR__ . '/../config/database.php'; 
require_once __DIR__ . '/../config/autoload.php';
session_start();

use App\Controllers\AuthController;

$error = "";

// Pemrosesan login dilakukan hanya setelah formulir dikirimkan (metode POST)
if (isset($_POST['submit'])) {
    $auth = new AuthController($pdo);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Validasi kredensial melalui controller autentikasi
    if ($auth->login($username, $password)) {
        // Pengalihan berbasis peran: Admin diarahkan ke dashboard khusus, pengguna lainnya ke dashboard utama
        if ($_SESSION['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        // Pesan error jika kredensial tidak cocok dengan data di database
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Login Ekskul</title>
</head>
<body>

<div class="container">
    <h2>Login Pendaftaran Ekskul</h2>
    
    <form action="login.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>
        
        <label>Password:</label>
        <input type="password" name="password" required>
        
        <button type="submit" name="submit">Masuk</button>
    </form>
</div>

</body>
</html>