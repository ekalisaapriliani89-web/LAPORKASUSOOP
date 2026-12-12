<?php

namespace App\Controllers;

use App\Koneksi;
use PDO;
use Throwable;

class SiswaController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Koneksi::getConnection();
    }

    public function __call(string $name, array $arguments)
    {
        $normalized = strtolower(str_replace(['_', '-'], '', $name));
        if ($normalized === 'updatepoinmanual') {
            $this->updatePoinManual();
            return;
        }

        $_SESSION['error'] = "Aksi '{$name}' pada Data Siswa tidak ditemukan.";
        header("Location: index.php?page=siswa");
        exit;
    }

    private function normalizeName(string $name): string
    {
        $clean = preg_replace('/\s+/u', ' ', trim($name));
        return mb_strtolower((string) $clean, 'UTF-8');
    }

    private function resolveViewPath(string $relativeView): string
    {
        $baseDir = __DIR__ . '/../../views/';
        $path1 = $baseDir . $relativeView;
        if (file_exists($path1)) {
            return $path1;
        }

        $parts = explode('/', $relativeView);
        if (count($parts) >= 2) {
            $parts[0] = strtolower($parts[0]);
            $path2 = $baseDir . implode('/', $parts);
            if (file_exists($path2)) {
                return $path2;
            }
        }

        return $path1;
    }

    private function getPoinKasusSiswa(array $siswa): int
    {
        $idSiswa  = (int) ($siswa['idsiswa'] ?? 0);
        $namaNorm = $this->normalizeName((string) ($siswa['nama'] ?? ''));

        if ($idSiswa <= 0 && $namaNorm === '') {
            return 0;
        }

        $poin = 0;

        try {
            $stmt = $this->db->query("
                SELECT l.idsiswa,
                       l.namaterlapor,
                       COALESCE(jk.poinpelanggaran, 0) AS poin_pelanggaran
                FROM laporan l
                LEFT JOIN jeniskasus jk ON l.idjeniskasus = jk.idjeniskasus
            ");
            $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

            foreach ($rows as $lap) {
                $lapIdSiswa   = (int) ($lap['idsiswa'] ?? 0);
                $terlaporNorm = $this->normalizeName((string) ($lap['namaterlapor'] ?? ''));

                $matchById   = ($idSiswa > 0 && $lapIdSiswa === $idSiswa);
                $matchByName = ($namaNorm !== '' && $terlaporNorm !== '' && $terlaporNorm === $namaNorm);

                if ($matchById || $matchByName) {
                    $poin += (int) ($lap['poin_pelanggaran'] ?? 0);
                }
            }
        } catch (Throwable $e) {
            $poin = 0;
        }

        return max(0, $poin);
    }

    private function evaluasiTindakan(int $totalPoin): array
    {
        if ($totalPoin >= 1000) {
            return [
                'status' => 'Dikeluarkan Secara Tidak Hormat',
                'detail' => 'Poin >= 1000 (Dikeluarkan secara tidak hormat)',
                'badge'  => 'danger',
            ];
        }

        if ($totalPoin >= 500) {
            return [
                'status' => 'Panggilan Orang Tua',
                'detail' => 'Poin >= 500 (Panggilan orang tua)',
                'badge'  => 'warning',
            ];
        }

        return [
            'status' => 'Pembinaan / Catatan Kasus',
            'detail' => 'Poin di bawah 500 (Pembinaan & pemantauan)',
            'badge'  => 'secondary',
        ];
    }

    public function index(): void
    {
        $title = "Data Siswa";

        try {
            $stmt = $this->db->query("SELECT * FROM siswa ORDER BY idsiswa DESC");
            $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        } catch (Throwable $e) {
            $rows = [];
            $_SESSION['error'] = "Gagal memuat data siswa: " . $e->getMessage();
        }

        $siswaList = [];
        foreach ($rows as $row) {
            $idSiswa    = (int) ($row['idsiswa'] ?? 0);
            $poinKasus  = $this->getPoinKasusSiswa($row);
            $poinManual = (int) ($_SESSION['poin_manual_siswa'][$idSiswa] ?? 0);
            $totalPoin  = $poinKasus + $poinManual;
            $tindakan   = $this->evaluasiTindakan($totalPoin);

            $row['poin_kasus']      = $poinKasus;
            $row['poin_manual']     = $poinManual;
            $row['total_poin']      = $totalPoin;
            $row['tindakan_status'] = $tindakan['status'];
            $row['tindakan_detail'] = $tindakan['detail'];
            $row['tindakan_badge']  = $tindakan['badge'];

            $siswaList[] = $row;
        }

        $viewPath = $this->resolveViewPath('Siswa/index.php');
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View tidak ditemukan: " . htmlspecialchars($viewPath);
        }
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        $title = "Tambah Data Siswa";
        $viewPath = $this->resolveViewPath('Siswa/create.php');
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View tidak ditemukan: " . htmlspecialchars($viewPath);
        }
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=siswa&action=create");
            exit;
        }

        $nis          = trim((string) ($_POST['nis'] ?? ''));
        $nama         = trim((string) ($_POST['nama'] ?? ''));
        $kelas        = trim((string) ($_POST['kelas'] ?? ''));
        $jurusan      = trim((string) ($_POST['jurusan'] ?? ''));
        $jenisKelamin = trim((string) ($_POST['jeniskelamin'] ?? 'L'));
        $noHp         = trim((string) ($_POST['nohp'] ?? ''));
        $passwordRaw  = (string) ($_POST['password'] ?? '');

        if ($nis === '' || $nama === '' || $kelas === '' || $jurusan === '' || $passwordRaw === '') {
            $_SESSION['error'] = "NIS, Nama, Kelas, Jurusan, dan Password wajib diisi.";
            header("Location: index.php?page=siswa&action=create");
            exit;
        }

        $fotoName = null;
        if (!empty($_FILES['foto']['name']) && (int) ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmpPath = (string) $_FILES['foto']['tmp_name'];
            $ext     = strtolower(pathinfo((string) $_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (in_array($ext, $allowed, true)) {
                $uploadDir = __DIR__ . '/../../uploads/siswa/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fotoName = 'siswa_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                move_uploaded_file($tmpPath, $uploadDir . $fotoName);
            }
        }

        $passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);

        try {
            $stmt = $this->db->prepare("
                INSERT INTO siswa (nis, nama, kelas, jurusan, jeniskelamin, nohp, password, foto)
                VALUES (:nis, :nama, :kelas, :jurusan, :jeniskelamin, :nohp, :password, :foto)
            ");
            $stmt->execute([
                ':nis'          => $nis,
                ':nama'         => $nama,
                ':kelas'        => $kelas,
                ':jurusan'      => $jurusan,
                ':jeniskelamin' => $jenisKelamin,
                ':nohp'         => $noHp,
                ':password'     => $passwordHash,
                ':foto'         => $fotoName,
            ]);

            $_SESSION['success'] = "Data siswa berhasil ditambahkan.";
            header("Location: index.php?page=siswa");
            exit;
        } catch (Throwable $e) {
            $_SESSION['error'] = "Gagal menyimpan data siswa: " . $e->getMessage();
            header("Location: index.php?page=siswa&action=create");
            exit;
        }
    }

    public function updatePoinManual(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idSiswa    = (int) ($_POST['idsiswa'] ?? 0);
            $poinManual = (int) ($_POST['poin_manual'] ?? 0);

            if ($idSiswa > 0) {
                $_SESSION['poin_manual_siswa'][$idSiswa] = $poinManual;
                $_SESSION['success'] = "Poin manual siswa berhasil diperbarui.";
            }
        }

        header("Location: index.php?page=siswa");
        exit;
    }
}