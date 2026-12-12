<?php
namespace App\Models;

use App\Koneksi;

class Siswa {
    private $db;
    public function __construct() { $this->db = Koneksi::getConnection(); }

    public function all() {
        return $this->db->query("SELECT * FROM siswa ORDER BY nama ASC")->fetchAll();
    }
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE idsiswa = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findByNis($nis) {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE nis = ?");
        $stmt->execute([$nis]);
        return $stmt->fetch();
    }
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO siswa (nis, nama, kelas, jurusan, jeniskelamin, nohp, password, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nis'], $data['nama'], $data['kelas'], $data['jurusan'],
            $data['jeniskelamin'], $data['nohp'], $data['password'], $data['foto']
        ]);
    }
    public function update($id, $data) {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("UPDATE siswa SET nis=?, nama=?, kelas=?, jurusan=?, jeniskelamin=?, nohp=?, password=?, foto=? WHERE idsiswa=?");
            return $stmt->execute([
                $data['nis'], $data['nama'], $data['kelas'], $data['jurusan'],
                $data['jeniskelamin'], $data['nohp'], $data['password'], $data['foto'], $id
            ]);
        }
        $stmt = $this->db->prepare("UPDATE siswa SET nis=?, nama=?, kelas=?, jurusan=?, jeniskelamin=?, nohp=?, foto=? WHERE idsiswa=?");
        return $stmt->execute([
            $data['nis'], $data['nama'], $data['kelas'], $data['jurusan'],
            $data['jeniskelamin'], $data['nohp'], $data['foto'], $id
        ]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM siswa WHERE idsiswa = ?");
        return $stmt->execute([$id]);
    }
}