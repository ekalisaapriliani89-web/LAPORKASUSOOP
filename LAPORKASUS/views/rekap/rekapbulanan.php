<!-- views/Rekap/rekapbulanan.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$bulan     = (string)($_GET['bulan'] ?? ($bulan ?? date('m')));
$tahun     = (int)($_GET['tahun'] ?? ($tahun ?? date('Y')));
$dataRekap = is_array($dataRekap ?? null) ? $dataRekap : (is_array($rekapList ?? null) ? $rekapList : []);

$namaBulan = [
    '01' => 'Januari',   '02' => 'Februari', '03' => 'Maret',     '04' => 'April',
    '05' => 'Mei',       '06' => 'Juni',     '07' => 'Juli',      '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober',  '11' => 'November',  '12' => 'Desember',
];
$bulanPad   = str_pad((string)(int)$bulan, 2, '0', STR_PAD_LEFT);
$labelBulan = $namaBulan[$bulanPad] ?? $bulan;

$totalData    = count($dataRekap);
$totalPoin    = 0;
$totalSelesai = 0;

foreach ($dataRekap as $itemStat) {
    $totalPoin += (int)($itemStat['poinpelanggaran'] ?? $itemStat['poin'] ?? 0);
    $stRow = mb_strtolower(trim((string)($itemStat['statuslaporan'] ?? $itemStat['status'] ?? '')), 'UTF-8');
    if ($stRow === 'selesai') {
        $totalSelesai++;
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

    .rekap-g4-card {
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

    .text-rekap-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .rekap-g4-badge {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .rekap-stat-box {
        background: rgba(10, 7, 13, 0.56);
        border: 1px solid rgba(230, 195, 136, 0.22);
        border-radius: 14px;
        padding: 10px 14px;
    }

    .rekap-g4-input,
    .rekap-g4-select {
        background: rgba(10, 7, 13, 0.66) !important;
        border: 1px solid rgba(230, 195, 136, 0.25) !important;
        color: var(--g4-silver) !important;
        border-radius: 10px !important;
        font-size: 0.82rem;
    }

    .rekap-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.44);
    }

    .rekap-g4-input:focus,
    .rekap-g4-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .rekap-g4-select option {
        background-color: #160d1c;
        color: var(--g4-silver);
    }

    .btn-filter-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 6px 14px;
        transition: all 0.2s ease;
    }

    .btn-filter-g4:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(230, 195, 136, 0.25);
    }

    .btn-cetak-g4 {
        background: rgba(255, 255, 255, 0.05);
        color: var(--g4-warm-gold) !important;
        border: 1px solid rgba(230, 195, 136, 0.4);
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 6px 14px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-cetak-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.3) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
    }

    .table-rekap-g4 {
        --bs-table-bg: transparent;
        --bs-table-color: var(--g4-silver);
        --bs-table-hover-bg: rgba(230, 195, 136, 0.05);
        --bs-table-hover-color: #ffffff;
        --bs-table-border-color: rgba(255, 255, 255, 0.09);
        margin-bottom: 0;
    }

    .table-rekap-g4 thead th {
        background: rgba(10, 7, 13, 0.68);
        color: var(--g4-warm-gold);
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 1px solid rgba(230, 195, 136, 0.26) !important;
        padding: 12px 13px;
        white-space: nowrap;
    }

    .table-rekap-g4 tbody td {
        padding: 12px 13px;
        vertical-align: middle;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .copy-kode-rekap {
        background: transparent;
        border: 0;
        color: var(--g4-warm-gold);
        font-weight: 700;
        padding: 0;
        cursor: pointer;
    }

    .copy-kode-rekap:hover {
        color: var(--g4-silver);
    }

    .poin-rekap-pill {
        background: rgba(230, 195, 136, 0.14);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .status-rekap-pill {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.3) 0%, rgba(230, 195, 136, 0.14) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.34);
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.4px;
    }
</style>

<div class="rekap-g4-card p-4 my-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <span class="rekap-g4-badge d-inline-block mb-1">
                <i class="fas fa-calendar-check me-1"></i> Periode <?= htmlspecialchars($labelBulan) ?> <?= $tahun ?>
            </span>
            <h5 class="fw-bold mb-0">
                Rekap Laporan Kasus <span class="text-rekap-g4">Bulanan</span>
            </h5>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="rekap-g4-badge" id="notifSalinRekap" style="opacity: 0; transition: opacity 0.2s ease;">
                <i class="fas fa-check me-1"></i>Kode disalin
            </span>

            <form class="d-flex flex-wrap align-items-center gap-2" method="GET" action="index.php" id="formFilterPeriodeRekap">
                <input type="hidden" name="page" value="rekap">
                <input type="hidden" name="action" value="rekapbulanan">

                <select name="bulan" id="selectBulanRekap" class="form-select form-select-sm rekap-g4-select w-auto">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <?php
                            $val = str_pad((string)$m, 2, '0', STR_PAD_LEFT);
                            $nm  = $namaBulan[$val] ?? ('Bulan ' . $val);
                        ?>
                        <option value="<?= $val ?>" <?= $bulanPad === $val ? 'selected' : '' ?>>
                            <?= $val ?> - <?= htmlspecialchars($nm) ?>
                        </option>
                    <?php endfor; ?>
                </select>

                <input type="number" name="tahun" id="inputTahunRekap" value="<?= $tahun ?>" min="2000" max="2099" class="form-control form-control-sm rekap-g4-input" style="width: 96px;">

                <button type="submit" class="btn-filter-g4">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>

                <a href="index.php?page=rekap&action=cetakbulanan&bulan=<?= urlencode($bulanPad) ?>&tahun=<?= $tahun ?>"
                   id="linkCetakRekap"
                   target="_blank"
                   class="btn-cetak-g4">
                    <i class="fas fa-print me-1"></i> Cetak
                </a>
            </form>
        </div>
    </div>

    <!-- Ringkasan Cepat Periode -->
    <div class="row g-2 mb-3">
        <div class="col-4">
            <div class="rekap-stat-box">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">LAPORAN TAMPIL</div>
                <div class="fw-bold fs-6" style="color: var(--g4-warm-gold);" id="statRekapCount"><?= $totalData ?></div>
            </div>
        </div>
        <div class="col-4">
            <div class="rekap-stat-box">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">TOTAL POIN</div>
                <div class="fw-bold fs-6" style="color: var(--g4-silver);" id="statRekapPoin"><?= $totalPoin ?></div>
            </div>
        </div>
        <div class="col-4">
            <div class="rekap-stat-box">
                <div style="font-size: 0.7rem; color: var(--g4-muted);">KASUS SELESAI</div>
                <div class="fw-bold fs-6 text-success"><?= $totalSelesai ?></div>
            </div>
        </div>
    </div>

    <!-- Pencarian & Filter Status di Tabel -->
    <div class="row g-2 mb-3">
        <div class="col-md-8">
            <input type="text" id="cariTabelRekap" class="form-control rekap-g4-input" placeholder="Cari kode, nama terlapor, kelas, atau jenis pelanggaran...">
        </div>
        <div class="col-md-4">
            <select id="statusTabelRekap" class="form-select rekap-g4-select">
                <option value="ALL">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-rekap-g4 align-middle" id="tabelRekapBulanan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Terlapor</th>
                    <th>Jenis Pelanggaran</th>
                    <th>Poin</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalData > 0): ?>
                    <?php foreach ($dataRekap as $i => $r): ?>
                        <?php
                            $kodeRaw      = (string)($r['kodelaporan'] ?? '-');
                            $tglRaw       = (string)($r['tanggalkejadian'] ?? '-');
                            $namaTerlapor = (string)($r['namaterlapor'] ?? '-');
                            $kelasTerlap  = (string)($r['kelasterlapor'] ?? '');
                            $namaKasus    = (string)($r['namakasus'] ?? '-');
                            $poinVal      = (int)($r['poinpelanggaran'] ?? $r['poin'] ?? 0);
                            $statusRaw    = (string)($r['statuslaporan'] ?? $r['status'] ?? '-');

                            $terlaporLabel = $namaTerlapor . ($kelasTerlap !== '' ? ' (' . $kelasTerlap . ')' : '');
                            $blobCari      = mb_strtolower($kodeRaw . ' ' . $tglRaw . ' ' . $terlaporLabel . ' ' . $namaKasus . ' ' . $statusRaw, 'UTF-8');
                        ?>
                        <tr class="rekap-data-row"
                            data-poin="<?= $poinVal ?>"
                            data-status="<?= htmlspecialchars(mb_strtolower(trim($statusRaw), 'UTF-8')) ?>"
                            data-search="<?= htmlspecialchars($blobCari) ?>">
                            <td class="rekap-no-cell" style="color: var(--g4-muted);"><?= $i + 1 ?></td>
                            <td>
                                <button type="button" class="copy-kode-rekap small" data-salin-kode="<?= htmlspecialchars($kodeRaw) ?>" title="Salin kode laporan">
                                    <?= htmlspecialchars($kodeRaw) ?> <i class="far fa-copy ms-1" style="font-size: 0.7rem;"></i>
                                </button>
                            </td>
                            <td class="small" style="color: var(--g4-muted);"><?= htmlspecialchars($tglRaw) ?></td>
                            <td style="color: var(--g4-silver);"><?= htmlspecialchars($terlaporLabel) ?></td>
                            <td style="color: var(--g4-lavender-silver);"><?= htmlspecialchars($namaKasus) ?></td>
                            <td><span class="poin-rekap-pill">+<?= $poinVal ?></span></td>
                            <td><span class="status-rekap-pill text-uppercase"><?= htmlspecialchars($statusRaw) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 small" style="color: var(--g4-muted);">
                            Belum ada data laporan pada periode <?= htmlspecialchars($labelBulan) ?> <?= $tahun ?>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyRekapFilter" class="text-center py-3 d-none small" style="color: var(--g4-muted);">
        Tidak ada baris rekap yang cocok dengan pencarian atau status yang dipilih.
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchEl = document.getElementById('cariTabelRekap');
    const statusEl = document.getElementById('statusTabelRekap');
    const bulanEl = document.getElementById('selectBulanRekap');
    const tahunEl = document.getElementById('inputTahunRekap');
    const cetakLink = document.getElementById('linkCetakRekap');
    const rows = document.querySelectorAll('.rekap-data-row');
    const statCount = document.getElementById('statRekapCount');
    const statPoin = document.getElementById('statRekapPoin');
    const emptyEl = document.getElementById('emptyRekapFilter');
    const notifSalin = document.getElementById('notifSalinRekap');

    function syncPrintUrl() {
        if (!cetakLink) return;
        const b = encodeURIComponent(bulanEl?.value || '<?= htmlspecialchars($bulanPad) ?>');
        const t = encodeURIComponent(tahunEl?.value || '<?= $tahun ?>');
        const st = encodeURIComponent(statusEl?.value || 'ALL');
        cetakLink.href = `index.php?page=rekap&action=cetakbulanan&bulan=${b}&tahun=${t}&status=${st}`;
    }

    function filterRekapRows() {
        const q = (searchEl?.value || '').trim().toLowerCase();
        const st = (statusEl?.value || 'ALL').toLowerCase();
        let shown = 0;
        let sumPoin = 0;

        rows.forEach(row => {
            const rowSt = (row.getAttribute('data-status') || '').toLowerCase();
            const rowBlob = (row.getAttribute('data-search') || '').toLowerCase();
            const matchSt = (st === 'all') || rowSt.includes(st);
            const matchQ = !q || rowBlob.includes(q);

            if (matchSt && matchQ) {
                row.style.display = '';
                shown++;
                sumPoin += parseInt(row.getAttribute('data-poin') || '0', 10) || 0;
                const noCell = row.querySelector('.rekap-no-cell');
                if (noCell) noCell.textContent = String(shown);
            } else {
                row.style.display = 'none';
            }
        });

        if (statCount) statCount.textContent = String(shown);
        if (statPoin) statPoin.textContent = String(sumPoin);
        if (emptyEl) emptyEl.classList.toggle('d-none', shown > 0 || rows.length === 0);
        syncPrintUrl();
    }

    if (searchEl) searchEl.addEventListener('input', filterRekapRows);
    if (statusEl) statusEl.addEventListener('change', filterRekapRows);
    if (bulanEl) bulanEl.addEventListener('change', syncPrintUrl);
    if (tahunEl) tahunEl.addEventListener('input', syncPrintUrl);

    document.querySelectorAll('[data-salin-kode]').forEach(btn => {
        btn.addEventListener('click', function () {
            const kode = this.getAttribute('data-salin-kode') || '';
            if (!kode || kode === '-') return;
            navigator.clipboard?.writeText(kode).catch(() => {});
            if (notifSalin) {
                notifSalin.innerHTML = `<i class="fas fa-check me-1"></i>Kode tersalin: ${kode}`;
                notifSalin.style.opacity = '1';
                setTimeout(() => { notifSalin.style.opacity = '0'; }, 1600);
            }
        });
    });

    syncPrintUrl();
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>