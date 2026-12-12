<!-- views/JenisKasus/show.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:600px;">
    <h5 class="fw-bold text-crimson mb-3"><?= htmlspecialchars($jenis['namakasus']) ?></h5>
    <p><strong>Kategori:</strong> <?= htmlspecialchars($jenis['namakategori']) ?></p>
    <p><strong>Poin Pelanggaran:</strong> +<?= $jenis['poinpelanggaran'] ?> Poin</p>
    <p><strong>Deskripsi:</strong> <?= htmlspecialchars($jenis['deskripsi']) ?></p>
    <a href="index.php?page=jeniskasus" class="btn btn-secondary">Kembali</a>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>