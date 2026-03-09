<?php
namespace App\Models;

/**
 * Kelas abstrak dasar untuk entitas pengguna dalam sistem.
 * Kelas ini mendefinisikan atribut umum bagi seluruh tipe pengguna 
 * dan memaksa kelas turunan untuk mengimplementasikan fungsionalitas khusus.
 */
abstract class User {
    /** @var int ID unik pengguna */
    protected $id;
    
    /** @var string Nama pengguna */
    protected $username;
    
    /** @var string Peran atau hak akses pengguna */
    protected $role;

    /**
     * @param int $id ID unik pengguna.
     * @param string $username Nama pengguna.
     * @param string $role Peran dalam sistem.
     */
    public function __construct($id, $username, $role) {
        $this->id = $id;
        $this->username = $username;
        $this->role = $role;
    }

    /**
     * Metode abstrak yang wajib diimplementasikan oleh kelas turunan.
     * Digunakan untuk menampilkan menu spesifik sesuai peran (polymorphism).
     * * @return string Antarmuka menu yang sesuai dengan peran pengguna.
     */
    abstract public function tampilkanMenu(): string;
}