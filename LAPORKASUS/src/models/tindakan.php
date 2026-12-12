<?php

namespace App\Models;

use App\Koneksi;
use PDO;

class Tindakan
{
    private PDO $db;
    private ?array $allowedStatuses = null;

    public function __construct()
    {
        $this->db = Koneksi::getConnection();
    }

    private function getAllowedStatuses(): array
    {
        if ($this->allowedStatuses !== null) {
            return $this->allowedStatuses;
        }

        $stmt = $this->db->query("SHOW COLUMNS FROM tindakan LIKE 'statustindakan'");
        $col  = $stmt->fetch(PDO::FETCH_ASSOC);
        $type = (string) ($col['Type'] ?? '');

        preg_match_all("/'((?:\\\\'|[^'])*)'/", $type, $matches);
        $values = array_map(
            static fn(string $v): string => stripslashes($v),
            $matches[1] ?? []
        );

        $this->allowedStatuses = !empty($values)
            ? $values
            : ['pembinaan', 'sp1', 'sp2', 'panggilort'];

        return $this->allowedStatuses;
    }

    private function normalizeStatusTindakan($statusInput): string
    {
        $allowed = $this->getAllowedStatuses();
        $default = $allowed[0] ?? 'pembinaan';

        $raw = trim((string) ($statusInput ?? ''));
        if ($raw === '') {
            return $default;
        }

        // Jika sudah persis sama dengan salah satu nilai ENUM di database
        if (in_array($raw, $allowed, true)) {
            return $raw;
        }

        $lower = strtolower($raw);
        foreach ($allowed as $opt) {
            if (strtolower($opt) === $lower) {
                return $opt;
            }
        }

        // Pemetaan alias umum ke target kunci logis
        $aliasToKey = [
            'pembinaan'           => 'pembinaan',
            'pembinaan langsung'  => 'pembinaan',
            'dalam proses'        => 'pembinaan',
            'proses'              => 'pembinaan',
            'selesai'             => 'pembinaan',
            'sp1'                 => 'sp1',
            'sp 1'                => 'sp1',
            'surat peringatan 1'  => 'sp1',
            'sp2'                 => 'sp2',
            'sp 2'                => 'sp2',
            'surat peringatan 2'  => 'sp2',
            'panggilort'          => 'panggilort',
            'panggil ortu'        => 'panggilort',
            'panggilanortu'       => 'panggilort',
            'panggilan ortu'      => 'panggilort',
            'panggilan orang tua' => 'panggilort',
        ];

        $targetKey = $aliasToKey[$lower] ?? 'pembinaan';

        foreach ($allowed as $opt) {
            $optLower = strtolower($opt);
            if ($targetKey === 'panggilort' && (str_contains($optLower, 'panggil') || str_contains($optLower, 'ortu'))) {
                return $opt;
            }
            if ($optLower === $targetKey) {
                return $opt;
            }
        }

        return $default;
    }

    private function resolveStatus(array $data): string
    {
        $rawStatus = '';
        if (isset($data['statustindakan']) && trim((string) $data['statustindakan']) !== '') {
            $rawStatus = $data['statustindakan'];
        } elseif (isset($data['status']) && trim((string) $data['status']) !== '') {
            $rawStatus = $data['status'];
        }

        return $this->normalizeStatusTindakan($rawStatus);
    }

    public function all(): array
    {
        return $this->db->query("SELECT t.*, l.kodelaporan, l.namaterlapor, l.kelasterlapor, u.nama AS namagurubk
                                 FROM tindakan t
                                 JOIN laporan l ON t.idlaporan = l.idlaporan
                                 JOIN gurubk g ON t.idgurubk = g.idgurubk
                                 JOIN users u ON g.iduser = u.iduser
                                 ORDER BY t.createdat DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT t.*, l.kodelaporan, l.namaterlapor, l.kelasterlapor, l.kronologi, u.nama AS namagurubk
                                    FROM tindakan t
                                    JOIN laporan l ON t.idlaporan = l.idlaporan
                                    JOIN gurubk g ON t.idgurubk = g.idgurubk
                                    JOIN users u ON g.iduser = u.iduser
                                    WHERE t.idtindakan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool
    {
        $tanggal   = !empty($data['tanggaltindakan']) ? $data['tanggaltindakan'] : (!empty($data['tanggal']) ? $data['tanggal'] : date('Y-m-d'));
        $keputusan = (string) ($data['keputusansanksi'] ?? ($data['keputusan'] ?? ''));
        $catatan   = (string) ($data['catatansaksi'] ?? ($data['catatan'] ?? ''));
        $status    = $this->resolveStatus($data);

        $stmt = $this->db->prepare("INSERT INTO tindakan (idlaporan, idgurubk, tanggaltindakan, keputusansanksi, catatansaksi, statustindakan) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['idlaporan'] ?? null,
            $data['idgurubk'] ?? null,
            $tanggal,
            $keputusan,
            $catatan,
            $status,
        ]);
    }

    public function update($id, array $data): bool
    {
        $tanggal   = !empty($data['tanggaltindakan']) ? $data['tanggaltindakan'] : (!empty($data['tanggal']) ? $data['tanggal'] : date('Y-m-d'));
        $keputusan = (string) ($data['keputusansanksi'] ?? ($data['keputusan'] ?? ''));
        $catatan   = (string) ($data['catatansaksi'] ?? ($data['catatan'] ?? ''));
        $status    = $this->resolveStatus($data);

        $stmt = $this->db->prepare("UPDATE tindakan SET idlaporan=?, idgurubk=?, tanggaltindakan=?, keputusansanksi=?, catatansaksi=?, statustindakan=? WHERE idtindakan=?");
        return $stmt->execute([
            $data['idlaporan'] ?? null,
            $data['idgurubk'] ?? null,
            $tanggal,
            $keputusan,
            $catatan,
            $status,
            $id,
        ]);
    }

    public function delete($id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tindakan WHERE idtindakan = ?");
        return $stmt->execute([$id]);
    }
}