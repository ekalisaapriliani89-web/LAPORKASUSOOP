<?php
namespace App\Models;

use App\Koneksi;
use PDO;

class User {
    private $db;
    public function __construct() { $this->db = Koneksi::getConnection(); }

    public function all() {
        return $this->db->query("SELECT * FROM users ORDER BY iduser DESC")->fetchAll();
    }
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE iduser = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO users (nama, username, password, role, foto) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$data['nama'], $data['username'], $data['password'], $data['role'], $data['foto']]);
    }
    public function update($id, $data) {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("UPDATE users SET nama=?, username=?, password=?, role=?, foto=? WHERE iduser=?");
            return $stmt->execute([$data['nama'], $data['username'], $data['password'], $data['role'], $data['foto'], $id]);
        }
        $stmt = $this->db->prepare("UPDATE users SET nama=?, username=?, role=?, foto=? WHERE iduser=?");
        return $stmt->execute([$data['nama'], $data['username'], $data['role'], $data['foto'], $id]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE iduser = ?");
        return $stmt->execute([$id]);
    }
}