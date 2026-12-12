<?php

namespace App\Controllers;

use App\Koneksi;
use App\Models\Tindakan;
use App\Models\Laporan;
use App\Models\GuruBK;
use PDO;
use PDOException;

class TindakanController
{
    private Tindakan $model;
    private PDO $db;

    public function __construct()
    {
        $this->model = new Tindakan();
        $this->db = Koneksi::getConnection();
    }

    private function evaluateTindakanPoin(int $totalPoin): array
    {
        if ($totalPoin >= 1000) {
            return [
                'status' => 'Dikeluarkan Secara Tidak Hormat',
                'detail' => 'Poin mencapai >= 1000 (Dikeluarkan dari sekolah secara tidak hormat)',
            ];
        }

        if ($totalPoin >= 500) {
            return [
                'status' => 'Panggilan Orang Tua',
                'detail' => 'Poin mencapai >= 500 (Panggilan orang tua)',
            ];
        }

        return [
            'status' => 'Pembinaan / Catatan Kasus',
            'detail' => 'Poin di bawah 500 (Pembinaan & pemantauan)',
        ];
    }

    private function getSiswaTotalPoin(?int $idSiswa): array
    {
        $idSiswa = (int) ($idSiswa ?? 0);
        $poinKasus = 0;

        if ($idSiswa > 0) {
            $queries = [
                "SELECT COALESCE(SUM(COALESCE(NULLIF(l.poin, 0), jk.poin, 0)), 0) AS total_poin
                 FROM laporan l
                 LEFT JOIN jeniskasus jk ON l.idjeniskasus = jk.idjeniskasus
                 WHERE l.idsiswa = :idsiswa",
                "SELECT COALESCE(SUM(COALESCE(l.poin, 0)), 0) AS total_poin
                 FROM laporan l
                 WHERE l.idsiswa = :idsiswa",
            ];

            foreach ($queries as $sql) {
                try {
                    $stmt = $this->db->prepare($sql);
                    $stmt->execute([':idsiswa' => $idSiswa]);
                    $poinKasus = (int) ($stmt->fetchColumn() ?? 0);
                    break;
                } catch (PDOException $e) {
                    // Coba query berikutnya jika struktur kolom berbeda
                }
            }
        }

        $poinManual = (int) ($_SESSION['poin_manual_siswa'][$idSiswa] ?? 0);
        $totalPoin  = $poinKasus + $poinManual;
        $evaluasi   = $this->evaluateTindakanPoin($totalPoin);

        return [
            'idsiswa'          => $idSiswa,
            'poin_kasus'       => $poinKasus,
            'poin_manual'      => $poinManual,
            'total_poin'       => $totalPoin,
            'tindakan_otomatis'=> $evaluasi['status'],
            'tindakan_detail'  => $evaluasi['detail'],
        ];
    }

    public function index(): void
    {
        $title = "Tindakan & Sanksi BK";
        $tindakanList = $this->model->all();
        require __DIR__ . '/../../views/Tindakan/index.php';
    }

    public function create(): void
    {
        $title = "Beri Tindakan / Sanksi";
        $laporanList = (new Laporan())->all();
        $guruList = (new GuruBK())->all();
        $guruBKList = $guruList;
        $selectedLaporan = $_GET['idlaporan'] ?? null;

        $selectedLaporanRow = null;
        $infoPoinSiswa = null;

        if ($selectedLaporan !== null && $selectedLaporan !== '') {
            foreach ($laporanList as $lap) {
                $lapId = (string) ($lap['idlaporan'] ?? $lap['id'] ?? '');
                if ($lapId === (string) $selectedLaporan) {
                    $selectedLaporanRow = $lap;
                    if (!empty($lap['idsiswa'])) {
                        $infoPoinSiswa = $this->getSiswaTotalPoin((int) $lap['idsiswa']);
                    }
                    break;
                }
            }
        }

        require __DIR__ . '/../../views/Tindakan/create.php';
    }

    public function store(): void
    {
        $idLaporan = $_POST['idlaporan'] ?? null;

        if (!empty($_POST['poin_manual']) && is_numeric($_POST['poin_manual']) && !empty($idLaporan)) {
            $stmtLap = $this->db->prepare("SELECT idsiswa FROM laporan WHERE idlaporan = :id LIMIT 1");
            $stmtLap->execute([':id' => $idLaporan]);
            $idSiswa = (int) ($stmtLap->fetchColumn() ?? 0);
            if ($idSiswa > 0) {
                $_SESSION['poin_manual_siswa'][$idSiswa] = (int) $_POST['poin_manual'];
            }
        }

        $this->model->create($_POST);
        if (!empty($idLaporan)) {
            (new Laporan())->updateStatus($idLaporan, 'selesai');
        }

        $msg = "Tindakan sanksi berhasil dicatat dan laporan diselesaikan.";
        if (!empty($idLaporan)) {
            $stmtLap = $this->db->prepare("SELECT idsiswa FROM laporan WHERE idlaporan = :id LIMIT 1");
            $stmtLap->execute([':id' => $idLaporan]);
            $idSiswa = (int) ($stmtLap->fetchColumn() ?? 0);
            if ($idSiswa > 0) {
                $info = $this->getSiswaTotalPoin($idSiswa);
                $msg .= " Total poin siswa: {$info['total_poin']} ({$info['tindakan_otomatis']}).";
            }
        }

        $_SESSION['success'] = $msg;
        header("Location: index.php?page=tindakan");
        exit;
    }

    public function edit($id): void
    {
        $title = "Edit Tindakan Sanksi";
        $tindakan = $this->model->find($id);
        $laporanList = (new Laporan())->all();
        $guruList = (new GuruBK())->all();
        $guruBKList = $guruList;
        require __DIR__ . '/../../views/Tindakan/edit.php';
    }

    public function update($id): void
    {
        $this->model->update($id, $_POST);
        $_SESSION['success'] = "Data tindakan berhasil diperbarui.";
        header("Location: index.php?page=tindakan");
        exit;
    }

    public function show($id): void
    {
        $title = "Detail Tindakan Sanksi";
        $tindakan = $this->model->find($id);
        require __DIR__ . '/../../views/Tindakan/show.php';
    }

    public function delete($id): void
    {
        $this->model->delete($id);
        $_SESSION['success'] = "Data tindakan berhasil dihapus.";
        header("Location: index.php?page=tindakan");
        exit;
    }
}