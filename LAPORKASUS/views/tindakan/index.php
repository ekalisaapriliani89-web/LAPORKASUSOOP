<!-- views/Tindakan/index.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$tindakanList = is_array($tindakanList ?? null) ? $tindakanList : [];
$totalTindakan = count($tindakanList);

$pembinaanCount = 0;
foreach ($tindakanList as $item) {
    $st = strtolower(trim((string) ($item['statustindakan'] ?? $item['status'] ?? '')));
    if ($st === 'pembinaan' || str_contains($st, 'pembinaan')) {
        $pembinaanCount++;
    }
}

// Helper aman untuk menghitung poin siswa (kasus + manual) bila belum disertakan dari controller/model
$dbTindakanView = null;
if (class_exists('\App\Koneksi')) {
    try {
        $dbTindakanView = \App\Koneksi::getConnection();
    } catch (\Throwable $e) {
        $dbTindakanView = null;
    }
}

$hitungTotalPoinView = function (array $row) use ($dbTindakanView): int {
    if (isset($row['total_poin_siswa']) && is_numeric($row['total_poin_siswa'])) {
        return (int) $row['total_poin_siswa'];
    }

    $poinKasusRow = (int) ($row['poin_kasus'] ?? $row['poin'] ?? 0);
    $idSiswa      = (int) ($row['idsiswa'] ?? 0);
    $namaTerlapor = strtolower(trim((string) ($row['namaterlapor'] ?? $row['nama_siswa'] ?? '')));
    $kelasTerlapor= strtolower(trim((string) ($row['kelasterlapor'] ?? '')));

    $poinKasusTotal = $poinKasusRow;

    if ($dbTindakanView instanceof \PDO) {
        try {
            if ($idSiswa > 0) {
                $stmt = $dbTindakanView->prepare("
                    SELECT COALESCE(SUM(COALESCE(NULLIF(l.poin, 0), jk.poin, 0)), 0)
                    FROM laporan l
                    LEFT JOIN jeniskasus jk ON l.idjeniskasus = jk.idjeniskasus
                    WHERE l.idsiswa = :idsiswa
                ");
                $stmt->execute([':idsiswa' => $idSiswa]);
                $sumDb = (int) ($stmt->fetchColumn() ?? 0);
                if ($sumDb > 0) {
                    $poinKasusTotal = $sumDb;
                }
            } elseif ($namaTerlapor !== '') {
                if ($kelasTerlapor !== '') {
                    $stmt = $dbTindakanView->prepare("
                        SELECT COALESCE(SUM(COALESCE(NULLIF(l.poin, 0), jk.poin, 0)), 0)
                        FROM laporan l
                        LEFT JOIN jeniskasus jk ON l.idjeniskasus = jk.idjeniskasus
                        WHERE LOWER(TRIM(l.namaterlapor)) = :nama
                          AND (LOWER(TRIM(l.kelasterlapor)) = :kelas OR l.kelasterlapor IS NULL OR l.kelasterlapor = '')
                    ");
                    $stmt->execute([':nama' => $namaTerlapor, ':kelas' => $kelasTerlapor]);
                    $sumDb = (int) ($stmt->fetchColumn() ?? 0);
                } else {
                    $stmt = $dbTindakanView->prepare("
                        SELECT COALESCE(SUM(COALESCE(NULLIF(l.poin, 0), jk.poin, 0)), 0)
                        FROM laporan l
                        LEFT JOIN jeniskasus jk ON l.idjeniskasus = jk.idjeniskasus
                        WHERE LOWER(TRIM(l.namaterlapor)) = :nama
                    ");
                    $stmt->execute([':nama' => $namaTerlapor]);
                    $sumDb = (int) ($stmt->fetchColumn() ?? 0);
                }

                if ($sumDb > 0) {
                    $poinKasusTotal = $sumDb;
                }
            }
        } catch (\Throwable $e) {
            // Gunakan nilai poin yang tersedia jika query gagal
        }
    }

    $poinManual = 0;
    if ($idSiswa > 0 && isset($_SESSION['poin_manual_siswa'][$idSiswa])) {
        $poinManual = (int) $_SESSION['poin_manual_siswa'][$idSiswa];
    }

    return max(0, $poinKasusTotal + $poinManual);
};
?>

<style>
    :root {
        --g4-void: #070609;
        --g4-plum: #1b1022;
        --g4-umber: #2e1d14;
        --g4-silver: #f5f3f8;
        --g4-lavender-silver: #d4cedc;
        --g4-warm-gold: #e6c388;
        --g4-muted: rgba(245, 243, 248, 0.72);
        --g4-border: rgba(245, 243, 248, 0.12);
        --g4-top-grad: rgba(230, 195, 136, 0.38);
    }

    .tindakan-g4-card {
        position: relative;
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, rgba(7, 6, 9, 0.96) 0%, rgba(27, 16, 34, 0.95) 52%, rgba(46, 29, 20, 0.96) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        color: var(--g4-silver);
        border-radius: 24px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 28px 65px rgba(0, 0, 0, 0.82),
            inset 0 1px 1px rgba(245, 243, 248, 0.16);
        overflow: hidden;
    }

    .text-tindakan-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .tindakan-count-pill {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.25) 0%, rgba(230, 195, 136, 0.15) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.35);
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .tindakan-filter-chip {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.24);
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tindakan-filter-chip.active,
    .tindakan-filter-chip:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.34) 0%, rgba(230, 195, 136, 0.2) 100%);
        color: var(--g4-warm-gold);
        border-color: var(--g4-warm-gold);
    }

    .btn-tambah-sanksi-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 999px;
        font-weight: 700;
        padding: 8px 18px;
        text-decoration: none;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.22s ease;
    }

    .btn-tambah-sanksi-g4:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(230, 195, 136, 0.28);
    }

    .tindakan-g4-card .form-control,
    .tindakan-g4-card .form-select {
        background-color: rgba(10, 7, 13, 0.65) !important;
        color: var(--g4-silver) !important;
        border: 1px solid rgba(230, 195, 136, 0.26) !important;
        border-radius: 10px !important;
        font-size: 0.85rem;
    }

    .tindakan-g4-card .form-control::placeholder {
        color: rgba(212, 206, 220, 0.45) !important;
    }

    .tindakan-g4-card .form-control:focus,
    .tindakan-g4-card .form-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.16) !important;
    }

    .btn-reset-tindakan-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-reset-tindakan-g4:hover {
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .tindakan-table-wrap {
        border-radius: 16px;
        overflow-x: auto;
        border: 1px solid rgba(230, 195, 136, 0.18);
        background: rgba(10, 7, 13, 0.45);
    }

    .tindakan-table-g4 {
        color: var(--g4-silver) !important;
        margin-bottom: 0 !important;
        font-size: 0.85rem;
    }

    .tindakan-table-g4 thead th {
        background: rgba(27, 16, 34, 0.92) !important;
        color: var(--g4-warm-gold) !important;
        border-bottom: 1px solid rgba(230, 195, 136, 0.24) !important;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        white-space: nowrap;
    }

    .tindakan-table-g4 tbody tr {
        background-color: transparent !important;
        border-bottom: 1px solid rgba(245, 243, 248, 0.07) !important;
        transition: background-color 0.2s ease;
    }

    .tindakan-table-g4 tbody tr:hover {
        background-color: rgba(230, 195, 136, 0.06) !important;
    }

    .tindakan-table-g4 tbody td {
        background-color: transparent !important;
        color: var(--g4-silver) !important;
        padding: 12px 14px;
        vertical-align: middle;
    }

    .tindakan-kode-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 8px;
        font-family: monospace;
        font-size: 0.78rem;
        background: rgba(230, 195, 136, 0.12);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.28);
    }

    .tindakan-status-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        background: rgba(126, 63, 143, 0.28);
        color: #f5f3f8;
        border: 1px solid rgba(230, 195, 136, 0.35);
    }

    .poin-pill-g4 {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: rgba(230, 195, 136, 0.14);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.32);
    }

    .tindakan-aksi-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .tindakan-aksi-btn {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(230, 195, 136, 0.25);
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        text-decoration: none;
        font-size: 0.78rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tindakan-aksi-btn:hover {
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
        background: rgba(230, 195, 136, 0.12);
    }

    .tindakan-aksi-btn.btn-del-g4:hover {
        border-color: #f87171;
        color: #fca5a5;
        background: rgba(239, 68, 68, 0.16);
    }
</style>

<div class="tindakan-g4-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h5 class="fw-bold mb-0">
                Keputusan Sanksi &amp; <span class="text-tindakan-g4">Pembinaan BK</span>
            </h5>
            <span class="tindakan-count-pill"><?= $totalTindakan ?> Tindakan</span>
            <span class="small text-white-50">Ambang Poin: 500 = Panggilan Orang Tua | 1000 = Dikeluarkan Tidak Hormat</span>
        </div>

        <a href="index.php?page=tindakan&action=create" class="btn-tambah-sanksi-g4 btn-sm">
            <i class="fas fa-plus me-1"></i> + Input Sanksi
        </a>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="small text-white-50 me-1">Status cepat:</span>
        <button type="button" class="tindakan-filter-chip active" data-status="">Semua</button>
        <button type="button" class="tindakan-filter-chip" data-status="pembinaan">PEMBINAAN (<?= $pembinaanCount ?>)</button>
        <button type="button" class="tindakan-filter-chip" data-status="sp1">SP1</button>
        <button type="button" class="tindakan-filter-chip" data-status="sp2">SP2</button>
        <button type="button" class="tindakan-filter-chip" data-status="panggilort">PANGGIL ORTU</button>
    </div>

    <div class="row g-2 mb-3 align-items-center">
        <div class="col-md-7">
            <input type="text" id="searchTindakan" class="form-control" placeholder="Cari kode, terlapor, sanksi, atau keterangan...">
        </div>
        <div class="col-md-3">
            <select id="filterStatusTindakan" class="form-select">
                <option value="">Semua Status</option>
                <option value="pembinaan">PEMBINAAN</option>
                <option value="sp1">SP1</option>
                <option value="sp2">SP2</option>
                <option value="panggilort">PANGGIL ORTU</option>
            </select>
        </div>
        <div class="col-md-2 text-md-end">
            <button type="button" id="resetFilterTindakan" class="btn-reset-tindakan-g4 w-100">
                <i class="fas fa-rotate-left me-1"></i> Reset
            </button>
        </div>
    </div>

    <div class="tindakan-table-wrap">
        <table class="table tindakan-table-g4 align-middle" id="tabelTindakan">
            <thead>
                <tr>
                    <th>Kode Laporan</th>
                    <th>Terlapor &amp; Poin</th>
                    <th>Keputusan Sanksi &amp; Keterangan</th>
                    <th>Status</th>
                    <th>Guru BK</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tindakanList)): ?>
                    <?php foreach ($tindakanList as $row): ?>
                        <?php
                            $idTindakan   = (int) ($row['idtindakan'] ?? $row['id'] ?? 0);
                            $kodeLaporan  = (string) ($row['kodelaporan'] ?? $row['kode_laporan'] ?? '-');
                            $namaTerlapor = (string) ($row['namaterlapor'] ?? $row['nama_siswa'] ?? '-');
                            $kelasTerlapor= (string) ($row['kelasterlapor'] ?? '');
                            $keputusan    = (string) ($row['keputusansanksi'] ?? $row['keputusan'] ?? '-');
                            $statusRaw    = (string) ($row['statustindakan'] ?? $row['status'] ?? 'pembinaan');
                            $statusNorm   = strtolower(trim($statusRaw));
                            $namaGuruBk   = (string) ($row['namagurubk'] ?? $row['nama_guru'] ?? '-');

                            $poinKasus    = (int) ($row['poin_kasus'] ?? $row['poin'] ?? 0);
                            $totalPoinSsw = $hitungTotalPoinView($row);
                            $namaKasus    = trim((string) ($row['namakasus'] ?? $row['nama_kasus'] ?? ''));
                            $catatanSaksi = trim((string) ($row['catatansaksi'] ?? $row['catatan'] ?? ''));

                            if ($totalPoinSsw >= 1000) {
                                $rekomendasiPoin = 'Dikeluarkan Tidak Hormat (>=1000)';
                            } elseif ($totalPoinSsw >= 500) {
                                $rekomendasiPoin = 'Panggilan Orang Tua (>=500)';
                            } else {
                                $rekomendasiPoin = 'Pembinaan (<500)';
                            }

                            $searchBlob = strtolower(
                                $kodeLaporan . ' ' .
                                $namaTerlapor . ' ' .
                                $kelasTerlapor . ' ' .
                                $keputusan . ' ' .
                                $namaKasus . ' ' .
                                $catatanSaksi . ' ' .
                                $statusRaw . ' ' .
                                $namaGuruBk
                            );
                        ?>
                        <tr data-status="<?= htmlspecialchars($statusNorm) ?>" data-search="<?= htmlspecialchars($searchBlob) ?>">
                            <td>
                                <span class="tindakan-kode-badge">
                                    <i class="fas fa-file-lines me-1"></i><?= htmlspecialchars($kodeLaporan) ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($namaTerlapor) ?></div>
                                <?php if ($kelasTerlapor !== ''): ?>
                                    <div class="small text-white-50"><?= htmlspecialchars($kelasTerlapor) ?></div>
                                <?php endif; ?>
                                <div class="mt-1 d-flex flex-wrap align-items-center gap-1">
                                    <span class="poin-pill-g4">Total: <?= $totalPoinSsw ?> Poin</span>
                                    <?php if ($poinKasus > 0): ?>
                                        <span class="small text-white-50">(Kasus +<?= $poinKasus ?>)</span>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-white-50 mt-0.5"><?= htmlspecialchars($rekomendasiPoin) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($keputusan) ?></div>
                                <?php if ($namaKasus !== ''): ?>
                                    <div class="small mt-1" style="color: var(--g4-lavender-silver);">
                                        <strong>Pelanggaran:</strong> <?= htmlspecialchars($namaKasus) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="small text-white-50 mt-1">
                                    <strong>Keterangan:</strong>
                                    <?= $catatanSaksi !== '' ? htmlspecialchars($catatanSaksi) : 'Belum ada catatan saksi/keterangan.' ?>
                                </div>
                            </td>
                            <td>
                                <span class="tindakan-status-badge"><?= htmlspecialchars(strtoupper($statusRaw)) ?></span>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($namaGuruBk) ?></div>
                            </td>
                            <td class="text-end">
                                <div class="tindakan-aksi-group">
                                    <a href="index.php?page=tindakan&action=show&id=<?= $idTindakan ?>" class="tindakan-aksi-btn" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=tindakan&action=edit&id=<?= $idTindakan ?>" class="tindakan-aksi-btn" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="index.php?page=tindakan&action=delete&id=<?= $idTindakan ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus data tindakan ini?');">
                                        <button type="submit" class="tindakan-aksi-btn btn-del-g4" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-white-50">
                            Belum ada data keputusan sanksi atau pembinaan BK.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchTindakan');
    const statusSelect = document.getElementById('filterStatusTindakan');
    const resetBtn = document.getElementById('resetFilterTindakan');
    const chips = document.querySelectorAll('.tindakan-filter-chip');
    const rows = document.querySelectorAll('#tabelTindakan tbody tr[data-search]');

    function applyFilters() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const st = (statusSelect ? statusSelect.value : '').toLowerCase().trim();

        rows.forEach(function (row) {
            const haystack = (row.getAttribute('data-search') || '').toLowerCase();
            const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();

            const matchText = q === '' || haystack.includes(q);
            const matchStatus = st === '' || rowStatus === st || rowStatus.includes(st);

            row.style.display = (matchText && matchStatus) ? '' : 'none';
        });

        chips.forEach(function (chip) {
            const chipVal = (chip.getAttribute('data-status') || '').toLowerCase();
            chip.classList.toggle('active', chipVal === st);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', applyFilters);
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            const val = this.getAttribute('data-status') || '';
            if (statusSelect) {
                statusSelect.value = val;
            }
            applyFilters();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = '';
            applyFilters();
        });
    }
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>