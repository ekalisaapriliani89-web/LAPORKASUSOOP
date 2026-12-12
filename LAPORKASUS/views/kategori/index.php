<!-- views/Kategori/index.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$kategoriList  = is_array($kategoriList ?? null) ? $kategoriList : [];
$totalKategori = count($kategoriList);

$flashSuccess = $_SESSION['success'] ?? null;
$flashError   = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$maxPoinGlobal = 1;
foreach ($kategoriList as $kMax) {
    $pMax = (int)($kMax['poinmaksimal'] ?? 0);
    if ($pMax > $maxPoinGlobal) {
        $maxPoinGlobal = $pMax;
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

    .kategori-g4-card {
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

    .text-kategori-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .kategori-g4-badge {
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

    .kategori-g4-input {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.25) !important;
        color: var(--g4-silver) !important;
        border-radius: 11px !important;
        font-size: 0.84rem;
    }

    .kategori-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.44);
    }

    .kategori-g4-input:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .table-kategori-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        margin-bottom: 0;
    }

    .table-kategori-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 13px 14px;
        white-space: nowrap;
    }

    .table-kategori-g4 tbody td {
        padding: 13px 14px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .range-poin-g4 {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.32) 0%, rgba(230, 195, 136, 0.16) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.36);
        white-space: nowrap;
    }

    .poin-bar-g4 {
        height: 4px;
        width: 90px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
        margin-top: 5px;
    }

    .poin-bar-fill-g4 {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--g4-lavender-silver) 0%, var(--g4-warm-gold) 100%);
    }

    .btn-kategori-aksi-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-kategori-aksi-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.26) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .btn-kategori-hapus-g4 {
        background: rgba(159, 18, 57, 0.24);
        color: #fecdd3;
        border: 1px solid rgba(251, 113, 133, 0.35);
        border-radius: 9px;
        transition: all 0.2s ease;
    }

    .btn-kategori-hapus-g4:hover {
        background: rgba(190, 24, 93, 0.5);
        border-color: #fda4af;
        color: #ffffff;
    }

    .btn-reset-kat-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.26);
        border-radius: 11px;
        font-size: 0.8rem;
        padding: 7px 12px;
    }

    .modal-content.g4-modal {
        background: linear-gradient(145deg, #160d1c 0%, #1c120e 100%);
        color: var(--g4-silver);
        border: 1px solid rgba(230, 195, 136, 0.35);
        border-radius: 20px;
    }
</style>

<div class="kategori-g4-card p-4 my-2">
    <?php if ($flashSuccess): ?>
        <div class="alert alert-success alert-dismissible fade show small py-2 px-3 mb-3" role="alert">
            <?= htmlspecialchars($flashSuccess) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-danger alert-dismissible fade show small py-2 px-3 mb-3" role="alert">
            <?= htmlspecialchars($flashError) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="d-flex align-items-center gap-2.5">
            <h5 class="fw-bold mb-0">
                Kategori <span class="text-kategori-g4">Kasus</span>
            </h5>
            <span class="kategori-g4-badge" id="badgeTotalKategori"><?= $totalKategori ?> Kategori</span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <input type="text" id="searchKategori" class="form-control kategori-g4-input w-auto" placeholder="Cari kategori, poin, keterangan...">
            <button type="button" class="btn btn-add-g4 btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                + Tambah Kategori
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-kategori-g4 align-middle" id="tabelKategoriKasus">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Rentang Poin</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalKategori > 0): ?>
                    <?php foreach ($kategoriList as $k): ?>
                        <?php
                            $idKat      = htmlspecialchars((string)($k['idkategori'] ?? ''));
                            $namaKat    = (string)($k['namakategori'] ?? '-');
                            $poinMinInt = (int)($k['poinminimal'] ?? 0);
                            $poinMaxInt = (int)($k['poinmaksimal'] ?? 0);
                            $keterangan = (string)($k['keterangan'] ?? '-');
                            $pctBar     = min(100, max(8, (int)round(($poinMaxInt / $maxPoinGlobal) * 100)));
                            $blobCari   = mb_strtolower($namaKat . ' ' . $poinMinInt . ' ' . $poinMaxInt . ' ' . $keterangan, 'UTF-8');
                        ?>
                        <tr class="kategori-item-row" data-search="<?= htmlspecialchars($blobCari) ?>">
                            <td class="fw-bold" style="color: var(--g4-silver);"><?= htmlspecialchars($namaKat) ?></td>
                            <td>
                                <span class="range-poin-g4"><?= $poinMinInt ?> - <?= $poinMaxInt ?> Poin</span>
                                <div class="poin-bar-g4" title="Bobot relatif terhadap batas tertinggi">
                                    <div class="poin-bar-fill-g4" style="width: <?= $pctBar ?>%;"></div>
                                </div>
                            </td>
                            <td class="small" style="color: var(--g4-muted);"><?= htmlspecialchars($keterangan) ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5">
                                    <button type="button"
                                        class="btn btn-sm btn-kategori-aksi-g4 btn-intip-kategori"
                                        title="Intip Kategori"
                                        data-nama="<?= htmlspecialchars($namaKat) ?>"
                                        data-rentang="<?= $poinMinInt ?> - <?= $poinMaxInt ?> Poin"
                                        data-ket="<?= htmlspecialchars($keterangan) ?>"
                                        data-url="index.php?page=kategori&action=show&id=<?= $idKat ?>">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                    <a href="index.php?page=kategori&action=show&id=<?= $idKat ?>" class="btn btn-sm btn-kategori-aksi-g4" title="Detail Kategori">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=kategori&action=edit&id=<?= $idKat ?>" class="btn btn-sm btn-kategori-aksi-g4" title="Edit Kategori">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=kategori&action=delete&id=<?= $idKat ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-kategori-hapus-g4" title="Hapus Kategori">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 small" style="color: var(--g4-muted);">
                            Belum ada data kategori kasus yang terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyKategoriNotice" class="text-center py-3 d-none small" style="color: var(--g4-muted);">
        Tidak ada kategori kasus yang sesuai dengan kata kunci pencarian.
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <div class="modal-header border-white border-opacity-10">
                <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Kategori Kasus
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="index.php?page=kategori&action=store" method="POST">
                <div class="modal-body small">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: var(--g4-lavender-silver);">Nama Kategori</label>
                        <input type="text" name="namakategori" class="form-control kategori-g4-input" maxlength="50" required placeholder="Contoh: Pelanggaran Ringan">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="color: var(--g4-lavender-silver);">Poin Minimal</label>
                            <input type="number" name="poinminimal" class="form-control kategori-g4-input" value="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="color: var(--g4-lavender-silver);">Poin Maksimal</label>
                            <input type="number" name="poinmaksimal" class="form-control kategori-g4-input" value="25" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" style="color: var(--g4-lavender-silver);">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="form-control kategori-g4-input" placeholder="Deskripsi singkat kategori kasus..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-white border-opacity-10">
                    <button type="button" class="btn btn-sm btn-reset-kat-g4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-add-g4 px-3">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Intip Kategori -->
<div class="modal fade" id="modalIntipKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <div class="modal-header border-white border-opacity-10">
                <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-tags me-2"></i>Detail Singkat Kategori
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2"><span style="color: var(--g4-muted);">Nama Kategori:</span> <strong id="intipKatNama" style="color: var(--g4-warm-gold);"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Rentang Poin:</span> <strong id="intipKatRentang"></strong></div>
                <div><span style="color: var(--g4-muted);">Keterangan:</span> <strong id="intipKatKet"></strong></div>
            </div>
            <div class="modal-footer border-white border-opacity-10">
                <a href="#" id="intipLinkKategori" class="btn btn-sm btn-add-g4 px-3">Buka Detail</a>
                <button type="button" class="btn btn-sm btn-reset-kat-g4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchKategori');
    const rows = document.querySelectorAll('.kategori-item-row');
    const badgeTotal = document.getElementById('badgeTotalKategori');
    const emptyNotice = document.getElementById('emptyKategoriNotice');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let shown = 0;

            rows.forEach(row => {
                const text = (row.getAttribute('data-search') || '').toLowerCase();
                const match = !q || text.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) shown++;
            });

            if (badgeTotal) badgeTotal.textContent = `${shown} Kategori`;
            if (emptyNotice) emptyNotice.classList.toggle('d-none', shown > 0 || rows.length === 0);
        });
    }

    const modalEl = document.getElementById('modalIntipKategori');
    const modalObj = (modalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.btn-intip-kategori').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('intipKatNama').textContent = this.getAttribute('data-nama') || '-';
            document.getElementById('intipKatRentang').textContent = this.getAttribute('data-rentang') || '-';
            document.getElementById('intipKatKet').textContent = this.getAttribute('data-ket') || '-';
            const link = document.getElementById('intipLinkKategori');
            if (link) link.setAttribute('href', this.getAttribute('data-url') || '#');
            if (modalObj) modalObj.show();
        });
    });
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>