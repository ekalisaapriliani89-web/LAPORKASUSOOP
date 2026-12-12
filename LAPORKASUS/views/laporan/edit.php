<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:780px;">
    <h5 class="fw-bold text-crimson mb-3">Verifikasi & Edit Laporan (<?= $laporan['kodelaporan'] ?>)</h5>
    <form action="index.php?page=laporan&action=update&id=<?= $laporan['idlaporan'] ?>" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama Terlapor</label><input type="text" name="namaterlapor" value="<?= htmlspecialchars($laporan['namaterlapor']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Kelas Terlapor</label><input type="text" name="kelasterlapor" value="<?= htmlspecialchars($laporan['kelasterlapor']) ?>" class="form-control" required></div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Jenis Pelanggaran</label>
                <select name="idjeniskasus" class="form-select">
                    <?php foreach ($jenisList as $j): ?>
                        <option value="<?= $j['idjeniskasus'] ?>" <?= $j['idjeniskasus']==$laporan['idjeniskasus']?'selected':'' ?>><?= $j['namakasus'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Status Laporan</label>
                <select name="statuslaporan" class="form-select">
                    <?php foreach (['menunggu','diproses','selesai','ditolak'] as $st): ?>
                        <option value="<?= $st ?>" <?= $laporan['statuslaporan']==$st?'selected':'' ?>><?= strtoupper($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tanggal</label><input type="date" name="tanggalkejadian" value="<?= $laporan['tanggalkejadian'] ?>" class="form-control"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Lokasi</label><input type="text" name="lokasikejadian" value="<?= htmlspecialchars($laporan['lokasikejadian']) ?>" class="form-control"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Kronologi</label><textarea name="kronologi" rows="4" class="form-control"><?= htmlspecialchars($laporan['kronologi']) ?></textarea></div>
        </div>
        <button type="submit" class="btn btn-crimson mt-4">Simpan Perubahan</button>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>