<?php
namespace App\Interfaces;

/**
 * Kontrak untuk fitur pencetakan dokumen bukti.
 * Kelas apa pun yang mengimplementasikan interface ini wajib memiliki logika untuk mengunduh bukti dalam format PDF.
 */
interface CetakBukti {
    /**
     * Menghasilkan logika atau path untuk proses pengunduhan bukti pendaftaran.
     *
     * @return string Mengembalikan path file atau referensi dokumen PDF yang siap diunduh.
     */
    public function unduhPDF(): string;
}