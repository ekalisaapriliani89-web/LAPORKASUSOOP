<?php
namespace App\Models;

use App\Koneksi;

class Laporan {
    private $db;
    public function __construct() { $this->db = Koneksi::getConnection(); }

    public function all($idsiswa = null) {
        $sql = "SELECT l.*, s.nama AS namapelapor, s.nis, s.kelas AS kelaspelapor, 
                       j.namakasus, j.poinpelanggaran, k.namakategori
                FROM laporan l
                JOIN siswa s ON l.idsiswa = s.idsiswa
                JOIN jeniskasus j ON l.idjeniskasus = j.idjeniskasus
                JOIN kategori k ON j.idkategori = k.idkategori";
        if ($idsiswa !== null) {
            $sql .= " WHERE l.idsiswa = ? ORDER BY l.createdat DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$idsiswa]);
            return $stmt->fetchAll();
        }
        $sql .= " ORDER BY l.createdat DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT l.*, s.nama AS namapelapor, s.nis, s.kelas AS kelaspelapor, 
                                           j.namakasus, j.poinpelanggaran, k.namakategori
                                    FROM laporan l
                                    JOIN siswa s ON l.idsiswa = s.idsiswa
                                    JOIN jeniskasus j ON l.idjeniskasus = j.idjeniskasus
                                    JOIN kategori k ON j.idkategori = k.idkategori
                                    WHERE l.idlaporan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO laporan (kodelaporan, iduser, idsiswa, idjeniskasus, namaterlapor, kelasterlapor, tanggalkejadian, lokasikejadian, kronologi, buktifoto, isanonim, statuslaporan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'menunggu')");
        return $stmt->execute([
            $data['kodelaporan'],
            $data['iduser'] ?? null,
            $data['idsiswa'],
            $data['idjeniskasus'],
            $data['namaterlapor'],
            $data['kelasterlapor'],
            $data['tanggalkejadian'],
            $data['lokasikejadian'],
            $data['kronologi'],
            $data['buktifoto'],
            $data['isanonim']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE laporan SET idjeniskasus=?, namaterlapor=?, kelasterlapor=?, tanggalkejadian=?, lokasikejadian=?, kronologi=?, buktifoto=?, isanonim=?, statuslaporan=? WHERE idlaporan=?");
        return $stmt->execute([
            $data['idjeniskasus'], $data['namaterlapor'], $data['kelasterlapor'],
            $data['tanggalkejadian'], $data['lokasikejadian'], $data['kronologi'],
            $data['buktifoto'], $data['isanonim'], $data['statuslaporan'], $id
        ]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE laporan SET statuslaporan = ? WHERE idlaporan = ?");
        return $stmt->execute([$status, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM laporan WHERE idlaporan = ?");
        return $stmt->execute([$id]);
    }

    public function getRekapBulanan($bulan, $tahun) {
        $stmt = $this->db->prepare("SELECT l.*, s.nama AS namapelapor, j.namakasus, j.poinpelanggaran, k.namakategori
                                    FROM laporan l
                                    JOIN siswa s ON l.idsiswa = s.idsiswa
                                    JOIN jeniskasus j ON l.idjeniskasus = j.idjeniskasus
                                    JOIN kategori k ON j.idkategori = k.idkategori
                                    WHERE MONTH(l.tanggalkejadian) = ? AND YEAR(l.tanggalkejadian) = ?
                                    ORDER BY l.tanggalkejadian ASC");
        $stmt->execute([$bulan, $tahun]);
        return $stmt->fetchAll();
    }

    public function getRekapTahunan($tahun) {
        $stmt = $this->db->prepare("SELECT l.*, s.nama AS namapelapor, j.namakasus, j.poinpelanggaran, k.namakategori
                                    FROM laporan l
                                    JOIN siswa s ON l.idsiswa = s.idsiswa
                                    JOIN jeniskasus j ON l.idjeniskasus = j.idjeniskasus
                                    JOIN kategori k ON j.idkategori = k.idkategori
                                    WHERE YEAR(l.tanggalkejadian) = ?
                                    ORDER BY l.tanggalkejadian ASC");
        $stmt->execute([$tahun]);
        return $stmt->fetchAll();
    }
}