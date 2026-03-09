<?php
/**
 * Logika Logout Pengguna.
 * Menghapus sesi aktif dan mengarahkan pengguna kembali ke halaman login.
 */

session_start();

// Menghapus seluruh data sesi yang tersimpan di server
session_destroy(); 

// Mengalihkan pengguna kembali ke halaman utama login setelah logout berhasil
header("Location: login.php"); 
exit;