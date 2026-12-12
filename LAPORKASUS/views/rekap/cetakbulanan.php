<?php
$rawBulan  = $_GET['bulan'] ?? ($bulan ?? date('m'));
$tahun     = (int) ($_GET['tahun'] ?? date('Y'));
$rekapList = is_array($rekapList ?? null) ? $rekapList : [];

$namaBulan = [
    1  => 'Januari',   2  => 'Februari', 3  => 'Maret',     4  => 'April',
    5  => 'Mei',       6  => 'Juni',     7  => 'Juli',      8  => 'Agustus',
    9  => 'September', 10 => 'Oktober',  11 => 'November',  12 => 'Desember',
];

if (is_string($rawBulan) && !is_numeric($rawBulan)) {
    $labelPeriode = trim($rawBulan) . ' ' . $tahun;
    $bulanQuery   = urlencode(trim($rawBulan));
} else {
    $bulanAngka   = (int) $rawBulan;
    $labelBulan   = $namaBulan[$bulanAngka] ?? (string) $bulanAngka;
    $labelPeriode = $labelBulan . ' ' . $tahun;
    $bulanQuery   = (string) $bulanAngka;
}

$totalPoin   = 0;
$totalSelesai = 0;
foreach ($rekapList as $item) {
    $totalPoin += (int) ($item['poin'] ?? 0);
    $stRow = mb_strtolower(trim((string) ($item['status'] ?? '')), 'UTF-8');
    if ($stRow === 'selesai') {
        $totalSelesai++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan - <?= htmlspecialchars($labelPeriode) ?></title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #111111;
            margin: 24px;
            background: #f9fafb;
        }
        .sheet-wrap {
            max-width: 1020px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 28px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
        }
        .no-print {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #d1d5db;
        }
        .btn-group-left,
        .btn-group-right {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .btn-back {
            display: inline-block;
            padding: 7px 14px;
            background: #5c0606;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-back:hover {
            background: #3f0303;
        }
        .btn-print {
            padding: 7px 14px;
            background: #111827;
            color: #ffffff;
            border: 1px solid #111827;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-print:hover {
            background: #1f2937;
        }
        .btn-tool {
            padding: 6px 11px;
            background: #f3f4f6;
            color: #111827;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-tool:hover,
        .btn-tool.active {
            background: #fef2f2;
            border-color: #5c0606;
            color: #5c0606;
        }
        .filter-input-print,
        .filter-select-print {
            padding: 6px 10px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-size: 12px;
            color: #111827;
            background: #ffffff;
        }
        .summary-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
            font-size: 11.5px;
            color: #374151;
        }
        .summary-chip {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 5px;
            padding: 5px 10px;
        }
        .summary-chip strong {
            color: #5c0606;
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid #5c0606;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop h3 {
            margin: 0 0 4px;
            color: #5c0606;
            font-size: 16px;
            letter-spacing: 0.4px;
        }
        .kop .periode {
            font-size: 12px;
            color: #374151;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        th, td {
            border: 1px solid #4b5563;
            padding: 7px 9px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f5f5f5;
            font-weight: 700;
            color: #111827;
        }
        body.zebra-mode tbody tr:nth-child(even) {
            background: #fafafa;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .empty-row {
            text-align: center;
            color: #6b7280;
            padding: 18px;
        }
        .ttd-wrap {
            margin-top: 28px;
            display: flex;
            justify-content: flex-end;
        }
        .ttd-box {
            width: 230px;
            text-align: center;
            font-size: 12px;
        }
        .ttd-space {
            height: 60px;
        }
        .print-meta {
            margin-top: 18px;
            font-size: 10.5px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
            display: flex;
            justify-content: space-between;
        }
        @media print {
            .no-print,
            .summary-strip {
                display: none !important;
            }
            body {
                margin: 0;
                background: #ffffff;
            }
            .sheet-wrap {
                max-width: none;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                padding: 12px 16px;
            }
        }
    </style>
</head>
<body class="zebra-mode">
    <div class="sheet-wrap">
        <div class="no-print">
            <div class="btn-group-left">
                <a href="index.php?page=rekap&bulan=<?= $bulanQuery ?>&tahun=<?= $tahun ?>" class="btn-back">
                    &larr; Kembali ke Rekap Laporan
                </a>
                <button type="button" class="btn-print" onclick="window.print()">
                    Cetak / Simpan PDF
                </button>
                <button type="button" class="btn-tool active" id="btnToggleZebra">
                    Garis Zebra
                </button>
            </div>

            <div class="btn-group-right">
                <input type="text" id="filterRekapCetak" class="filter-input-print" placeholder="Saring nama / kelas / kasus...">
                <select id="statusRekapCetak" class="filter-select-print">
                    <option value="ALL">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>
                <button type="button" class="btn-tool" id="btnResetRekapCetak">Reset</button>
            </div>
        </div>

        <div class="summary-strip">
            <div class="summary-chip">Jumlah Data: <strong id="statJumlahBaris"><?= count($rekapList) ?></strong></div>
            <div class="summary-chip">Kasus Selesai: <strong><?= $totalSelesai ?></strong></div>
            <div class="summary-chip">Total Poin Tampil: <strong id="statTotalPoinTampil"><?= $totalPoin ?></strong></div>
        </div>

        <div class="kop">
            <h3>REKAPITULASI LAPORAN KASUS SISWA</h3>
            <div class="periode">Periode: <?= htmlspecialchars($labelPeriode) ?></div>
        </div>

        <table id="tabelRekapCetak">
            <thead>
                <tr>
                    <th class="text-center" style="width: 45px;">No</th>
                    <th style="width: 110px;">Tanggal</th>
                    <th>Nama Siswa</th>
                    <th style="width: 110px;">Kelas</th>
                    <th>Jenis Kasus</th>
                    <th class="text-center" style="width: 65px;">Poin</th>
                    <th style="width: 100px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rekapList)): ?>
                    <?php foreach ($rekapList as $i => $row): ?>
                        <?php
                            $tglTampil   = (string) ($row['tanggal'] ?? $row['tgl_kejadian'] ?? $row['created_at'] ?? '-');
                            $namaTampil  = (string) ($row['nama_siswa'] ?? $row['nama'] ?? '-');
                            $kelasTampil = (string) ($row['kelas'] ?? '-');
                            $kasusTampil = (string) ($row['jeniskasus'] ?? $row['namakasus'] ?? '-');
                            $poinVal     = (int) ($row['poin'] ?? 0);
                            $statusTampil= (string) ($row['status'] ?? '-');
                            $cariBlob    = mb_strtolower($tglTampil . ' ' . $namaTampil . ' ' . $kelasTampil . ' ' . $kasusTampil . ' ' . $statusTampil, 'UTF-8');
                        ?>
                        <tr class="rekap-cetak-row"
                            data-poin="<?= $poinVal ?>"
                            data-status="<?= htmlspecialchars(mb_strtolower(trim($statusTampil), 'UTF-8')) ?>"
                            data-search="<?= htmlspecialchars($cariBlob) ?>">
                            <td class="text-center row-no"><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($tglTampil) ?></td>
                            <td><?= htmlspecialchars($namaTampil) ?></td>
                            <td><?= htmlspecialchars($kelasTampil) ?></td>
                            <td><?= htmlspecialchars($kasusTampil) ?></td>
                            <td class="text-center"><?= $poinVal ?></td>
                            <td><?= htmlspecialchars($statusTampil) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="rowTotalPoinCetak">
                        <td colspan="5" class="text-end"><strong>Total Poin</strong></td>
                        <td class="text-center"><strong id="cellTotalPoinCetak"><?= $totalPoin ?></strong></td>
                        <td></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-row">
                            Tidak ada data laporan pada periode <?= htmlspecialchars($labelPeriode) ?>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="ttd-wrap">
            <div class="ttd-box">
                <div>Karang Baru, <?= date('d/m/Y') ?></div>
                <div>Guru BK / Koordinator</div>
                <div class="ttd-space"></div>
                <div><strong>_________________________</strong></div>
            </div>
        </div>

        <div class="print-meta">
            <span>Sistem Layanan Bimbingan &amp; Konseling</span>
            <span>Dicetak pada: <?= date('d M Y H:i') ?></span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchEl = document.getElementById('filterRekapCetak');
            const statusEl = document.getElementById('statusRekapCetak');
            const resetEl = document.getElementById('btnResetRekapCetak');
            const zebraEl = document.getElementById('btnToggleZebra');
            const rows = document.querySelectorAll('.rekap-cetak-row');
            const statJumlah = document.getElementById('statJumlahBaris');
            const statPoin = document.getElementById('statTotalPoinTampil');
            const cellPoin = document.getElementById('cellTotalPoinCetak');

            function updateRekapFilter() {
                const q = (searchEl?.value || '').trim().toLowerCase();
                const st = (statusEl?.value || 'ALL').toLowerCase();
                let count = 0;
                let sumPoin = 0;

                rows.forEach(row => {
                    const rowSt = (row.getAttribute('data-status') || '').toLowerCase();
                    const rowBlob = (row.getAttribute('data-search') || '').toLowerCase();
                    const matchSt = (st === 'all') || rowSt.includes(st);
                    const matchQ = !q || rowBlob.includes(q);

                    if (matchSt && matchQ) {
                        row.style.display = '';
                        count++;
                        sumPoin += parseInt(row.getAttribute('data-poin') || '0', 10) || 0;
                        const noCell = row.querySelector('.row-no');
                        if (noCell) noCell.textContent = String(count);
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (statJumlah) statJumlah.textContent = String(count);
                if (statPoin) statPoin.textContent = String(sumPoin);
                if (cellPoin) cellPoin.textContent = String(sumPoin);
            }

            if (searchEl) searchEl.addEventListener('input', updateRekapFilter);
            if (statusEl) statusEl.addEventListener('change', updateRekapFilter);

            if (resetEl) {
                resetEl.addEventListener('click', function () {
                    if (searchEl) searchEl.value = '';
                    if (statusEl) statusEl.value = 'ALL';
                    updateRekapFilter();
                });
            }

            if (zebraEl) {
                zebraEl.addEventListener('click', function () {
                    document.body.classList.toggle('zebra-mode');
                    this.classList.toggle('active', document.body.classList.contains('zebra-mode'));
                });
            }
        });
    </script>
</body>
</html>