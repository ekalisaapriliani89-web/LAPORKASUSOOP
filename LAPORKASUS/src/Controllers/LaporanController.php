<?php
namespace App\Controllers;

use App\Models\Laporan;
use App\Models\JenisKasus;

class LaporanController {
    private $model;
    public function __construct() { $this->model = new Laporan(); }

    public function index() {
        $title = "Daftar Laporan Kasus";
        $idsiswa = ($_SESSION['role'] === 'siswa') ? $_SESSION['id'] : null;
        $laporanList = $this->model->all($idsiswa);
        require __DIR__ . '/../../views/Laporan/index.php';
    }
    public function create() {
        $title = "Buat Laporan Kasus";
        $jenisList = (new JenisKasus())->all();
        require __DIR__ . '/../../views/Laporan/create.php';
    }
    public function store() {
        $bukti = $this->uploadBukti();
        $kode = "LPR-" . date("Ymd") . "-" . rand(100, 999);
        $idsiswa = ($_SESSION['role'] === 'siswa') ? $_SESSION['id'] : ($_POST['idsiswa'] ?? null);
        // Jika kolom iduser di tabel laporan NOT NULL dan berelasi ke tabel users,
        // gunakan iduser dari session jika ada, atau fallback ke iduser valid di tabel users (misal: 1)
        $iduser = $_SESSION['iduser'] ?? 1;

        $this->model->create([
            'kodelaporan'     => $kode,
            'iduser'          => $iduser,
            'idsiswa'         => $idsiswa,
            'idjeniskasus'    => $_POST['idjeniskasus'],
            'namaterlapor'    => $_POST['namaterlapor'],
            'kelasterlapor'   => $_POST['kelasterlapor'],
            'tanggalkejadian' => $_POST['tanggalkejadian'],
            'lokasikejadian'  => $_POST['lokasikejadian'],
            'kronologi'       => $_POST['kronologi'],
            'buktifoto'       => $bukti,
            'isanonim'        => isset($_POST['isanonim']) ? 1 : 0
        ]);
        $_SESSION['success'] = "Laporan berhasil dikirim dengan kode: $kode";
        header("Location: index.php?page=laporan");
        exit;
    }
    public function edit($id) {
        $title = "Edit / Verifikasi Laporan";
        $laporan = $this->model->find($id);
        $jenisList = (new JenisKasus())->all();
        require __DIR__ . '/../../views/Laporan/edit.php';
    }
    public function update($id) {
        $lama = $this->model->find($id);
        $bukti = $this->uploadBukti() ?: $lama['buktifoto'];
        $this->model->update($id, [
            'idjeniskasus'    => $_POST['idjeniskasus'],
            'namaterlapor'    => $_POST['namaterlapor'],
            'kelasterlapor'   => $_POST['kelasterlapor'],
            'tanggalkejadian' => $_POST['tanggalkejadian'],
            'lokasikejadian'  => $_POST['lokasikejadian'],
            'kronologi'       => $_POST['kronologi'],
            'buktifoto'       => $bukti,
            'isanonim'        => isset($_POST['isanonim']) ? 1 : 0,
            'statuslaporan'   => $_POST['statuslaporan'] ?? $lama['statuslaporan']
        ]);
        $_SESSION['success'] = "Laporan berhasil diperbarui.";
        header("Location: index.php?page=laporan");
        exit;
    }
    public function show($id) {
        $title = "Detail Laporan Kasus";
        $laporan = $this->model->find($id);
        require __DIR__ . '/../../views/Laporan/show.php';
    }
    public function delete($id) {
        $this->model->delete($id);
        $_SESSION['success'] = "Laporan berhasil dihapus.";
        header("Location: index.php?page=laporan");
        exit;
    }
    private function uploadBukti() {
        if (!empty($_FILES['buktifoto']['name'])) {
            $dir = __DIR__ . "/../../assets/images/bukti_kasus/";
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $namaFile = time() . '_' . basename($_FILES['buktifoto']['name']);
            move_uploaded_file($_FILES['buktifoto']['tmp_name'], $dir . $namaFile);
            return $namaFile;
        }
        return null;
    }
}