<!-- views/Kategori/create.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:600px;">
    <h5 class="fw-bold text-crimson mb-3">Tambah Kategori Kasus</h5>
    <form action="index.php?page=kategori&action=store" method="POST">
        <div class="mb-3"><label class="form-label small fw-semibold">Nama Kategori</label><input type="text" name="namakategori" class="form-control" required></div>
        <div class="row g-3 mb-3">
            <div class="col-6"><label class="form-label small fw-semibold">Poin Minimal</label><input type="number" name="poinminimal" class="form-control" required></div>
            <div class="col-6"><label class="form-label small fw-semibold">Poin Maksimal</label><input type="number" name="poinmaksimal" class="form-control" required></div>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
        <button type="submit" class="btn btn-crimson">Simpan</button>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>