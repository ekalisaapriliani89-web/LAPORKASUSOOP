<!-- views/JenisKasus/index.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$jenisList  = is_array($jenisList ?? null) ? $jenisList : [];
$totalJenis = count($jenisList);

$kategoriJenisUnik = [];
$maxPoinJenis      = 1;

foreach ($jenisList as $item) {
    $kat = trim((string)($item['namakategori'] ?? ''));
    if ($kat !== '' && !in_array($kat, $kategoriJenisUnik, true)) {
        $kategoriJenisUnik[] = $kat;
    }
    $poinItem = (int)($item['poinpelanggaran'] ?? 0);
    if ($poinItem > $maxPoinJenis) {
        $maxPoinJenis = $poinItem;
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

    .jeniskasus-g4-card {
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

    .text-jeniskasus-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .jeniskasus-g4-badge {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .btn-add-jenis-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.22s ease;
    }

    .btn-add-jenis-g4:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(230, 195, 136, 0.26);
    }

    .jeniskasus-g4-input,
    .jeniskasus-g4-select {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.25) !important;
        color: var(--g4-silver) !important;
        border-radius: 11px !important;
        font-size: 0.84rem;
    }

    .jeniskasus-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.44);
    }

    .jeniskasus-g4-input:focus,
    .jeniskasus-g4-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .jeniskasus-g4-select option {
        background-color: #160d1c;
        color: var(--g4-silver);
    }

    .kat-chip-g4 {
        background: rgba(255, 255, 255, 0.035);
        border: 1px solid rgba(230, 195, 136, 0.22);
        color: var(--g4-lavender-silver);
        border-radius: 999px;
        padding: 4px 11px;
        font-size: 0.72rem;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .kat-chip-g4:hover,
    .kat-chip-g4.active {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.3) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .btn-reset-jenis-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.26);
        border-radius: 11px;
        font-size: 0.8rem;
        padding: 7px 12px;
        transition: all 0.2s ease;
    }

    .btn-reset-jenis-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .table-jeniskasus-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        margin-bottom: 0;
    }

    .table-jeniskasus-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 13px 14px;
        white-space: nowrap;
    }

    .table-jeniskasus-g4 tbody td {
        padding: 13px 14px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .badge-kat-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.3) 0%, rgba(230, 195, 136, 0.14) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.74rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .poin-badge-g4 {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        background: rgba(230, 195, 136, 0.15);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.36);
        white-space: nowrap;
    }

    .poin-mini-track {
        height: 4px;
        width: 76px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
        margin-top: 5px;
    }

    .poin-mini-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--g4-lavender-silver) 0%, var(--g4-warm-gold) 100%);
    }

    .btn-jeniskasus-aksi-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-jeniskasus-aksi-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.26) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .btn-jeniskasus-hapus-g4 {
        background: rgba(159, 18, 57, 0.24);
        color: #fecdd3;
        border: 1px solid rgba(251, 113, 133, 0.35);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-jeniskasus-hapus-g4:hover {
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

<div class="jeniskasus-g4-card p-4 my-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="d-flex align-items-center gap-2.5">
            <h5 class="fw-bold mb-0">
                Jenis <span class="text-jeniskasus-g4">Pelanggaran</span>
            </h5>
            <span class="jeniskasus-g4-badge" id="badgeTotalJenis"><?= $totalJenis ?> Jenis</span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <input type="text" id="searchJenisKasus" class="form-control jeniskasus-g4-input w-auto" placeholder="Cari nama kasus atau poin...">
            <select id="filterKategoriJenis" class="form-select jeniskasus-g4-select w-auto">
                <option value="ALL">Semua Kategori</option>
                <?php foreach ($kategoriJenisUnik as $kat): ?>
                    <option value="<?= htmlspecialchars(mb_strtolower($kat, 'UTF-8')) ?>">
                        <?= htmlspecialchars($kat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="button" id="btnResetJenis" class="btn-reset-jenis-g4">
                <i class="fas fa-rotate-left me-1"></i> Reset
            </button>
            <a href="index.php?page=jeniskasus&action=create" class="btn btn-add-jenis-g4 btn-sm px-3 py-2">+ Tambah Jenis Kasus</a>
        </div>
    </div>

    <?php if (!empty($kategoriJenisUnik)): ?>
        <div class="d-flex flex-wrap align-items-center gap-1.5 mb-3">
            <span style="font-size: 0.72rem; color: var(--g4-muted);">Filter cepat:</span>
            <button type="button" class="kat-chip-g4 active" data-chip-kat="ALL">Semua</button>
            <?php foreach ($kategoriJenisUnik as $katChip): ?>
                <button type="button" class="kat-chip-g4" data-chip-kat="<?= htmlspecialchars(mb_strtolower($katChip, 'UTF-8')) ?>">
                    <?= htmlspecialchars($katChip) ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-jeniskasus-g4 align-middle" id="tabelJenisKasus">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Nama Kasus</th>
                    <th>Poin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalJenis > 0): ?>
                    <?php foreach ($jenisList as $j): ?>
                        <?php
                            $idJenis   = htmlspecialchars((string)($j['idjeniskasus'] ?? ''));
                            $namaKat   = (string)($j['namakategori'] ?? '-');
                            $namaKasus = (string)($j['namakasus'] ?? '-');
                            $poinPel   = (int)($j['poinpelanggaran'] ?? 0);
                            $pctPoin   = min(100, max(8, (int)round(($poinPel / $maxPoinJenis) * 100)));
                            $blobCari  = mb_strtolower($namaKat . ' ' . $namaKasus . ' +' . $poinPel . ' ' . $poinPel, 'UTF-8');
                        ?>
                        <tr class="jeniskasus-item-row"
                            data-kategori="<?= htmlspecialchars(mb_strtolower(trim($namaKat), 'UTF-8')) ?>"
                            data-search="<?= htmlspecialchars($blobCari) ?>">
                            <td><span class="badge-kat-g4"><?= htmlspecialchars($namaKat) ?></span></td>
                            <td class="fw-semibold" style="color: var(--g4-silver);"><?= htmlspecialchars($namaKasus) ?></td>
                            <td>
                                <span class="poin-badge-g4">+<?= $poinPel ?></span>
                                <div class="poin-mini-track" title="Bobot relatif poin pelanggaran">
                                    <div class="poin-mini-fill" style="width: <?= $pctPoin ?>%;"></div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5">
                                    <button type="button"
                                        class="btn btn-sm btn-jeniskasus-aksi-g4 btn-intip-jenis"
                                        title="Intip Jenis Kasus"
                                        data-kat="<?= htmlspecialchars($namaKat) ?>"
                                        data-kasus="<?= htmlspecialchars($namaKasus) ?>"
                                        data-poin="+<?= $poinPel ?> Poin"
                                        data-url="index.php?page=jeniskasus&action=show&id=<?= $idJenis ?>">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                    <a href="index.php?page=jeniskasus&action=show&id=<?= $idJenis ?>" class="btn btn-sm btn-jeniskasus-aksi-g4" title="Detail Jenis Kasus">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=jeniskasus&action=edit&id=<?= $idJenis ?>" class="btn btn-sm btn-jeniskasus-aksi-g4" title="Edit Jenis Kasus">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=jeniskasus&action=delete&id=<?= $idJenis ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-jeniskasus-hapus-g4" title="Hapus Jenis Kasus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 small" style="color: var(--g4-muted);">
                            Belum ada data jenis pelanggaran yang terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyJenisNotice" class="text-center py-3 d-none small" style="color: var(--g4-muted);">
        Tidak ada jenis pelanggaran yang cocok dengan pencarian atau filter kategori.
    </div>
</div>

<!-- Modal Intip Jenis Kasus -->
<div class="modal fade" id="modalIntipJenis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <div class="modal-header border-white border-opacity-10">
                <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-gavel me-2"></i>Detail Singkat Jenis Pelanggaran
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2"><span style="color: var(--g4-muted);">Kategori:</span> <strong id="intipJenisKat" style="color: var(--g4-warm-gold);"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Nama Kasus:</span> <strong id="intipJenisNama"></strong></div>
                <div><span style="color: var(--g4-muted);">Bobot Poin:</span> <span class="poin-badge-g4 ms-1" id="intipJenisPoin"></span></div>
            </div>
            <div class="modal-footer border-white border-opacity-10">
                <a href="#" id="intipLinkJenis" class="btn btn-sm btn-add-jenis-g4 px-3">Buka Detail</a>
                <button type="button" class="btn btn-sm btn-reset-jenis-g4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchJenisKasus');
    const filterSelect = document.getElementById('filterKategoriJenis');
    const resetBtn = document.getElementById('btnResetJenis');
    const chips = document.querySelectorAll('.kat-chip-g4[data-chip-kat]');
    const rows = document.querySelectorAll('.jeniskasus-item-row');
    const badgeTotal = document.getElementById('badgeTotalJenis');
    const emptyNotice = document.getElementById('emptyJenisNotice');

    function syncChips(val) {
        const norm = (val || 'ALL').toLowerCase();
        chips.forEach(c => {
            c.classList.toggle('active', (c.getAttribute('data-chip-kat') || 'ALL').toLowerCase() === norm);
        });
    }

    function filterJenisKasus() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const selectedCat = (filterSelect?.value || 'ALL').toLowerCase();
        let shown = 0;

        rows.forEach(row => {
            const rowCat = (row.getAttribute('data-kategori') || '').toLowerCase();
            const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();

            const matchCat = (selectedCat === 'all') || (rowCat === selectedCat);
            const matchKeyword = !keyword || rowSearch.includes(keyword);

            const visible = matchCat && matchKeyword;
            row.style.display = visible ? '' : 'none';
            if (visible) shown++;
        });

        syncChips(filterSelect?.value || 'ALL');
        if (badgeTotal) badgeTotal.textContent = `${shown} Jenis`;
        if (emptyNotice) emptyNotice.classList.toggle('d-none', shown > 0 || rows.length === 0);
    }

    if (searchInput) searchInput.addEventListener('input', filterJenisKasus);
    if (filterSelect) filterSelect.addEventListener('change', filterJenisKasus);

    chips.forEach(chip => {
        chip.addEventListener('click', function () {
            const val = this.getAttribute('data-chip-kat') || 'ALL';
            if (filterSelect) filterSelect.value = val;
            filterJenisKasus();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (filterSelect) filterSelect.value = 'ALL';
            filterJenisKasus();
        });
    }

    const modalEl = document.getElementById('modalIntipJenis');
    const modalObj = (modalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.btn-intip-jenis').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('intipJenisKat').textContent = this.getAttribute('data-kat') || '-';
            document.getElementById('intipJenisNama').textContent = this.getAttribute('data-kasus') || '-';
            document.getElementById('intipJenisPoin').textContent = this.getAttribute('data-poin') || '-';
            const link = document.getElementById('intipLinkJenis');
            if (link) link.setAttribute('href', this.getAttribute('data-url') || '#');
            if (modalObj) modalObj.show();
        });
    });
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>