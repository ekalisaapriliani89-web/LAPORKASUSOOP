<!-- views/Kategori/show.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:600px;">
    <h5 class="fw-bold text-crimson mb-3">Detail Kategori: <?= htmlspecialchars($kategori['namakategori']) ?></h5>
    <p><strong>Rentang Poin:</strong> <?= $kategori['poinminimal'] ?> - <?= $kategori['poinmaksimal'] ?></p>
    <p><strong>Keterangan:</strong> <?= htmlspecialchars($kategori['keterangan']) ?></p>
    <a href="index.php?page=kategori" class="btn btn-secondary">Kembali</a>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>