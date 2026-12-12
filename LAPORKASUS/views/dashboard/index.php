<?php
$title = 'Dashboard Utama';
require __DIR__ . '/../component/user/navbar.php';

$totalLaporan   = (int)($totalLaporan ?? 0);
$menunggu       = (int)($menunggu ?? 0);
$diproses       = (int)($diproses ?? 0);
$selesai        = (int)($selesai ?? 0);
$laporanTerbaru = is_array($laporanTerbaru ?? null) ? $laporanTerbaru : [];
$grafikKategori = is_array($grafikKategori ?? null) ? $grafikKategori : [];

$persenSelesai = $totalLaporan > 0 ? round(($selesai / $totalLaporan) * 100) : 0;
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

    .dash-g4-wrap {
        position: relative;
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        border-radius: 24px;
        padding: 24px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow: 0 26px 60px rgba(0, 0, 0, 0.75);
    }

    .text-dash-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .badge-dash-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        font-size: 0.75rem;
        font-weight: 500;
    }

    .glass-stat-g4 {
        position: relative;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-radius: 20px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        padding: 20px;
        height: 100%;
        cursor: pointer;
        box-shadow: 0 18px 38px rgba(0, 0, 0, 0.55), inset 0 1px 1px rgba(245, 243, 248, 0.15);
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .glass-stat-g4:hover {
        transform: translateY(-3px);
        border-color: rgba(230, 195, 136, 0.55);
    }

    .glass-stat-g4.active-filter {
        border-color: var(--g4-warm-gold);
        box-shadow: 0 0 0 1px var(--g4-warm-gold), 0 20px 42px rgba(0, 0, 0, 0.68);
        background: linear-gradient(145deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
    }

    .stat-g4-total { border-left: 4px solid var(--g4-warm-gold) !important; }
    .stat-g4-wait  { border-left: 4px solid #f59e0b !important; }
    .stat-g4-proc  { border-left: 4px solid var(--g4-lavender-silver) !important; }
    .stat-g4-done  { border-left: 4px solid #34d399 !important; }

    .glass-panel-g4 {
        position: relative;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 22px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow: 0 22px 48px rgba(0, 0, 0, 0.65), inset 0 1px 1px rgba(245, 243, 248, 0.15);
    }

    .dash-g4-input {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.26) !important;
        color: var(--g4-silver) !important;
        border-radius: 10px !important;
        font-size: 0.82rem;
    }

    .dash-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.45);
    }

    .dash-g4-input:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .btn-g4-mini {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 9px;
        font-size: 0.75rem;
        padding: 5px 10px;
        transition: all 0.2s ease;
    }

    .btn-g4-mini:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .table-dash-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
    }

    .table-dash-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 12px 14px;
    }

    .table-dash-g4 tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .status-badge-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.3) 0%, rgba(230, 195, 136, 0.15) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.4px;
    }

    .copy-code-btn {
        background: transparent;
        border: 0;
        color: var(--g4-silver);
        font-weight: 700;
        padding: 0;
        cursor: pointer;
        text-align: left;
    }

    .copy-code-btn:hover {
        color: var(--g4-warm-gold);
    }

    .g4-progress-bar-wrap {
        height: 7px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
    }

    .g4-progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--g4-lavender-silver) 0%, var(--g4-warm-gold) 100%);
    }

    .modal-content.g4-modal {
        background: linear-gradient(145deg, #160d1c 0%, #1c120e 100%);
        color: var(--g4-silver);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 20px;
    }
</style>

<div class="dash-g4-wrap my-2">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <span class="badge rounded-pill badge-dash-g4 px-3 py-1.5 mb-1">
                <i class="fas fa-chart-line me-1"></i> Ringkasan Sistem BK
            </span>
            <h4 class="fw-bold mb-0"><span class="text-dash-g4">Dashboard Utama</span></h4>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge rounded-pill badge-dash-g4 px-3 py-1.5" id="toastCopyBadge" style="opacity: 0; transition: opacity 0.2s ease;">
                <i class="fas fa-check me-1"></i>Kode tersalin
            </span>
            <button type="button" class="btn-g4-mini" id="btnResetDashFilter" title="Tampilkan semua laporan">
                <i class="fas fa-rotate-left me-1"></i>Reset Filter
            </button>
            <div class="small" style="color: var(--g4-muted);">
                <i class="fas fa-calendar-alt me-1" style="color: var(--g4-warm-gold);"></i> <?= date('d M Y') ?>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Statistik (Bisa Diklik untuk Filter Status) -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="glass-stat-g4 stat-g4-total active-filter" data-status-filter="ALL" role="button" tabindex="0">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="small fw-semibold" style="color: var(--g4-muted);">TOTAL LAPORAN</span>
                    <i class="fas fa-folder-open" style="color: var(--g4-warm-gold);"></i>
                </div>
                <div class="fs-2 fw-bold mt-2" style="color: var(--g4-warm-gold);"><?= $totalLaporan ?></div>
                <div style="font-size: 0.72rem; color: var(--g4-muted);">Klik untuk tampilkan semua</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="glass-stat-g4 stat-g4-wait" data-status-filter="menunggu" role="button" tabindex="0">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="small fw-semibold" style="color: var(--g4-muted);">MENUNGGU VERIFIKASI</span>
                    <i class="fas fa-hourglass-half text-warning"></i>
                </div>
                <div class="fs-2 fw-bold text-warning mt-2"><?= $menunggu ?></div>
                <div style="font-size: 0.72rem; color: var(--g4-muted);">Klik untuk filter menunggu</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="glass-stat-g4 stat-g4-proc" data-status-filter="diproses" role="button" tabindex="0">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="small fw-semibold" style="color: var(--g4-muted);">SEDANG DIPROSES</span>
                    <i class="fas fa-spinner" style="color: var(--g4-lavender-silver);"></i>
                </div>
                <div class="fs-2 fw-bold mt-2" style="color: var(--g4-lavender-silver);"><?= $diproses ?></div>
                <div style="font-size: 0.72rem; color: var(--g4-muted);">Klik untuk filter diproses</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="glass-stat-g4 stat-g4-done" data-status-filter="selesai" role="button" tabindex="0">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="small fw-semibold" style="color: var(--g4-muted);">KASUS SELESAI</span>
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="fs-2 fw-bold text-success mt-2"><?= $selesai ?></div>
                <div class="mt-2">
                    <div class="d-flex justify-content-between mb-1" style="font-size: 0.7rem; color: var(--g4-muted);">
                        <span>Tingkat Selesai</span>
                        <span style="color: var(--g4-warm-gold);"><?= $persenSelesai ?>%</span>
                    </div>
                    <div class="g4-progress-bar-wrap">
                        <div class="g4-progress-bar-fill" style="width: <?= $persenSelesai ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan Terbaru & Grafik Kategori -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="glass-panel-g4 p-4 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h6 class="fw-bold mb-0" style="color: var(--g4-warm-gold);">
                        <i class="fas fa-clock-rotate-left me-2"></i>Laporan Kasus Terbaru
                    </h6>
                    <input type="text" id="filterDashboardLaporan" class="form-control dash-g4-input w-auto" placeholder="Cari kode / terlapor / kasus...">
                </div>

                <div class="table-responsive">
                    <table class="table table-dash-g4 align-middle mb-0" id="tabelDashboardLaporan">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Terlapor</th>
                                <th>Kasus</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($laporanTerbaru)): ?>
                                <?php foreach ($laporanTerbaru as $l): ?>
                                    <?php
                                        $kodeStr     = (string)($l['kodelaporan'] ?? '-');
                                        $terlaporStr = (string)($l['namaterlapor'] ?? '-');
                                        $kelasStr    = (string)($l['kelasterlapor'] ?? '');
                                        $kasusStr    = (string)($l['namakasus'] ?? '-');
                                        $statusStr   = (string)($l['statuslaporan'] ?? 'menunggu');
                                        $statusNorm  = mb_strtolower(trim($statusStr), 'UTF-8');
                                        $blobCari     = mb_strtolower($kodeStr . ' ' . $terlaporStr . ' ' . $kelasStr . ' ' . $kasusStr . ' ' . $statusStr, 'UTF-8');
                                    ?>
                                    <tr class="dash-laporan-row"
                                        data-status="<?= htmlspecialchars($statusNorm) ?>"
                                        data-search="<?= htmlspecialchars($blobCari) ?>">
                                        <td>
                                            <button type="button" class="copy-code-btn small" data-copy-code="<?= htmlspecialchars($kodeStr) ?>" title="Klik untuk salin kode">
                                                <?= htmlspecialchars($kodeStr) ?> <i class="far fa-copy ms-1" style="font-size: 0.7rem; color: var(--g4-warm-gold);"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <span style="color: var(--g4-silver);"><?= htmlspecialchars($terlaporStr) ?></span>
                                            <?php if ($kelasStr !== ''): ?>
                                                <small style="color: var(--g4-muted);">(<?= htmlspecialchars($kelasStr) ?>)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small" style="color: var(--g4-muted);"><?= htmlspecialchars($kasusStr) ?></td>
                                        <td>
                                            <span class="status-badge-g4 text-uppercase">
                                                <?= htmlspecialchars($statusStr) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button type="button"
                                                class="btn-g4-mini btn-detail-ringkas"
                                                data-kode="<?= htmlspecialchars($kodeStr) ?>"
                                                data-terlapor="<?= htmlspecialchars($terlaporStr . ($kelasStr !== '' ? ' (' . $kelasStr . ')' : '')) ?>"
                                                data-kasus="<?= htmlspecialchars($kasusStr) ?>"
                                                data-status="<?= htmlspecialchars(strtoupper($statusStr)) ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center small py-4" style="color: var(--g4-muted);">
                                        Belum ada laporan kasus terbaru.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div id="dashEmptyFilter" class="text-center small py-3 d-none" style="color: var(--g4-muted);">
                    Tidak ada laporan yang cocok dengan filter saat ini.
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="glass-panel-g4 p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold mb-0" style="color: var(--g4-warm-gold);">
                        <i class="fas fa-chart-pie me-2"></i>Statistik Berdasarkan Kategori
                    </h6>
                    <span style="font-size: 0.7rem; color: var(--g4-muted);">Klik irisan untuk filter</span>
                </div>
                <div class="my-auto py-2">
                    <canvas id="chartKategori" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Singkat -->
<div class="modal fade" id="modalRingkasLaporan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content g4-modal p-2">
            <div class="modal-header border-white border-opacity-10">
                <h6 class="modal-title fw-bold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-file-shield me-2"></i>Ringkasan Tiket Laporan
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2"><span style="color: var(--g4-muted);">Kode Tiket:</span> <strong id="mKode" style="color: var(--g4-warm-gold);"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Terlapor:</span> <strong id="mTerlapor"></strong></div>
                <div class="mb-2"><span style="color: var(--g4-muted);">Jenis Kasus:</span> <strong id="mKasus"></strong></div>
                <div><span style="color: var(--g4-muted);">Status Saat Ini:</span> <span class="status-badge-g4 ms-1" id="mStatus"></span></div>
            </div>
            <div class="modal-footer border-white border-opacity-10">
                <button type="button" class="btn-g4-mini" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById('filterDashboardLaporan');
    const rows = document.querySelectorAll('.dash-laporan-row');
    const statCards = document.querySelectorAll('.glass-stat-g4[data-status-filter]');
    const resetBtn = document.getElementById('btnResetDashFilter');
    const emptyNotice = document.getElementById('dashEmptyFilter');
    const toastBadge = document.getElementById('toastCopyBadge');

    let activeStatus = 'ALL';

    function filterRows() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        let visible = 0;

        rows.forEach(row => {
            const st = (row.getAttribute('data-status') || '').toLowerCase();
            const blob = (row.getAttribute('data-search') || '').toLowerCase();

            const matchStatus = (activeStatus === 'ALL') || st.includes(activeStatus);
            const matchQuery  = (!q || blob.includes(q));

            if (matchStatus && matchQuery) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (emptyNotice) {
            emptyNotice.classList.toggle('d-none', visible > 0 || rows.length === 0);
        }
    }

    statCards.forEach(card => {
        card.addEventListener('click', function () {
            const targetStatus = this.getAttribute('data-status-filter') || 'ALL';
            if (activeStatus === targetStatus && targetStatus !== 'ALL') {
                activeStatus = 'ALL';
            } else {
                activeStatus = targetStatus;
            }

            statCards.forEach(c => c.classList.remove('active-filter'));
            const matchCard = document.querySelector(`.glass-stat-g4[data-status-filter="${activeStatus}"]`);
            if (matchCard) matchCard.classList.add('active-filter');

            filterRows();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterRows);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            activeStatus = 'ALL';
            if (searchInput) searchInput.value = '';
            statCards.forEach(c => c.classList.remove('active-filter'));
            const allCard = document.querySelector('.glass-stat-g4[data-status-filter="ALL"]');
            if (allCard) allCard.classList.add('active-filter');
            filterRows();
        });
    }

    // Salin kode laporan sekali klik
    document.querySelectorAll('[data-copy-code]').forEach(btn => {
        btn.addEventListener('click', function () {
            const code = this.getAttribute('data-copy-code') || '';
            if (!code || code === '-') return;
            navigator.clipboard?.writeText(code).catch(() => {});
            if (toastBadge) {
                toastBadge.innerHTML = `<i class="fas fa-check me-1"></i>Tersalin: ${code}`;
                toastBadge.style.opacity = '1';
                setTimeout(() => { toastBadge.style.opacity = '0'; }, 1600);
            }
        });
    });

    // Modal ringkasan laporan
    const modalEl = document.getElementById('modalRingkasLaporan');
    const bsModal = (modalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.btn-detail-ringkas').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('mKode').textContent = this.getAttribute('data-kode') || '-';
            document.getElementById('mTerlapor').textContent = this.getAttribute('data-terlapor') || '-';
            document.getElementById('mKasus').textContent = this.getAttribute('data-kasus') || '-';
            document.getElementById('mStatus').textContent = this.getAttribute('data-status') || '-';
            if (bsModal) bsModal.show();
        });
    });

    // Grafik Doughnut + klik kategori untuk memfilter tabel
    const canvas = document.getElementById('chartKategori');
    if (!canvas || typeof Chart === 'undefined') return;

    const labels = <?= json_encode(array_column($grafikKategori, 'namakategori')) ?>;
    const values = <?= json_encode(array_map('intval', array_column($grafikKategori, 'jumlah'))) ?>;

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: labels.length ? labels : ['Belum Ada Data'],
            datasets: [{
                data: values.length ? values : [1],
                backgroundColor: ['#e6c388', '#a855f7', '#d4cedc', '#c79a6b', '#34d399'],
                borderColor: 'rgba(18, 10, 24, 0.75)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            onClick: function (event, elements) {
                if (!elements || !elements.length || !labels.length || !searchInput) return;
                const idx = elements[0].index;
                searchInput.value = labels[idx] || '';
                filterRows();
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#f5f3f8',
                        padding: 14
                    }
                }
            }
        }
    });
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>