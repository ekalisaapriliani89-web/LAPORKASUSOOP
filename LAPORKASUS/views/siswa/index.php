<!-- views/Siswa/index.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$siswaList  = is_array($siswaList ?? null) ? $siswaList : [];
$totalSiswa = count($siswaList);

$kelasUnik = [];
foreach ($siswaList as $sItem) {
    $kls = trim((string)($sItem['kelas'] ?? ''));
    if ($kls !== '' && !in_array($kls, $kelasUnik, true)) {
        $kelasUnik[] = $kls;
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

    .siswa-g4-card {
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

    .text-siswa-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .siswa-g4-badge {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .btn-add-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.22s ease;
    }

    .btn-add-g4:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(230, 195, 136, 0.26);
    }

    .siswa-g4-input,
    .siswa-g4-select {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.25) !important;
        color: var(--g4-silver) !important;
        border-radius: 11px !important;
        font-size: 0.84rem;
    }

    .siswa-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.44);
    }

    .siswa-g4-input:focus,
    .siswa-g4-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .siswa-g4-select option {
        background-color: #160d1c;
        color: var(--g4-silver);
    }

    .btn-reset-siswa-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.26);
        border-radius: 11px;
        font-size: 0.8rem;
        padding: 7px 12px;
        transition: all 0.2s ease;
    }

    .btn-reset-siswa-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .table-siswa-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        margin-bottom: 0;
    }

    .table-siswa-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 13px 14px;
        white-space: nowrap;
    }

    .table-siswa-g4 tbody td {
        padding: 13px 14px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .copy-nis-btn {
        background: transparent;
        border: 0;
        color: var(--g4-warm-gold);
        font-weight: 700;
        padding: 0;
        cursor: pointer;
    }

    .copy-nis-btn:hover {
        color: var(--g4-silver);
    }

    .btn-siswa-aksi-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-siswa-aksi-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.26) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .btn-siswa-hapus-g4 {
        background: rgba(159, 18, 57, 0.24);
        color: #fecdd3;
        border: 1px solid rgba(251, 113, 133, 0.35);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-siswa-hapus-g4:hover {
        background: rgba(190, 24, 93, 0.5);
        border-color: #fda4af;
        color: #ffffff;
    }

    .modal-content.g4-modal {
        background: linear-gradient(145deg, #160d1c 0%, #1c120e 100%);
        color: var(--g4-silver);
        border: 1px solid rgba(230, 195, 136, 0.35);
        border-radius: 20px;
    }
</style>

<div class="siswa-g4-card p-4 my-2">
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="d-flex align-items-center gap-2.5">
            <h5 class="fw-bold mb-0">
                Data <span class="text-siswa-g4">Siswa</span>
            </h5>
            <span class="siswa-g4-badge" id="badgeTotalSiswa"><?= $totalSiswa ?> Siswa</span>
            <span class="small" style="color: var(--g4-muted);">500 Poin: Panggilan Orang Tua | 1000 Poin: Dikeluarkan Tidak Hormat</span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="siswa-g4-badge" id="notifSalinNis" style="opacity: 0; transition: opacity 0.2s ease;">
                <i class="fas fa-check me-1"></i>NIS disalin
            </span>
            <a href="index.php?page=siswa&action=create" class="btn btn-add-g4 btn-sm px-3 py-2">+ Tambah Siswa</a>
        </div>
    </div>

    <div class="row g-2 align-items-center mb-3">
        <div class="col-md-5">
            <input type="text" id="searchSiswa" class="form-control siswa-g4-input" placeholder="Cari NIS, nama, kelas, jurusan, no HP, tindakan...">
        </div>
        <div class="col-sm-6 col-md-3">
            <select id="filterKelasSiswa" class="form-select siswa-g4-select">
                <option value="ALL">Semua Kelas</option>
                <?php foreach ($kelasUnik as $klsOpt): ?>
                    <option value="<?= htmlspecialchars(mb_strtolower($klsOpt, 'UTF-8')) ?>">
                        <?= htmlspecialchars($klsOpt) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <select id="filterTindakanSiswa" class="form-select siswa-g4-select">
                <option value="ALL">Semua Tindakan</option>
                <option value="pembinaan">Pembinaan (&lt; 500)</option>
                <option value="panggilan">Panggilan Ortu (&ge; 500)</option>
                <option value="dikeluarkan">Dikeluarkan (&ge; 1000)</option>
            </select>
        </div>
        <div class="col-sm-12 col-md-2">
            <button type="button" id="btnResetSiswa" class="btn-reset-siswa-g4 w-100">
                <i class="fas fa-rotate-left me-1"></i> Reset
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-siswa-g4 align-middle" id="tabelDataSiswa">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas &amp; Jurusan</th>
                    <th>Total Poin</th>
                    <th>Tindakan Selanjutnya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalSiswa > 0): ?>
                    <?php foreach ($siswaList as $s): ?>
                        <?php
                            $idSiswa       = htmlspecialchars((string)($s['idsiswa'] ?? ''));
                            $nisRaw        = (string)($s['nis'] ?? '-');
                            $nisStr        = htmlspecialchars($nisRaw);
                            $namaStr       = (string)($s['nama'] ?? '-');
                            $klsStr        = (string)($s['kelas'] ?? '');
                            $jurStr        = (string)($s['jurusan'] ?? '');
                            $hpRaw         = (string)($s['nohp'] ?? '-');
                            $poinKasus     = (int)($s['poin_kasus'] ?? 0);
                            $poinManual    = (int)($s['poin_manual'] ?? 0);
                            $totalPoin     = (int)($s['total_poin'] ?? ($poinKasus + $poinManual));
                            $tindakanStr   = (string)($s['tindakan_status'] ?? 'Pembinaan / Catatan Kasus');
                            $tindakanDet   = (string)($s['tindakan_detail'] ?? '');
                            $tindakanBadge = (string)($s['tindakan_badge'] ?? 'secondary');

                            $filterKey = 'pembinaan';
                            if ($totalPoin >= 1000) {
                                $filterKey = 'dikeluarkan';
                            } elseif ($totalPoin >= 500) {
                                $filterKey = 'panggilan';
                            }

                            $badgeClass = 'bg-secondary';
                            if ($tindakanBadge === 'danger') {
                                $badgeClass = 'bg-danger';
                            } elseif ($tindakanBadge === 'warning') {
                                $badgeClass = 'bg-warning text-dark';
                            }

                            $kelasJurusan = trim($klsStr . ($jurStr !== '' ? ' - ' . $jurStr : ''));
                            $blobCari     = mb_strtolower($nisRaw . ' ' . $namaStr . ' ' . $kelasJurusan . ' ' . $hpRaw . ' ' . $totalPoin . ' ' . $tindakanStr, 'UTF-8');
                        ?>
                        <tr class="siswa-item-row"
                            data-kelas="<?= htmlspecialchars(mb_strtolower(trim($klsStr), 'UTF-8')) ?>"
                            data-tindakan="<?= htmlspecialchars($filterKey) ?>"
                            data-search="<?= htmlspecialchars($blobCari) ?>">
                            <td>
                                <button type="button" class="copy-nis-btn small" data-salin-nis="<?= $nisStr ?>" title="Klik untuk salin NIS">
                                    <?= $nisStr ?> <i class="far fa-copy ms-1" style="font-size: 0.7rem;"></i>
                                </button>
                            </td>
                            <td class="fw-semibold" style="color: var(--g4-silver);"><?= htmlspecialchars($namaStr) ?></td>
                            <td style="color: var(--g4-muted);"><?= htmlspecialchars($kelasJurusan !== '' ? $kelasJurusan : '-') ?></td>
                            <td>
                                <div class="fw-bold" style="color: var(--g4-warm-gold);"><?= $totalPoin ?> Poin</div>
                                <div class="small" style="color: var(--g4-muted);">
                                    Kasus: <?= $poinKasus ?> | Manual: <?= ($poinManual >= 0 ? '+' : '') . $poinManual ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($tindakanStr) ?></span>
                                <div class="small mt-1" style="color: var(--g4-muted);"><?= htmlspecialchars($tindakanDet) ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5">
                                    <button type="button"
                                        class="btn btn-sm btn-siswa-aksi-g4 btn-atur-poin"
                                        title="Atur Poin Manual"
                                        data-id="<?= $idSiswa ?>"
                                        data-nama="<?= htmlspecialchars($namaStr) ?>"
                                        data-kasus="<?= $poinKasus ?>"
                                        data-manual="<?= $poinManual ?>">
                                        <i class="fas fa-sliders"></i>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-siswa-aksi-g4 btn-intip-siswa"
                                        title="Intip Profil"
                                        data-nis="<?= $nisStr ?>"
                                        data-nama="<?= htmlspecialchars($namaStr) ?>"
                                        data-kelas="<?= htmlspecialchars($kelasJurusan !== '' ? $kelasJurusan : '-') ?>"
                                        data-hp="<?= htmlspecialchars($hpRaw) ?>"
                                        data-poin="<?= $totalPoin ?> Poin (Kasus: <?= $poinKasus ?>, Manual: <?= $poinManual ?>)"
                                        data-tindakan="<?= htmlspecialchars($tindakanStr) ?>"
                                        data-url="index.php?page=siswa&action=show&id=<?= $idSiswa ?>">
                                        <i class="fas fa-id-badge"></i>
                                    </button>
                                    <a href="index.php?page=siswa&action=show&id=<?= $idSiswa ?>" class="btn btn-sm btn-siswa-aksi-g4" title="Detail Siswa">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=siswa&action=edit&id=<?= $idSiswa ?>" class="btn btn-sm btn-siswa-aksi-g4" title="Edit Siswa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=siswa&action=delete&id=<?= $idSiswa ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-siswa-hapus-g4" title="Hapus Siswa">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 small" style="color: var(--g4-muted);">
                            Belum ada data siswa yang terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="emptySiswaNotice" class="text-center py-3 d-none small" style="color: var(--g4-muted);">
        Tidak ada data siswa yang sesuai dengan pencarian atau filter.
    </div>
</div>

<!-- Modal Atur Poin Manual -->
<div class="modal fade" id="modalPoinManual" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <form action="index.php?page=siswa&action=updatePoinManual" method="POST">
                <div class="modal-header border-white border-opacity-10">
                    <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                        <i class="fas fa-sliders me-2"></i>Hitung / Sesuaikan Poin Manual
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    <input type="hidden" name="idsiswa" id="manualIdSiswa">
                    <div class="mb-2"><span style="color: var(--g4-muted);">Siswa:</span> <strong id="manualNamaSiswa"></strong></div>
                    <div class="mb-3"><span style="color: var(--g4-muted);">Poin dari Kasus:</span> <strong id="manualPoinKasus" style="color: var(--g4-warm-gold);"></strong></div>
                    <div class="mb-2">
                        <label for="inputPoinManual" class="form-label">Poin Manual (bisa positif/negatif)</label>
                        <input type="number" name="poin_manual" id="inputPoinManual" class="form-control siswa-g4-input" required>
                    </div>
                    <div class="small" style="color: var(--g4-muted);">
                        Total Poin = Poin Kasus + Poin Manual. Mencapai <strong>500</strong>: Panggilan Orang Tua. Mencapai <strong>1000</strong>: Dikeluarkan Secara Tidak Hormat.
                    </div>
                </div>
                <div class="modal-footer border-white border-opacity-10">
                    <button type="submit" class="btn btn-sm btn-add-g4 px-3">Simpan Poin Manual</button>
                    <button type="button" class="btn btn-sm btn-reset-siswa-g4" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Intip Profil Siswa -->
<div class="modal fade" id="modalIntipSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <div class="modal-header border-white border-opacity-10">
                <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-user-graduate me-2"></i>Profil Ringkas Siswa
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2"><span style="color: var(--g4-muted);">NIS:</span> <strong id="intipNis" style="color: var(--g4-warm-gold);"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Nama Lengkap:</span> <strong id="intipNamaSiswa"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Kelas &amp; Jurusan:</span> <strong id="intipKelasSiswa"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">No HP:</span> <strong id="intipHpSiswa"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Akumulasi Poin:</span> <strong id="intipPoinSiswa" style="color: var(--g4-warm-gold);"></strong></div>
                <div><span style="color: var(--g4-muted);">Tindakan Selanjutnya:</span> <strong id="intipTindakanSiswa"></strong></div>
            </div>
            <div class="modal-footer border-white border-opacity-10">
                <a href="#" id="intipLinkSiswa" class="btn btn-sm btn-add-g4 px-3">Detail Lengkap</a>
                <button type="button" class="btn btn-sm btn-reset-siswa-g4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchSiswa');
    const kelasSelect = document.getElementById('filterKelasSiswa');
    const tindakanSelect = document.getElementById('filterTindakanSiswa');
    const resetBtn = document.getElementById('btnResetSiswa');
    const rows = document.querySelectorAll('.siswa-item-row');
    const badgeTotal = document.getElementById('badgeTotalSiswa');
    const emptyNotice = document.getElementById('emptySiswaNotice');
    const notifNis = document.getElementById('notifSalinNis');

    function filterSiswa() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const kls = (kelasSelect?.value || 'ALL').toLowerCase();
        const tdk = (tindakanSelect?.value || 'ALL').toLowerCase();
        let shown = 0;

        rows.forEach(row => {
            const rowKls = (row.getAttribute('data-kelas') || '').toLowerCase();
            const rowTdk = (row.getAttribute('data-tindakan') || '').toLowerCase();
            const text = (row.getAttribute('data-search') || '').toLowerCase();

            const matchKls = (kls === 'all') || (rowKls === kls);
            const matchTdk = (tdk === 'all') || (rowTdk === tdk);
            const matchQ = !q || text.includes(q);

            if (matchKls && matchTdk && matchQ) {
                row.style.display = '';
                shown++;
            } else {
                row.style.display = 'none';
            }
        });

        if (badgeTotal) badgeTotal.textContent = `${shown} Siswa`;
        if (emptyNotice) emptyNotice.classList.toggle('d-none', shown > 0 || rows.length === 0);
    }

    if (searchInput) searchInput.addEventListener('input', filterSiswa);
    if (kelasSelect) kelasSelect.addEventListener('change', filterSiswa);
    if (tindakanSelect) tindakanSelect.addEventListener('change', filterSiswa);

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (kelasSelect) kelasSelect.value = 'ALL';
            if (tindakanSelect) tindakanSelect.value = 'ALL';
            filterSiswa();
        });
    }

    document.querySelectorAll('[data-salin-nis]').forEach(btn => {
        btn.addEventListener('click', function () {
            const nis = this.getAttribute('data-salin-nis') || '';
            if (!nis || nis === '-') return;
            navigator.clipboard?.writeText(nis).catch(() => {});
            if (notifNis) {
                notifNis.innerHTML = `<i class="fas fa-check me-1"></i>NIS tersalin: ${nis}`;
                notifNis.style.opacity = '1';
                setTimeout(() => { notifNis.style.opacity = '0'; }, 1600);
            }
        });
    });

    const modalManualEl = document.getElementById('modalPoinManual');
    const modalManualObj = (modalManualEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalManualEl) : null;

    document.querySelectorAll('.btn-atur-poin').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('manualIdSiswa').value = this.getAttribute('data-id') || '';
            document.getElementById('manualNamaSiswa').textContent = this.getAttribute('data-nama') || '-';
            document.getElementById('manualPoinKasus').textContent = (this.getAttribute('data-kasus') || '0') + ' Poin';
            document.getElementById('inputPoinManual').value = this.getAttribute('data-manual') || '0';
            if (modalManualObj) modalManualObj.show();
        });
    });

    const modalEl = document.getElementById('modalIntipSiswa');
    const modalObj = (modalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.btn-intip-siswa').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('intipNis').textContent = this.getAttribute('data-nis') || '-';
            document.getElementById('intipNamaSiswa').textContent = this.getAttribute('data-nama') || '-';
            document.getElementById('intipKelasSiswa').textContent = this.getAttribute('data-kelas') || '-';
            document.getElementById('intipHpSiswa').textContent = this.getAttribute('data-hp') || '-';
            document.getElementById('intipPoinSiswa').textContent = this.getAttribute('data-poin') || '0 Poin';
            document.getElementById('intipTindakanSiswa').textContent = this.getAttribute('data-tindakan') || '-';
            const link = document.getElementById('intipLinkSiswa');
            if (link) link.setAttribute('href', this.getAttribute('data-url') || '#');
            if (modalObj) modalObj.show();
        });
    });
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>