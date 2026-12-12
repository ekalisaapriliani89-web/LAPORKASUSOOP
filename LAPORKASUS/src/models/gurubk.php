<?php
namespace App\Models;

use App\Koneksi;

class GuruBK {
    private $db;
    public function __construct() { $this->db = Koneksi::getConnection(); }

    public function all() {
        return $this->db->query("SELECT g.*, u.nama, u.username, u.foto FROM gurubk g JOIN users u ON g.iduser = u.iduser ORDER BY g.idgurubk DESC")->fetchAll();
    }
    public function find($id) {
        $stmt = $this->db->prepare("SELECT g.*, u.nama, u.username, u.foto FROM gurubk g JOIN users u ON g.iduser = u.iduser WHERE g.idgurubk = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findByUserId($iduser) {
        $stmt = $this->db->prepare("SELECT * FROM gurubk WHERE iduser = ?");
        $stmt->execute([$iduser]);
        return $stmt->fetch();
    }
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO gurubk (iduser, nip, nohp, jabatan) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['iduser'], $data['nip'], $data['nohp'], $data['jabatan']]);
    }
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE gurubk SET iduser=?, nip=?, nohp=?, jabatan=? WHERE idgurubk=?");
        return $stmt->execute([$data['iduser'], $data['nip'], $data['nohp'], $data['jabatan'], $id]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM gurubk WHERE idgurubk = ?");
        return $stmt->execute([$id]);
    }
}