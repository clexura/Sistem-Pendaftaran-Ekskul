/**
 * Mengelola interaksi pada halaman pendaftaran.
 * Menambahkan lapisan konfirmasi sebelum pengguna melakukan aksi daftar untuk mencegah kesalahan input.
 */
document.addEventListener('DOMContentLoaded', function() {
    // Memilih semua tautan yang mengarah ke proses pendaftaran (daftar.php)
    const daftarLinks = document.querySelectorAll('a[href^="daftar.php"]');

    daftarLinks.forEach(link => {
        // Memberikan listener klik untuk validasi aksi pengguna sebelum navigasi terjadi
        link.addEventListener('click', function(e) {
            // Menampilkan dialog konfirmasi kepada pengguna
            if (!confirm("Apakah Anda yakin ingin mendaftar ekskul ini?")) {
                // Membatalkan aksi navigasi jika pengguna menekan tombol 'Cancel'
                e.preventDefault();
            }
        });
    });
});