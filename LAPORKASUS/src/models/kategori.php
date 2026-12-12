<?php
namespace App\Models;

use App\Koneksi;
use PDO;
use PDOException;

class Kategori {
    private $db;
    private $lastError = null;

    public function __construct() {
        $this->db = Koneksi::getConnection();
    }

    public function getLastError(): ?string {
        return $this->lastError;
    }

    public function all(): array {
        try {
            $this->lastError = null;
            return $this->db->query("SELECT * FROM kategori ORDER BY poinminimal ASC, namakategori ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            return [];
        }
    }

    public function find(?int $id) {
        if (!$id) {
            return null;
        }
        try {
            $this->lastError = null;
            $stmt = $this->db->prepare("SELECT * FROM kategori WHERE idkategori = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    public function create(array $data): bool {
        try {
            $this->lastError = null;
            $poinMin = isset($data['poinminimal']) && $data['poinminimal'] !== '' ? (int) $data['poinminimal'] : 1;
            $poinMax = isset($data['poinmaksimal']) && $data['poinmaksimal'] !== '' ? (int) $data['poinmaksimal'] : 25;

            $stmt = $this->db->prepare(
                "INSERT INTO kategori (namakategori, poinminimal, poinmaksimal, keterangan)
                 VALUES (?, ?, ?, ?)"
            );
            return $stmt->execute([
                trim($data['namakategori'] ?? ''),
                $poinMin,
                $poinMax,
                trim($data['keterangan'] ?? '')
            ]);
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    public function update(?int $id, array $data): bool {
        if (!$id) {
            $this->lastError = "ID kategori tidak valid.";
            return false;
        }
        try {
            $this->lastError = null;
            $poinMin = isset($data['poinminimal']) && $data['poinminimal'] !== '' ? (int) $data['poinminimal'] : 1;
            $poinMax = isset($data['poinmaksimal']) && $data['poinmaksimal'] !== '' ? (int) $data['poinmaksimal'] : 25;

            $stmt = $this->db->prepare(
                "UPDATE kategori
                 SET namakategori = ?, poinminimal = ?, poinmaksimal = ?, keterangan = ?
                 WHERE idkategori = ?"
            );
            return $stmt->execute([
                trim($data['namakategori'] ?? ''),
                $poinMin,
                $poinMax,
                trim($data['keterangan'] ?? ''),
                $id
            ]);
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    public function delete(?int $id): bool {
        if (!$id) {
            $this->lastError = "ID kategori tidak valid.";
            return false;
        }
        try {
            $this->lastError = null;
            $stmt = $this->db->prepare("DELETE FROM kategori WHERE idkategori = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }
}