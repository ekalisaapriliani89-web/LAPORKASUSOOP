<!-- views/Tindakan/show.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:720px;">
    <h5 class="fw-bold text-crimson mb-3">Berita Acara Tindakan BK (<?= $tindakan['kodelaporan'] ?>)</h5>
    <table class="table table-borderless">
        <tr><th width="200">Siswa Terlapor</th><td>: <?= htmlspecialchars($tindakan['namaterlapor']) ?> (<?= $tindakan['kelasterlapor'] ?>)</td></tr>
        <tr><th>Tanggal Tindakan</th><td>: <?= $tindakan['tanggaltindakan'] ?></td></tr>
        <tr><th>Keputusan Sanksi</th><td>: <strong><?= htmlspecialchars($tindakan['keputusansanksi']) ?></strong></td></tr>
        <tr><th>Status</th><td>: <span class="badge bg-crimson text-uppercase"><?= $tindakan['statustindakan'] ?></span></td></tr>
        <tr><th>Catatan Saksi</th><td>: <?= nl2br(htmlspecialchars($tindakan['catatansaksi'])) ?></td></tr>
        <tr><th>Guru BK</th><td>: <?= htmlspecialchars($tindakan['namagurubk']) ?></td></tr>
    </table>
    <a href="index.php?page=tindakan" class="btn btn-secondary">Kembali</a>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>