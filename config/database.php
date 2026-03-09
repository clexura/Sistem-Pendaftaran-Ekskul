<?php
/**
 * Konfigurasi koneksi database.
 * Menginisialisasi koneksi PDO untuk interaksi dengan database MySQL.
 */

$host = 'localhost';
$db   = 'db_ekskul';
$user = 'root';
$pass = '';

try {
    // Membangun koneksi ke database menggunakan driver PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    
    // Mengatur mode error ke pengecualian agar penanganan error lebih konsisten melalui blok try-catch
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Menghentikan eksekusi skrip dan memberikan notifikasi jika terjadi kegagalan koneksi ke database
    die("Koneksi ke database gagal: " . $e->getMessage());
}