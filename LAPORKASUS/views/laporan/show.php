<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:780px;">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
        <h5 class="fw-bold text-crimson mb-0">Detail Laporan: <?= $laporan['kodelaporan'] ?></h5>
        <span class="badge bg-crimson text-uppercase"><?= $laporan['statuslaporan'] ?></span>
    </div>
    <table class="table table-borderless">
        <tr><th width="200">Pelapor</th><td>: <?= ($laporan['isanonim'] && $_SESSION['role']!=='admin') ? 'Anonim (Dirahasiakan)' : htmlspecialchars($laporan['namapelapor']) ?></td></tr>
        <tr><th>Terlapor / Tersangka</th><td>: <strong><?= htmlspecialchars($laporan['namaterlapor']) ?></strong> (<?= $laporan['kelasterlapor'] ?>)</td></tr>
        <tr><th>Jenis Kasus</th><td>: <?= htmlspecialchars($laporan['namakasus']) ?> (<?= $laporan['namakategori'] ?> — +<?= $laporan['poinpelanggaran'] ?> Poin)</td></tr>
        <tr><th>Waktu & Lokasi</th><td>: <?= $laporan['tanggalkejadian'] ?> di <?= htmlspecialchars($laporan['lokasikejadian']) ?></td></tr>
        <tr><th>Kronologi</th><td>: <?= nl2br(htmlspecialchars($laporan['kronologi'])) ?></td></tr>
        <?php if ($laporan['buktifoto']): ?>
        <tr><th>Bukti Foto</th><td><img src="assets/images/bukti_kasus/<?= $laporan['buktifoto'] ?>" class="img-fluid rounded shadow-sm" style="max-height:280px;"></td></tr>
        <?php endif; ?>
    </table>
    <a href="index.php?page=laporan" class="btn btn-secondary">Kembali</a>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>