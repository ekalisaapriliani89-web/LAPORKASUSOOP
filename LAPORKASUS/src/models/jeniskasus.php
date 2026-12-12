<?php
namespace App\Models;

use App\Koneksi;

class JenisKasus {
    private $db;
    public function __construct() { $this->db = Koneksi::getConnection(); }

    public function all() {
        return $this->db->query("SELECT j.*, k.namakategori FROM jeniskasus j JOIN kategori k ON j.idkategori = k.idkategori ORDER BY j.poinpelanggaran ASC")->fetchAll();
    }
    public function find($id) {
        $stmt = $this->db->prepare("SELECT j.*, k.namakategori FROM jeniskasus j JOIN kategori k ON j.idkategori = k.idkategori WHERE j.idjeniskasus = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO jeniskasus (idkategori, namakasus, poinpelanggaran, deskripsi) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['idkategori'], $data['namakasus'], $data['poinpelanggaran'], $data['deskripsi']]);
    }
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE jeniskasus SET idkategori=?, namakasus=?, poinpelanggaran=?, deskripsi=? WHERE idjeniskasus=?");
        return $stmt->execute([$data['idkategori'], $data['namakasus'], $data['poinpelanggaran'], $data['deskripsi'], $id]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM jeniskasus WHERE idjeniskasus = ?");
        return $stmt->execute([$id]);
    }
}