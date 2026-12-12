<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$roleUser    = (string)($_SESSION['role'] ?? 'siswa');
$laporanList = is_array($laporanList ?? null) ? $laporanList : [];

$jmlTotal    = count($laporanList);
$jmlMenunggu = 0;
$jmlDiproses = 0;
$jmlSelesai  = 0;

foreach ($laporanList as $itemStat) {
    $st = mb_strtolower(trim((string)($itemStat['statuslaporan'] ?? 'menunggu')), 'UTF-8');
    if ($st === 'menunggu') {
        $jmlMenunggu++;
    } elseif ($st === 'diproses') {
        $jmlDiproses++;
    } elseif ($st === 'selesai') {
        $jmlSelesai++;
    }
}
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

    .laporan-g4-card {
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

    .text-laporan-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .badge-lap-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        font-size: 0.72rem;
        font-weight: 600;
    }

    .mini-stat-g4 {
        background: rgba(10, 7, 13, 0.56);
        border: 1px solid rgba(230, 195, 136, 0.2);
        border-radius: 14px;
        padding: 10px 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .mini-stat-g4:hover,
    .mini-stat-g4.active {
        border-color: var(--g4-warm-gold);
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.26) 0%, rgba(230, 195, 136, 0.14) 100%);
    }

    .btn-create-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.22s ease;
    }

    .btn-create-g4:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(230, 195, 136, 0.26);
    }

    .laporan-g4-input,
    .laporan-g4-select {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.25) !important;
        color: var(--g4-silver) !important;
        border-radius: 11px !important;
        font-size: 0.84rem;
    }

    .laporan-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.44);
    }

    .laporan-g4-input:focus,
    .laporan-g4-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .laporan-g4-select option {
        background-color: #160d1c;
        color: var(--g4-silver);
    }

    .btn-g4-reset-sm {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.26);
        border-radius: 11px;
        font-size: 0.8rem;
        padding: 7px 12px;
        transition: all 0.2s ease;
    }

    .btn-g4-reset-sm:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .table-laporan-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        margin-bottom: 0;
    }

    .table-laporan-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 13px 14px;
        white-space: nowrap;
    }

    .table-laporan-g4 tbody td {
        padding: 13px 14px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .badge-anonim-g4 {
        background: rgba(126, 63, 143, 0.24);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .badge-poin-g4 {
        background: rgba(230, 195, 136, 0.15);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.36);
        border-radius: 999px;
        padding: 4px 9px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .badge-status-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.3) 0%, rgba(230, 195, 136, 0.15) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 5px 10px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.4px;
    }

    .btn-aksi-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-aksi-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.26) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .btn-aksi-sanksi-g4 {
        background: linear-gradient(135deg, #2d1b36 0%, #261912 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.42);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-aksi-sanksi-g4:hover {
        border-color: var(--g4-warm-gold);
        color: var(--g4-silver);
    }

    .copy-kode-g4 {
        background: transparent;
        border: 0;
        color: var(--g4-warm-gold);
        font-weight: 700;
        padding: 0;
        cursor: pointer;
    }

    .copy-kode-g4:hover {
        color: var(--g4-silver);
    }

    .modal-content.g4-modal {
        background: linear-gradient(145deg, #160d1c 0%, #1c120e 100%);
        color: var(--g4-silver);
        border: 1px solid rgba(230, 195, 136, 0.35);
        border-radius: 20px;
    }
</style>

<div class="laporan-g4-card p-4 my-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <span class="badge rounded-pill badge-lap-g4 px-3 py-1 mb-1">
                <i class="fas fa-folder-shield me-1"></i> Arsip &amp; Pemantauan Kasus
            </span>
            <h5 class="fw-bold mb-0">
                Data <span class="text-laporan-g4">Laporan Kasus</span>
            </h5>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge rounded-pill badge-lap-g4 px-3 py-1.5" id="notifSalinKode" style="opacity: 0; transition: opacity 0.2s ease;">
                <i class="fas fa-check me-1"></i>Kode disalin
            </span>
            <?php if ($roleUser === 'siswa'): ?>
                <a href="index.php?page=laporan&action=create" class="btn btn-create-g4 btn-sm px-3 py-2">
                    <i class="fas fa-plus me-1"></i> Buat Laporan
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ringkasan Cepat (Bisa Diklik untuk Filter Status) -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="mini-stat-g4 active" data-quick-status="ALL">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">TOTAL DATA</div>
                <div class="fw-bold fs-6" style="color: var(--g4-warm-gold);"><?= $jmlTotal ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-g4" data-quick-status="menunggu">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">MENUNGGU</div>
                <div class="fw-bold fs-6 text-warning"><?= $jmlMenunggu ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-g4" data-quick-status="diproses">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">DIPROSES</div>
                <div class="fw-bold fs-6" style="color: var(--g4-lavender-silver);"><?= $jmlDiproses ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-g4" data-quick-status="selesai">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">SELESAI</div>
                <div class="fw-bold fs-6 text-success"><?= $jmlSelesai ?></div>
            </div>
        </div>
    </div>

    <!-- Bar Filter -->
    <div class="row g-2 align-items-center mb-3">
        <div class="col-md-5">
            <input type="text" id="searchLaporan" class="form-control laporan-g4-input" placeholder="Cari kode, pelapor, terlapor, jenis kasus...">
        </div>
        <div class="col-sm-6 col-md-3">
            <select id="filterStatusLaporan" class="form-select laporan-g4-select">
                <option value="ALL">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <select id="filterAnonimLaporan" class="form-select laporan-g4-select">
                <option value="ALL">Semua Identitas</option>
                <option value="1">Anonim</option>
                <option value="0">Non-Anonim</option>
            </select>
        </div>
        <div class="col-md-2 text-md-end">
            <button type="button" id="btnResetLaporan" class="btn-g4-reset-sm w-100">
                <i class="fas fa-rotate-left me-1"></i> Reset
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-laporan-g4 align-middle" id="tabelLaporanKasus">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Terlapor / Tersangka</th>
                    <th>Pelanggaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($laporanList)): ?>
                    <?php foreach ($laporanList as $row): ?>
                        <?php
                            $idLaporan    = htmlspecialchars((string)($row['idlaporan'] ?? ''));
                            $kodeRaw      = (string)($row['kodelaporan'] ?? '-');
                            $kodeLaporan  = htmlspecialchars($kodeRaw);
                            $tglKejadian  = htmlspecialchars((string)($row['tanggalkejadian'] ?? '-'));
                            $isAnonimBool = (int)($row['isanonim'] ?? 0) === 1;
                            $isAnonimFlag = $isAnonimBool ? '1' : '0';
                            $namaPelapor  = (string)($row['namapelapor'] ?? '-');
                            $namaTerlapor = (string)($row['namaterlapor'] ?? '-');
                            $kelasTerlap  = (string)($row['kelasterlapor'] ?? '');
                            $namaKasus    = (string)($row['namakasus'] ?? '-');
                            $poinPel      = (int)($row['poinpelanggaran'] ?? 0);
                            $statusLap    = (string)($row['statuslaporan'] ?? 'menunggu');

                            $tampilPelapor = ($isAnonimBool && $roleUser !== 'admin') ? 'Anonim' : $namaPelapor;
                            $blobCari = mb_strtolower(
                                $kodeRaw . ' ' .
                                $tampilPelapor . ' ' .
                                $namaTerlapor . ' ' .
                                $kelasTerlap . ' ' .
                                $namaKasus . ' ' .
                                $statusLap,
                                'UTF-8'
                            );
                        ?>
                        <tr class="laporan-item-row"
                            data-status="<?= htmlspecialchars(mb_strtolower(trim($statusLap), 'UTF-8')) ?>"
                            data-anonim="<?= $isAnonimFlag ?>"
                            data-search="<?= htmlspecialchars($blobCari) ?>">
                            <td>
                                <button type="button" class="copy-kode-g4 small" data-salin="<?= $kodeLaporan ?>" title="Salin kode laporan">
                                    <?= $kodeLaporan ?> <i class="far fa-copy ms-1" style="font-size: 0.7rem;"></i>
                                </button>
                            </td>
                            <td class="small" style="color: var(--g4-muted);"><?= $tglKejadian ?></td>
                            <td>
                                <?php if ($isAnonimBool && $roleUser !== 'admin'): ?>
                                    <span class="badge-anonim-g4"><i class="fas fa-user-secret me-1"></i> Anonim</span>
                                <?php else: ?>
                                    <span style="color: var(--g4-silver);"><?= htmlspecialchars($namaPelapor) ?></span>
                                    <?php if ($isAnonimBool): ?>
                                        <span class="badge-anonim-g4 ms-1">Anonim</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong style="color: var(--g4-silver);"><?= htmlspecialchars($namaTerlapor) ?></strong>
                                <?php if ($kelasTerlap !== ''): ?>
                                    <br><small style="color: var(--g4-muted);"><?= htmlspecialchars($kelasTerlap) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="color: var(--g4-silver);"><?= htmlspecialchars($namaKasus) ?></span>
                                <span class="badge-poin-g4 ms-1">+<?= $poinPel ?></span>
                            </td>
                            <td>
                                <span class="badge-status-g4 text-uppercase"><?= htmlspecialchars($statusLap) ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5">
                                    <button type="button"
                                        class="btn btn-sm btn-aksi-g4 btn-intip-laporan"
                                        title="Intip Cepat"
                                        data-kode="<?= $kodeLaporan ?>"
                                        data-tgl="<?= $tglKejadian ?>"
                                        data-pelapor="<?= htmlspecialchars($tampilPelapor) ?>"
                                        data-terlapor="<?= htmlspecialchars($namaTerlapor . ($kelasTerlap !== '' ? ' (' . $kelasTerlap . ')' : '')) ?>"
                                        data-kasus="<?= htmlspecialchars($namaKasus . ' (+' . $poinPel . ' Poin)') ?>"
                                        data-status="<?= htmlspecialchars(strtoupper($statusLap)) ?>"
                                        data-url="index.php?page=laporan&action=show&id=<?= $idLaporan ?>">
                                        <i class="fas fa-search-plus"></i>
                                    </button>
                                    <a href="index.php?page=laporan&action=show&id=<?= $idLaporan ?>" class="btn btn-sm btn-aksi-g4" title="Detail Laporan">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($roleUser !== 'siswa'): ?>
                                        <a href="index.php?page=laporan&action=edit&id=<?= $idLaporan ?>" class="btn btn-sm btn-aksi-g4" title="Edit Laporan">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?page=tindakan&action=create&idlaporan=<?= $idLaporan ?>" class="btn btn-sm btn-aksi-sanksi-g4" title="Beri Sanksi">
                                            <i class="fas fa-gavel"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 small" style="color: var(--g4-muted);">
                            Belum ada data laporan kasus.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyLaporanNotice" class="text-center py-3 d-none small" style="color: var(--g4-muted);">
        Tidak ada data laporan yang sesuai dengan pencarian atau filter.
    </div>
</div>

<!-- Modal Intip Cepat -->
<div class="modal fade" id="modalIntipLaporan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <div class="modal-header border-white border-opacity-10">
                <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-file-lines me-2"></i>Intip Cepat Laporan
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2"><span style="color: var(--g4-muted);">Kode:</span> <strong id="intipKode" style="color: var(--g4-warm-gold);"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Tanggal Kejadian:</span> <strong id="intipTgl"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Pelapor:</span> <strong id="intipPelapor"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Terlapor:</span> <strong id="intipTerlapor"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Pelanggaran:</span> <strong id="intipKasus"></strong></div>
                <div><span style="color: var(--g4-muted);">Status:</span> <span class="badge-status-g4 ms-1" id="intipStatus"></span></div>
            </div>
            <div class="modal-footer border-white border-opacity-10">
                <a href="#" id="intipLinkDetail" class="btn btn-sm btn-create-g4 px-3">Buka Detail Lengkap</a>
                <button type="button" class="btn btn-sm btn-g4-reset-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchLaporan');
    const statusSelect = document.getElementById('filterStatusLaporan');
    const anonimSelect = document.getElementById('filterAnonimLaporan');
    const resetBtn = document.getElementById('btnResetLaporan');
    const quickBoxes = document.querySelectorAll('.mini-stat-g4[data-quick-status]');
    const rows = document.querySelectorAll('.laporan-item-row');
    const emptyNotice = document.getElementById('emptyLaporanNotice');
    const notifSalin = document.getElementById('notifSalinKode');

    function syncQuickCards(statusVal) {
        const norm = (statusVal || 'ALL').toLowerCase();
        quickBoxes.forEach(box => {
            const qSt = (box.getAttribute('data-quick-status') || 'ALL').toLowerCase();
            box.classList.toggle('active', qSt === norm);
        });
    }

    function filterLaporan() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const statusVal = (statusSelect ? statusSelect.value : 'ALL').toLowerCase();
        const anonimVal = anonimSelect ? anonimSelect.value : 'ALL';
        let shown = 0;

        rows.forEach(row => {
            const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
            const rowAnonim = row.getAttribute('data-anonim') || '0';
            const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();

            const matchStatus = (statusVal === 'all') || rowStatus.includes(statusVal);
            const matchAnonim = (anonimVal === 'ALL') || (rowAnonim === anonimVal);
            const matchKeyword = (keyword === '') || rowSearch.includes(keyword);

            if (matchStatus && matchAnonim && matchKeyword) {
                row.style.display = '';
                shown++;
            } else {
                row.style.display = 'none';
            }
        });

        syncQuickCards(statusSelect ? statusSelect.value : 'ALL');

        if (emptyNotice) {
            emptyNotice.classList.toggle('d-none', shown > 0 || rows.length === 0);
        }
    }

    quickBoxes.forEach(box => {
        box.addEventListener('click', function () {
            const st = this.getAttribute('data-quick-status') || 'ALL';
            if (statusSelect) statusSelect.value = st;
            filterLaporan();
        });
    });

    if (searchInput) searchInput.addEventListener('input', filterLaporan);
    if (statusSelect) statusSelect.addEventListener('change', filterLaporan);
    if (anonimSelect) anonimSelect.addEventListener('change', filterLaporan);

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = 'ALL';
            if (anonimSelect) anonimSelect.value = 'ALL';
            filterLaporan();
        });
    }

    document.querySelectorAll('[data-salin]').forEach(btn => {
        btn.addEventListener('click', function () {
            const kode = this.getAttribute('data-salin') || '';
            if (!kode || kode === '-') return;
            navigator.clipboard?.writeText(kode).catch(() => {});
            if (notifSalin) {
                notifSalin.innerHTML = `<i class="fas fa-check me-1"></i>Tersalin: ${kode}`;
                notifSalin.style.opacity = '1';
                setTimeout(() => { notifSalin.style.opacity = '0'; }, 1600);
            }
        });
    });

    const modalEl = document.getElementById('modalIntipLaporan');
    const modalObj = (modalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.btn-intip-laporan').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('intipKode').textContent = this.getAttribute('data-kode') || '-';
            document.getElementById('intipTgl').textContent = this.getAttribute('data-tgl') || '-';
            document.getElementById('intipPelapor').textContent = this.getAttribute('data-pelapor') || '-';
            document.getElementById('intipTerlapor').textContent = this.getAttribute('data-terlapor') || '-';
            document.getElementById('intipKasus').textContent = this.getAttribute('data-kasus') || '-';
            document.getElementById('intipStatus').textContent = this.getAttribute('data-status') || '-';
            const linkEl = document.getElementById('intipLinkDetail');
            if (linkEl) linkEl.setAttribute('href', this.getAttribute('data-url') || '#');
            if (modalObj) modalObj.show();
        });
    });
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>