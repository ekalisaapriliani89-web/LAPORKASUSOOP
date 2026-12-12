<?php
namespace App\Controllers;

use App\Models\JenisKasus;

class LandingController {
    public function home() {
        $title = "Beranda - Sistem Lapor Kasus Sekolah";
        require __DIR__ . '/../../views/Landing/home.php';
    }
    public function tatatertib() {
        $title = "Tata Tertib & Poin Pelanggaran";
        $daftarKasus = (new JenisKasus())->all();
        require __DIR__ . '/../../views/Landing/tatatertib.php';
    }
    public function kontak() {
        $title = "Kontak Darurat BK";
        require __DIR__ . '/../../views/Landing/kontak.php';
    }
    public function tentang() {
        $title = "Tentang Aplikasi";
        require __DIR__ . '/../../views/Landing/tentang.php';
    }
}