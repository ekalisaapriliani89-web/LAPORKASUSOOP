<?php

namespace App\Controllers;

use App\Koneksi;
use App\Models\GuruBK;
use PDO;
use PDOException;

class GuruController
{
    private GuruBK $guruBKModel;
    private PDO $db;

    private const ALLOWED_JENIS_GURU = [
        'Guru BK',
        'Wali Kelas',
        'Guru Jurusan',
    ];

    public function __construct()
    {
        $this->guruBKModel = new GuruBK();
        $this->db = Koneksi::getConnection();
    }

    private function formatJabatan(string $jenisGuru, string $keterangan): string
    {
        $jenisGuru = in_array($jenisGuru, self::ALLOWED_JENIS_GURU, true) ? $jenisGuru : 'Guru BK';
        $keterangan = trim($keterangan);

        if ($keterangan !== '') {
            return $jenisGuru . ' - ' . $keterangan;
        }

        return $jenisGuru;
    }

    private function resolveOrCreateUserId(string $namaGuru, string $nip, ?int $existingUserId = null): int
    {
        $namaClean = trim($namaGuru);
        $nipClean  = trim($nip);

        // Jika sedang edit dan nama guru tidak berubah dibanding user yang terhubung, pertahankan iduser lama
        if ($existingUserId && $existingUserId > 0) {
            $stmt = $this->db->prepare("SELECT iduser, nama FROM users WHERE iduser = ? LIMIT 1");
            $stmt->execute([$existingUserId]);
            $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($currentUser) {
                if ($namaClean !== '' && strcasecmp((string) $currentUser['nama'], $namaClean) !== 0) {
                    $upd = $this->db->prepare("UPDATE users SET nama = ? WHERE iduser = ?");
                    $upd->execute([$namaClean, $existingUserId]);
                }
                return (int) $existingUserId;
            }
        }

        // Cek apakah user dengan nama persis sudah ada
        if ($namaClean !== '') {
            $stmt = $this->db->prepare("SELECT iduser FROM users WHERE nama = ? LIMIT 1");
            $stmt->execute([$namaClean]);
            $found = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($found && isset($found['iduser'])) {
                return (int) $found['iduser'];
            }
        }

        // Buat akun user baru untuk nama guru yang diinputkan
        $baseUsername = preg_replace('/[^a-z0-9_]/i', '', strtolower(str_replace(' ', '_', $namaClean ?: ('guru_' . $nipClean))));
        if ($baseUsername === '') {
            $baseUsername = 'guru_' . time();
        }
        $username = $baseUsername;
        $counter = 1;

        while (true) {
            $cek = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $cek->execute([$username]);
            if ((int) $cek->fetchColumn() === 0) {
                break;
            }
            $username = $baseUsername . '_' . $counter;
            $counter++;
        }

        $defaultPassword = password_hash('123456', PASSWORD_DEFAULT);

        try {
            $stmt = $this->db->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'gurubk')");
            $stmt->execute([$namaClean, $username, $defaultPassword]);
            return (int) $this->db->lastInsertId();
        } catch (PDOException $e) {
            // Fallback jika kolom di tabel users sedikit berbeda
            $stmt = $this->db->prepare("INSERT INTO users (nama, username, password) VALUES (?, ?, ?)");
            $stmt->execute([$namaClean, $username, $defaultPassword]);
            return (int) $this->db->lastInsertId();
        }
    }

    public function index(): void
    {
        $title = "Data Guru";
        $guruList = $this->guruBKModel->all();

        require __DIR__ . '/../../views/Guru/index.php';
    }

    public function create(): void
    {
        $title = "Tambah Data Guru";
        $jenisGuruOptions = self::ALLOWED_JENIS_GURU;

        require __DIR__ . '/../../views/Guru/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=guru");
            exit;
        }

        $jenisGuru  = trim((string) ($_POST['jenis_guru'] ?? 'Guru BK'));
        $nip        = trim((string) ($_POST['nip'] ?? ''));
        $namaGuru   = trim((string) ($_POST['nama'] ?? ''));
        $keterangan = trim((string) ($_POST['keterangan_tugas'] ?? ''));
        $nohp       = trim((string) ($_POST['nohp'] ?? ''));

        if ($nip === '' || $namaGuru === '') {
            $_SESSION['error'] = "NIP dan Nama Guru wajib diisi.";
            header("Location: index.php?page=guru&action=create");
            exit;
        }

        try {
            $this->db->beginTransaction();

            $iduser  = $this->resolveOrCreateUserId($namaGuru, $nip, null);
            $jabatan = $this->formatJabatan($jenisGuru, $keterangan);

            $this->guruBKModel->create([
                'iduser'  => $iduser,
                'nip'     => $nip,
                'nohp'    => $nohp,
                'jabatan' => $jabatan,
            ]);

            $this->db->commit();
            $_SESSION['success'] = "Data guru berhasil ditambahkan.";
            header("Location: index.php?page=guru");
            exit;
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $_SESSION['error'] = "Gagal menambahkan data guru: " . $e->getMessage();
            header("Location: index.php?page=guru&action=create");
            exit;
        }
    }

    public function edit(?int $id): void
    {
        if (!$id) {
            header("Location: index.php?page=guru");
            exit;
        }

        $title = "Edit Data Guru";
        $jenisGuruOptions = self::ALLOWED_JENIS_GURU;
        $guru = $this->guruBKModel->find($id);

        if (!$guru) {
            $_SESSION['error'] = "Data guru tidak ditemukan.";
            header("Location: index.php?page=guru");
            exit;
        }

        require __DIR__ . '/../../views/Guru/edit.php';
    }

    public function update(?int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$id) {
            header("Location: index.php?page=guru");
            exit;
        }

        $jenisGuru  = trim((string) ($_POST['jenis_guru'] ?? 'Guru BK'));
        $nip        = trim((string) ($_POST['nip'] ?? ''));
        $namaGuru   = trim((string) ($_POST['nama'] ?? ''));
        $keterangan = trim((string) ($_POST['keterangan_tugas'] ?? ''));
        $nohp       = trim((string) ($_POST['nohp'] ?? ''));

        if ($nip === '' || $namaGuru === '') {
            $_SESSION['error'] = "NIP dan Nama Guru wajib diisi.";
            header("Location: index.php?page=guru&action=edit&id={$id}");
            exit;
        }

        $existingGuru = $this->guruBKModel->find($id);
        if (!$existingGuru) {
            $_SESSION['error'] = "Data guru tidak ditemukan.";
            header("Location: index.php?page=guru");
            exit;
        }

        try {
            $this->db->beginTransaction();

            $existingUserId = isset($existingGuru['iduser']) ? (int) $existingGuru['iduser'] : null;
            $iduser  = $this->resolveOrCreateUserId($namaGuru, $nip, $existingUserId);
            $jabatan = $this->formatJabatan($jenisGuru, $keterangan);

            $this->guruBKModel->update($id, [
                'iduser'  => $iduser,
                'nip'     => $nip,
                'nohp'    => $nohp,
                'jabatan' => $jabatan,
            ]);

            $this->db->commit();
            $_SESSION['success'] = "Data guru berhasil diperbarui.";
            header("Location: index.php?page=guru");
            exit;
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $_SESSION['error'] = "Gagal memperbarui data guru: " . $e->getMessage();
            header("Location: index.php?page=guru&action=edit&id={$id}");
            exit;
        }
    }

    public function show(?int $id): void
    {
        if (!$id) {
            header("Location: index.php?page=guru");
            exit;
        }

        $title = "Detail Data Guru";
        $guru = $this->guruBKModel->find($id);

        if (!$guru) {
            $_SESSION['error'] = "Data guru tidak ditemukan.";
            header("Location: index.php?page=guru");
            exit;
        }

        $viewShow = __DIR__ . '/../../views/Guru/show.php';
        if (file_exists($viewShow)) {
            require $viewShow;
        } else {
            $jenisGuruOptions = self::ALLOWED_JENIS_GURU;
            require __DIR__ . '/../../views/Guru/edit.php';
        }
    }

    public function delete(?int $id): void
    {
        if (!$id) {
            header("Location: index.php?page=guru");
            exit;
        }

        try {
            $this->guruBKModel->delete($id);
            $_SESSION['success'] = "Data guru berhasil dihapus.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menghapus data guru: " . $e->getMessage();
        }

        header("Location: index.php?page=guru");
        exit;
    }
}