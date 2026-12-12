<?php
namespace App\Controllers;

use App\Models\Laporan;

class RekapController {
    private $model;
    public function __construct() { $this->model = new Laporan(); }

    public function rekapBulanan() {
        $title = "Rekap Laporan Bulanan";
        $bulan = $_GET['bulan'] ?? date('m');
        $tahun = $_GET['tahun'] ?? date('Y');
        $dataRekap = $this->model->getRekapBulanan($bulan, $tahun);
        require __DIR__ . '/../../views/Rekap/rekapbulanan.php';
    }
    public function cetakBulanan() {
        $bulan = $_GET['bulan'] ?? date('m');
        $tahun = $_GET['tahun'] ?? date('Y');
        $dataRekap = $this->model->getRekapBulanan($bulan, $tahun);
        require __DIR__ . '/../../views/Rekap/cetakbulanan.php';
    }
    public function rekapTahunan() {
        $title = "Rekap Laporan Tahunan";
        $tahun = $_GET['tahun'] ?? date('Y');
        $dataRekap = $this->model->getRekapTahunan($tahun);
        require __DIR__ . '/../../views/Rekap/rekaptahunan.php';
    }
    public function cetakTahunan() {
        $tahun = $_GET['tahun'] ?? date('Y');
        $dataRekap = $this->model->getRekapTahunan($tahun);
        require __DIR__ . '/../../views/Rekap/cetaktahunan.php';
    }
}