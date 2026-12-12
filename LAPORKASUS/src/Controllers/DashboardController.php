<?php
namespace App\Controllers;

use App\Koneksi;

class DashboardController {
    public function index() {
        $title = "Dashboard Utama";
        $db = Koneksi::getConnection();

        if ($_SESSION['role'] === 'siswa') {
            $id = $_SESSION['id'];
            $totalLaporan   = $db->query("SELECT COUNT(*) FROM laporan WHERE idsiswa = $id")->fetchColumn();
            $menunggu       = $db->query("SELECT COUNT(*) FROM laporan WHERE idsiswa = $id AND statuslaporan = 'menunggu'")->fetchColumn();
            $diproses       = $db->query("SELECT COUNT(*) FROM laporan WHERE idsiswa = $id AND statuslaporan = 'diproses'")->fetchColumn();
            $selesai        = $db->query("SELECT COUNT(*) FROM laporan WHERE idsiswa = $id AND statuslaporan = 'selesai'")->fetchColumn();
            $laporanTerbaru = $db->query("SELECT l.*, j.namakasus FROM laporan l JOIN jeniskasus j ON l.idjeniskasus = j.idjeniskasus WHERE l.idsiswa = $id ORDER BY l.createdat DESC LIMIT 5")->fetchAll();
        } else {
            $totalLaporan   = $db->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
            $menunggu       = $db->query("SELECT COUNT(*) FROM laporan WHERE statuslaporan = 'menunggu'")->fetchColumn();
            $diproses       = $db->query("SELECT COUNT(*) FROM laporan WHERE statuslaporan = 'diproses'")->fetchColumn();
            $selesai        = $db->query("SELECT COUNT(*) FROM laporan WHERE statuslaporan = 'selesai'")->fetchColumn();
            $totalSiswa     = $db->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
            $laporanTerbaru = $db->query("SELECT l.*, s.nama AS namapelapor, j.namakasus FROM laporan l JOIN siswa s ON l.idsiswa = s.idsiswa JOIN jeniskasus j ON l.idjeniskasus = j.idjeniskasus ORDER BY l.createdat DESC LIMIT 5")->fetchAll();
        }

        // Data grafik per kategori
        $grafikKategori = $db->query("SELECT k.namakategori, COUNT(l.idlaporan) AS jumlah 
                                      FROM kategori k 
                                      LEFT JOIN jeniskasus j ON k.idkategori = j.idkategori 
                                      LEFT JOIN laporan l ON j.idjeniskasus = l.idjeniskasus 
                                      GROUP BY k.idkategori")->fetchAll();

        require __DIR__ . '/../../views/Dashboard/index.php';
    }
}