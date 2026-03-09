<?php

/**
 * Registrasi autoloader untuk memuat kelas secara otomatis.
 * Fungsi ini memetakan namespace kelas ke lokasi file dalam direktori proyek.
 */
spl_autoload_register(function ($class) {
    // Mengonversi namespace menjadi struktur direktori yang sesuai dengan sistem file
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    
    // Memeriksa keberadaan file sebelum melakukan pemanggilan
    if (file_exists($file)) {
        require_once $file;
    }
});