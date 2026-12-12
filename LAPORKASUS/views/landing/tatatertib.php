<?php require __DIR__ . '/../component/landing/navbar.php'; ?>

<?php
$daftarKasus = is_array($daftarKasus ?? null) ? $daftarKasus : [];
$totalKasus = count($daftarKasus);

$kategoriUnik = [];
$poinTertinggi = 0;

foreach ($daftarKasus as $item) {
    $kat = trim((string)($item['namakategori'] ?? 'Umum'));
    if ($kat !== '' && !in_array($kat, $kategoriUnik, true)) {
        $kategoriUnik[] = $kat;
    }
    $poin = (int)($item['poinpelanggaran'] ?? 0);
    if ($poin > $poinTertinggi) {
        $poinTertinggi = $poin;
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

    .tatib-g4-page {
        position: relative;
        min-height: calc(100vh - 76px);
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        overflow: hidden;
    }

    .tatib-g4-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(245, 243, 248, 0.022) 1px, transparent 1px),
            linear-gradient(90deg, rgba(245, 243, 248, 0.022) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 85%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 85%);
        pointer-events: none;
    }

    .badge-tatib-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        backdrop-filter: blur(10px);
        font-weight: 500;
    }

    .text-tatib-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stat-g4-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        border-radius: 18px;
        padding: 14px 18px;
    }

    .glass-table-g4 {
        position: relative;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 24px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 26px 60px rgba(0, 0, 0, 0.82),
            inset 0 1px 1px rgba(245, 243, 248, 0.15);
        overflow: hidden;
    }

    .tatib-g4-input,
    .tatib-g4-select {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.26) !important;
        color: var(--g4-silver) !important;
        border-radius: 12px !important;
        font-size: 0.88rem;
    }

    .tatib-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.45);
    }

    .tatib-g4-input:focus,
    .tatib-g4-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .tatib-g4-select option {
        background-color: #160d1c;
        color: var(--g4-silver);
    }

    .table-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        margin-bottom: 0;
    }

    .table-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 14px 16px;
    }

    .table-g4 tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .badge-cat-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.34) 0%, rgba(230, 195, 136, 0.16) 100%);
        color: var(--g4-silver);
        border: 1px solid rgba(230, 195, 136, 0.34);
        padding: 6px 12px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .poin-pill-g4 {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.85rem;
        background: rgba(230, 195, 136, 0.16);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.38);
    }

    .btn-g4-reset {
        background: rgba(255, 255, 255, 0.035);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .btn-g4-reset:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }
</style>

<div class="tatib-g4-page py-5">
    <div class="tatib-g4-grid"></div>

    <div class="container position-relative" style="z-index: 2;">
        <!-- Header Halaman -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center badge-tatib-g4 px-3 py-1.5 rounded-pill mb-3 small">
                <i class="fas fa-gavel me-2"></i>
                <span>Pedoman Kedisiplinan &amp; Pembinaan Siswa</span>
            </div>
            <h2 class="display-6 fw-bold mb-2">
                Daftar Poin &amp; <span class="text-tatib-g4">Pelanggaran Tata Tertib</span>
            </h2>
            <p class="mx-auto mb-0" style="color: var(--g4-muted); max-width: 620px;">
                Acuan resmi kategori pelanggaran dan bobot poin kedisiplinan siswa yang dikelola secara transparan dan objektif.
            </p>
        </div>

        <!-- Ringkasan Statistik Singkat -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-g4-card d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 44px; height: 44px; background: rgba(230, 195, 136, 0.12); border: 1px solid rgba(230, 195, 136, 0.36);">
                        <i class="fas fa-layer-group" style="color: var(--g4-warm-gold);"></i>
                    </div>
                    <div>
                        <div class="small" style="color: var(--g4-muted);">Total Jenis Pelanggaran</div>
                        <div class="fs-5 fw-bold" style="color: var(--g4-silver);" id="statTotalKasus"><?= $totalKasus ?> <span class="fs-6 fw-normal" style="color: var(--g4-muted);">Item</span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-g4-card d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 44px; height: 44px; background: rgba(230, 195, 136, 0.12); border: 1px solid rgba(230, 195, 136, 0.36);">
                        <i class="fas fa-tags" style="color: var(--g4-warm-gold);"></i>
                    </div>
                    <div>
                        <div class="small" style="color: var(--g4-muted);">Kategori Terdaftar</div>
                        <div class="fs-5 fw-bold" style="color: var(--g4-silver);"><?= count($kategoriUnik) ?> <span class="fs-6 fw-normal" style="color: var(--g4-muted);">Kategori</span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-g4-card d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 44px; height: 44px; background: rgba(230, 195, 136, 0.12); border: 1px solid rgba(230, 195, 136, 0.36);">
                        <i class="fas fa-exclamation-circle" style="color: var(--g4-warm-gold);"></i>
                    </div>
                    <div>
                        <div class="small" style="color: var(--g4-muted);">Bobot Poin Tertinggi</div>
                        <div class="fs-5 fw-bold" style="color: var(--g4-warm-gold);">+<?= $poinTertinggi ?> <span class="fs-6 fw-normal" style="color: var(--g4-muted);">Poin</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Utama Tabel & Filter -->
        <div class="glass-table-g4 p-4">
            <div class="row g-3 align-items-center justify-content-between mb-4">
                <div class="col-md-5">
                    <input type="text" id="searchTatib" class="form-control tatib-g4-input" placeholder="Cari jenis pelanggaran atau deskripsi...">
                </div>
                <div class="col-md-4">
                    <select id="filterKategori" class="form-select tatib-g4-select">
                        <option value="ALL">Semua Kategori</option>
                        <?php foreach ($kategoriUnik as $kat): ?>
                            <option value="<?= htmlspecialchars(mb_strtolower($kat, 'UTF-8')) ?>">
                                <?= htmlspecialchars($kat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-auto">
                    <button type="button" id="btnResetTatib" class="btn btn-g4-reset px-3 py-2 small fw-semibold w-100">
                        <i class="fas fa-rotate-left me-1"></i> Reset
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-g4 align-middle" id="tabelTataTertib">
                    <thead>
                        <tr>
                            <th style="width: 65px;">No</th>
                            <th>Kategori</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 110px;">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($totalKasus > 0): ?>
                            <?php foreach ($daftarKasus as $i => $row): ?>
                                <?php
                                    $katRaw = (string)($row['namakategori'] ?? '');
                                    $kasusRaw = (string)($row['namakasus'] ?? '');
                                    $deskRaw = (string)($row['deskripsi'] ?? '');
                                    $poinVal = (int)($row['poinpelanggaran'] ?? 0);
                                    $searchBlob = mb_strtolower($katRaw . ' ' . $kasusRaw . ' ' . $deskRaw, 'UTF-8');
                                ?>
                                <tr class="tatib-row"
                                    data-kategori="<?= htmlspecialchars(mb_strtolower(trim($katRaw), 'UTF-8')) ?>"
                                    data-search="<?= htmlspecialchars($searchBlob) ?>">
                                    <td class="row-index fw-semibold" style="color: var(--g4-muted);"><?= $i + 1 ?></td>
                                    <td><span class="badge-cat-g4"><?= htmlspecialchars($katRaw) ?></span></td>
                                    <td class="fw-semibold" style="color: var(--g4-silver);"><?= htmlspecialchars($kasusRaw) ?></td>
                                    <td class="small" style="color: var(--g4-muted);"><?= htmlspecialchars($deskRaw) ?></td>
                                    <td class="text-center"><span class="poin-pill-g4">+<?= $poinVal ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5" style="color: var(--g4-muted);">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block" style="color: var(--g4-warm-gold);"></i>
                                    Belum ada data poin tata tertib yang tersedia.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div id="emptyFilterNotice" class="text-center py-4 d-none" style="color: var(--g4-muted);">
                <i class="fas fa-search fa-lg mb-2 d-block" style="color: var(--g4-warm-gold);"></i>
                Tidak ada data pelanggaran yang cocok dengan pencarian atau filter kategori.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchTatib');
    const filterSelect = document.getElementById('filterKategori');
    const resetBtn = document.getElementById('btnResetTatib');
    const rows = document.querySelectorAll('.tatib-row');
    const emptyNotice = document.getElementById('emptyFilterNotice');
    const statTotalKasus = document.getElementById('statTotalKasus');

    function applyFilter() {
        const keyword = searchInput.value.trim().toLowerCase();
        const selectedCat = filterSelect.value.toLowerCase();
        let visibleCount = 0;

        rows.forEach(row => {
            const rowCat = (row.getAttribute('data-kategori') || '').toLowerCase();
            const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();

            const matchCat = (selectedCat === 'all') || (rowCat === selectedCat);
            const matchKeyword = (keyword === '') || rowSearch.includes(keyword);

            if (matchCat && matchKeyword) {
                row.style.display = '';
                visibleCount++;
                const indexCell = row.querySelector('.row-index');
                if (indexCell) {
                    indexCell.textContent = visibleCount;
                }
            } else {
                row.style.display = 'none';
            }
        });

        if (statTotalKasus) {
            statTotalKasus.innerHTML = `${visibleCount} <span class="fs-6 fw-normal" style="color: rgba(245, 243, 248, 0.72);">Item</span>`;
        }

        if (emptyNotice) {
            emptyNotice.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
        }
    }

    searchInput.addEventListener('input', applyFilter);
    filterSelect.addEventListener('change', applyFilter);

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterSelect.value = 'ALL';
        applyFilter();
    });
});
</script>

<?php require __DIR__ . '/../component/landing/footer.php'; ?>