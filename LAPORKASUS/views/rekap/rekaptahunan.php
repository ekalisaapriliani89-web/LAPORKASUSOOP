<!-- views/Rekap/cetakbulanan.php -->
<?php
$bulanRaw  = $_GET['bulan'] ?? ($bulan ?? date('m'));
$tahun     = (int) ($_GET['tahun'] ?? ($tahun ?? date('Y')));
$dataRekap = is_array($dataRekap ?? null) ? $dataRekap : (is_array($rekapList ?? null) ? $rekapList : []);

$namaBulan = [
    '01' => 'Januari',   '02' => 'Februari', '03' => 'Maret',     '04' => 'April',
    '05' => 'Mei',       '06' => 'Juni',     '07' => 'Juli',      '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober',  '11' => 'November',  '12' => 'Desember',
];

if (is_string($bulanRaw) && !is_numeric(trim($bulanRaw))) {
    $periodeText = trim($bulanRaw) . ' / Tahun: ' . $tahun;
    $bulanQuery  = urlencode(trim($bulanRaw));
} else {
    $bulanPad    = str_pad((string) (int) $bulanRaw, 2, '0', STR_PAD_LEFT);
    $labelBulan  = $namaBulan[$bulanPad] ?? $bulanPad;
    $periodeText = 'Bulan: ' . $labelBulan . ' (' . $bulanPad . ') / Tahun: ' . $tahun;
    $bulanQuery  = $bulanPad;
}

$totalPoin = 0;
foreach ($dataRekap as $item) {
    $totalPoin += (int) ($item['poinpelanggaran'] ?? $item['poin'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Bulanan - <?= htmlspecialchars($periodeText) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111111;
            background: #ffffff;
        }
        .kop-rekap {
            border-bottom: 2px solid #000000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .btn-kembali-rekap {
            background: #5c0606;
            color: #ffffff;
            border: 1px solid #5c0606;
        }
        .btn-kembali-rekap:hover {
            background: #3d0404;
            color: #ffffff;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="p-4" onload="window.print()">
    <div class="no-print d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2 border-bottom">
        <a href="index.php?page=rekap&action=rekapbulanan&bulan=<?= $bulanQuery ?>&tahun=<?= $tahun ?>" class="btn btn-sm btn-kembali-rekap">
            &larr; Kembali ke Rekap Bulanan
        </a>
        <div class="d-flex align-items-center gap-2">
            <span class="small text-muted">Total Data: <strong><?= count($dataRekap) ?></strong> | Total Poin: <strong><?= $totalPoin ?></strong></span>
            <button type="button" class="btn btn-sm btn-dark" onclick="window.print()">Cetak Ulang</button>
        </div>
    </div>

    <div class="kop-rekap text-center">
        <h4 class="fw-bold mb-1">LAPORAN REKAPITULASI KASUS &amp; BIMBINGAN KONSELING</h4>
        <p class="mb-0">Periode <?= htmlspecialchars($periodeText) ?></p>
    </div>

    <table class="table table-bordered border-dark table-sm align-middle">
        <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 45px;">No</th>
                <th style="width: 110px;">Kode</th>
                <th style="width: 115px;">Tanggal</th>
                <th>Siswa Terlapor</th>
                <th style="width: 115px;">Kelas</th>
                <th>Pelanggaran</th>
                <th class="text-center" style="width: 70px;">Poin</th>
                <th style="width: 105px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dataRekap)): ?>
                <?php foreach ($dataRekap as $i => $r): ?>
                    <?php
                        $kodeLap     = (string) ($r['kodelaporan'] ?? '-');
                        $tglKejadian = (string) ($r['tanggalkejadian'] ?? '-');
                        $namaTerlap  = (string) ($r['namaterlapor'] ?? '-');
                        $kelasTerlap = (string) ($r['kelasterlapor'] ?? '-');
                        $namaKasus   = (string) ($r['namakasus'] ?? '-');
                        $poinPel     = (int) ($r['poinpelanggaran'] ?? $r['poin'] ?? 0);
                        $statusLap   = strtoupper((string) ($r['statuslaporan'] ?? $r['status'] ?? '-'));
                    ?>
                    <tr>
                        <td class="text-center"><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($kodeLap) ?></td>
                        <td><?= htmlspecialchars($tglKejadian) ?></td>
                        <td><?= htmlspecialchars($namaTerlap) ?></td>
                        <td><?= htmlspecialchars($kelasTerlap) ?></td>
                        <td><?= htmlspecialchars($namaKasus) ?></td>
                        <td class="text-center"><?= $poinPel ?></td>
                        <td><?= htmlspecialchars($statusLap) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="6" class="text-end fw-bold">Total Poin</td>
                    <td class="text-center fw-bold"><?= $totalPoin ?></td>
                    <td></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center py-3 text-muted">
                        Tidak ada data laporan rekap untuk periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="row mt-5">
        <div class="col-7"></div>
        <div class="col-5 text-center">
            <p class="mb-5">Mengetahui,<br>Kepala Sekolah</p>
            <p class="fw-bold text-decoration-underline mb-0">( ........................................ )</p>
        </div>
    </div>
</body>
</html>