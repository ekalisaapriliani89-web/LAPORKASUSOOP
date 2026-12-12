<!-- views/Tindakan/create.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$laporanList = is_array($laporanList ?? null) ? $laporanList : [];
$guruList    = is_array($guruList ?? null) ? $guruList : [];
$selectedId  = (int) ($_GET['idlaporan'] ?? ($old['idlaporan'] ?? 0));

$dbCreateTindakan = null;
if (class_exists('\App\Koneksi')) {
    try {
        $dbCreateTindakan = \App\Koneksi::getConnection();
    } catch (\Throwable $e) {
        $dbCreateTindakan = null;
    }
}

$normNamaCreate = function (string $n): string {
    return mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', $n)), 'UTF-8');
};

$semuaLaporanPoin = [];
if ($dbCreateTindakan instanceof \PDO) {
    try {
        $stAll = $dbCreateTindakan->query("
            SELECT l.idlaporan,
                   l.kodelaporan,
                   l.namaterlapor,
                   l.kelasterlapor,
                   l.kronologi,
                   jk.namakasus,
                   COALESCE(jk.poinpelanggaran, 0) AS poin_kasus
            FROM laporan l
            LEFT JOIN jeniskasus jk ON l.idjeniskasus = jk.idjeniskasus
        ");
        $semuaLaporanPoin = $stAll ? $stAll->fetchAll(\PDO::FETCH_ASSOC) : [];
    } catch (\Throwable $e) {
        $semuaLaporanPoin = [];
    }
}

$hitungInfoKasus = function (int $idLap) use ($semuaLaporanPoin, $normNamaCreate): array {
    $target = null;
    foreach ($semuaLaporanPoin as $item) {
        if ((int) ($item['idlaporan'] ?? 0) === $idLap) {
            $target = $item;
            break;
        }
    }

    if (!$target) {
        return [
            'nama_siswa'  => '-',
            'kelas_siswa' => '-',
            'nama_kasus'  => '-',
            'poin_kasus'  => 0,
            'total_poin'  => 0,
            'saran'       => 'Pilih laporan terlebih dahulu untuk melihat poin dan saran tindak lanjut.',
            'kronologi'   => '',
        ];
    }

    $namaSiswa  = (string) ($target['namaterlapor'] ?? '-');
    $kelasSiswa = (string) ($target['kelasterlapor'] ?? '-');
    $namaKasus  = (string) ($target['namakasus'] ?? '-');
    $poinKasus  = (int) ($target['poin_kasus'] ?? 0);
    $kronologi  = (string) ($target['kronologi'] ?? '');

    $namaNorm  = $normNamaCreate($namaSiswa);
    $totalPoin = 0;
    foreach ($semuaLaporanPoin as $item) {
        if ($namaNorm !== '' && $normNamaCreate((string) ($item['namaterlapor'] ?? '')) === $namaNorm) {
            $totalPoin += (int) ($item['poin_kasus'] ?? 0);
        }
    }

    if ($totalPoin >= 1000) {
        $saran = 'Total poin >= 1000: Direkomendasikan Panggilan Orang Tua / Tindak Lanjut Tegas (Dikeluarkan Tidak Hormat).';
    } elseif ($totalPoin >= 500) {
        $saran = 'Total poin >= 500: Direkomendasikan Panggilan Orang Tua atau SP 2.';
    } else {
        $saran = 'Total poin < 500: Umumnya diawali Pembinaan Langsung atau SP 1 sesuai tingkat pelanggaran.';
    }

    return [
        'nama_siswa'  => $namaSiswa,
        'kelas_siswa' => $kelasSiswa,
        'nama_kasus'  => $namaKasus,
        'poin_kasus'  => $poinKasus,
        'total_poin'  => $totalPoin,
        'saran'       => $saran,
        'kronologi'   => $kronologi,
    ];
};

$infoAwal = $hitungInfoKasus($selectedId);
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
        --g4-border: rgba(245, 243, 248, 0.14);
        --g4-top-grad: rgba(230, 195, 136, 0.42);
    }

    .form-sanksi-g4-card {
        max-width: 820px;
        margin: 12px auto;
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, rgba(7, 6, 9, 0.96) 0%, rgba(27, 16, 34, 0.95) 52%, rgba(46, 29, 20, 0.96) 100%);
        color: var(--g4-silver);
        border-radius: 24px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow: 0 28px 65px rgba(0, 0, 0, 0.82);
    }

    .text-sanksi-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .info-poin-box-g4 {
        background: rgba(10, 7, 13, 0.62);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 16px;
        padding: 14px 16px;
    }

    .form-sanksi-g4-card .form-label {
        color: var(--g4-lavender-silver);
        font-size: 0.84rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .form-sanksi-g4-card .form-control,
    .form-sanksi-g4-card .form-select {
        background-color: rgba(10, 7, 13, 0.72) !important;
        color: var(--g4-silver) !important;
        border: 1px solid rgba(230, 195, 136, 0.28) !important;
        border-radius: 11px !important;
        font-size: 0.86rem;
    }

    .form-sanksi-g4-card .form-control:focus,
    .form-sanksi-g4-card .form-select:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.16) !important;
    }

    .form-sanksi-g4-card .form-control::placeholder {
        color: rgba(212, 206, 220, 0.45) !important;
    }

    .btn-simpan-sanksi-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 999px;
        font-weight: 700;
        padding: 8px 20px;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45);
    }

    .btn-kembali-sanksi-g4 {
        background: rgba(255, 255, 255, 0.05);
        color: var(--g4-lavender-silver) !important;
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 999px;
        font-weight: 600;
        padding: 8px 16px;
        text-decoration: none;
    }
</style>

<div class="form-sanksi-g4-card p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-1">
                Form Keputusan <span class="text-sanksi-g4">Sanksi &amp; Catatan Saksi</span>
            </h5>
            <div class="small" style="color: var(--g4-muted);">
                Catat keputusan pembinaan/sanksi guru BK beserta alasan dan keterangan saksi agar mudah dipahami saat rekap.
            </div>
        </div>
        <div class="d-flex gap-2">
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(230,195,136,0.14); color: var(--g4-warm-gold); border: 1px solid rgba(230,195,136,0.35);">
                <?= count($laporanList) ?> Laporan
            </span>
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(126,63,143,0.25); color: #f5f3f8; border: 1px solid rgba(230,195,136,0.28);">
                <?= count($guruList) ?> Petugas
            </span>
        </div>
    </div>

    <form action="index.php?page=tindakan&action=store" method="POST">
        <div class="mb-3">
            <label for="selectLaporanTindakan" class="form-label">1. Pilih Kasus / Laporan Siswa</label>
            <select name="idlaporan" id="selectLaporanTindakan" class="form-select" required>
                <option value="">-- Pilih laporan kasus --</option>
                <?php foreach ($laporanList as $lap): ?>
                    <?php
                        $idL   = (int) ($lap['idlaporan'] ?? 0);
                        $kodeL = (string) ($lap['kodelaporan'] ?? '');
                        $namaL = (string) ($lap['namaterlapor'] ?? '');
                        $kasusL= (string) ($lap['namakasus'] ?? '');
                        $label = trim($kodeL . ' - ' . $namaL . ($kasusL !== '' ? " ({$kasusL})" : ''));
                    ?>
                    <option value="<?= $idL ?>" <?= $idL === $selectedId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="form-text" style="color: var(--g4-muted);">
                Pilih laporan pelanggaran siswa yang sedang ditangani oleh Guru BK.
            </div>
        </div>

        <!-- Ringkasan Otomatis Poin & Saran Tindak Lanjut -->
        <div class="info-poin-box-g4 mb-4" id="boxInfoPoinKasus">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="fw-semibold" style="color: var(--g4-warm-gold);">
                    <i class="fas fa-circle-info me-1"></i> Ringkasan Pelanggaran &amp; Poin Siswa
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-dark border border-warning text-warning" id="infoPoinKasus">
                        Kasus ini: +<?= (int) $infoAwal['poin_kasus'] ?> Poin
                    </span>
                    <span class="badge bg-warning text-dark" id="infoTotalPoinSiswa">
                        Total Poin Siswa: <?= (int) $infoAwal['total_poin'] ?> Poin
                    </span>
                </div>
            </div>
            <div class="small mb-1">
                <strong>Terlapor:</strong> <span id="infoNamaSiswa"><?= htmlspecialchars($infoAwal['nama_siswa']) ?></span>
                (<span id="infoKelasSiswa"><?= htmlspecialchars($infoAwal['kelas_siswa']) ?></span>) —
                <strong>Pelanggaran:</strong> <span id="infoNamaKasus"><?= htmlspecialchars($infoAwal['nama_kasus']) ?></span>
            </div>
            <div class="small" style="color: var(--g4-lavender-silver);" id="infoSaranTindakan">
                <?= htmlspecialchars($infoAwal['saran']) ?>
            </div>
            <?php if ($infoAwal['kronologi'] !== ''): ?>
                <div class="small mt-1" style="color: var(--g4-muted);" id="infoKronologiKasus">
                    <strong>Kronologi awal:</strong> <?= htmlspecialchars($infoAwal['kronologi']) ?>
                </div>
            <?php else: ?>
                <div class="small mt-1 d-none" style="color: var(--g4-muted);" id="infoKronologiKasus"></div>
            <?php endif; ?>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="selectGuruBk" class="form-label">2. Petugas / Penanggung Jawab BK</label>
                <select name="idgurubk" id="selectGuruBk" class="form-select" required>
                    <?php foreach ($guruList as $g): ?>
                        <?php
                            $idG   = (int) ($g['idgurubk'] ?? $g['id'] ?? 0);
                            $namaG = (string) ($g['nama'] ?? $g['namagurubk'] ?? 'Guru BK');
                            $jabG  = (string) ($g['jabatan'] ?? 'Guru BK');
                        ?>
                        <option value="<?= $idG ?>">
                            <?= htmlspecialchars($namaG . ' (' . $jabG . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text" style="color: var(--g4-muted);">
                    Guru BK yang menangani dan menandatangani keputusan tindakan.
                </div>
            </div>

            <div class="col-md-6">
                <label for="inputTanggalTindakan" class="form-label">3. Tanggal Tindakan Dilakukan</label>
                <input type="date" name="tanggaltindakan" id="inputTanggalTindakan" class="form-control" value="<?= htmlspecialchars($old['tanggaltindakan'] ?? date('Y-m-d')) ?>" required>
                <div class="form-text" style="color: var(--g4-muted);">
                    Tanggal pelaksanaan konseling, pembinaan, atau pemanggilan.
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="inputKeputusanSanksi" class="form-label">4. Keputusan Hukuman / Sanksi (Jelaskan Apa yang Diputuskan)</label>
            <input type="text" name="keputusansanksi" id="inputKeputusanSanksi" class="form-control"
                   value="<?= htmlspecialchars($old['keputusansanksi'] ?? '') ?>"
                   placeholder="Contoh: Pembinaan &amp; menulis surat perjanjian tidak mengulangi, atau Panggilan Orang Tua" required>
            <div class="form-text" style="color: var(--g4-muted);">
                Tuliskan bentuk sanksi atau pembinaan yang disepakati agar mudah dibaca wali murid, kepala sekolah, dan rekap laporan.
            </div>
        </div>

        <div class="mb-3">
            <label for="selectStatusTindakan" class="form-label">5. Tahap / Status Sanksi</label>
            <select name="statustindakan" id="selectStatusTindakan" class="form-select" required>
                <option value="pembinaan">Pembinaan — Bimbingan &amp; teguran awal (umumnya poin &lt; 500)</option>
                <option value="sp1">SP 1 — Surat Peringatan 1 (pelanggaran berulang / menengah)</option>
                <option value="sp2">SP 2 — Surat Peringatan 2 (peringatan keras lanjutan)</option>
                <option value="panggilort">Panggilan Orang Tua — Menghadirkan orang tua/wali ke sekolah (umumnya poin &ge; 500)</option>
            </select>
            <div class="form-text" style="color: var(--g4-muted);">
                Pilih tahap resmi tindakan BK sesuai kondisi pelanggaran dan akumulasi poin siswa.
            </div>
        </div>

        <div class="mb-4">
            <label for="textareaCatatanSaksi" class="form-label">6. Alasan / Catatan Saksi &amp; Hasil Konseling</label>
            <textarea name="catatansaksi" id="textareaCatatanSaksi" rows="3" class="form-control"
                      placeholder="Contoh: Berdasarkan keterangan saksi dan pengakuan siswa, yang bersangkutan mengambil barang milik teman. Siswa bersedia mengembalikan dan dibina wali kelas/BK."><?= htmlspecialchars($old['catatansaksi'] ?? '') ?></textarea>
            <div class="form-text" style="color: var(--g4-muted);">
                Isi keterangan saksi, pengakuan siswa, atau alasan mengapa sanksi tersebut diberikan.
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top border-white border-opacity-10">
            <a href="index.php?page=tindakan" class="btn-kembali-sanksi-g4 btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>

            <div class="d-flex gap-2">
                <button type="reset" class="btn-kembali-sanksi-g4 btn-sm">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </button>
                <button type="submit" class="btn-simpan-sanksi-g4 btn-sm">
                    <i class="fas fa-check me-1"></i> Simpan Keputusan Sanksi
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const infoMap = <?= json_encode(
        array_reduce($semuaLaporanPoin, function ($carry, $item) use ($hitungInfoKasus) {
            $id = (int) ($item['idlaporan'] ?? 0);
            if ($id > 0) {
                $carry[$id] = $hitungInfoKasus($id);
            }
            return $carry;
        }, []),
        JSON_UNESCAPED_UNICODE
    ) ?>;

    const selectLap = document.getElementById('selectLaporanTindakan');
    const elKasusPoin = document.getElementById('infoPoinKasus');
    const elTotalPoin = document.getElementById('infoTotalPoinSiswa');
    const elNama = document.getElementById('infoNamaSiswa');
    const elKelas = document.getElementById('infoKelasSiswa');
    const elKasus = document.getElementById('infoNamaKasus');
    const elSaran = document.getElementById('infoSaranTindakan');
    const elKron = document.getElementById('infoKronologiKasus');

    function updateInfo() {
        const id = parseInt(selectLap?.value || '0', 10);
        const data = infoMap[id] || {
            nama_siswa: '-',
            kelas_siswa: '-',
            nama_kasus: '-',
            poin_kasus: 0,
            total_poin: 0,
            saran: 'Pilih laporan terlebih dahulu untuk melihat poin dan saran tindak lanjut.',
            kronologi: ''
        };

        if (elKasusPoin) elKasusPoin.textContent = `Kasus ini: +${data.poin_kasus} Poin`;
        if (elTotalPoin) elTotalPoin.textContent = `Total Poin Siswa: ${data.total_poin} Poin`;
        if (elNama) elNama.textContent = data.nama_siswa;
        if (elKelas) elKelas.textContent = data.kelas_siswa;
        if (elKasus) elKasus.textContent = data.nama_kasus;
        if (elSaran) elSaran.textContent = data.saran;

        if (elKron) {
            if (data.kronologi && data.kronologi.trim() !== '') {
                elKron.innerHTML = `<strong>Kronologi awal:</strong> ${data.kronologi}`;
                elKron.classList.remove('d-none');
            } else {
                elKron.textContent = '';
                elKron.classList.add('d-none');
            }
        }
    }

    if (selectLap) {
        selectLap.addEventListener('change', updateInfo);
    }
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>