<!-- views/JenisKasus/create.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:600px;">
    <h5 class="fw-bold text-crimson mb-3">Tambah Jenis Kasus</h5>
    <form action="index.php?page=jeniskasus&action=store" method="POST">
        <div class="mb-3"><label class="form-label small fw-semibold">Kategori</label>
            <select name="idkategori" class="form-select">
                <?php foreach ($kategoriList as $k): ?><option value="<?= $k['idkategori'] ?>"><?= $k['namakategori'] ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Nama Kasus</label><input type="text" name="namakasus" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Poin Pelanggaran</label><input type="number" name="poinpelanggaran" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control"></textarea></div>
        <button type="submit" class="btn btn-crimson">Simpan</button>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>