<!-- views/Tindakan/edit.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:720px;">
    <h5 class="fw-bold text-crimson mb-3">Edit Keputusan Tindakan</h5>
    <form action="index.php?page=tindakan&action=update&id=<?= $tindakan['idtindakan'] ?>" method="POST">
        <input type="hidden" name="idlaporan" value="<?= $tindakan['idlaporan'] ?>">
        <input type="hidden" name="idgurubk" value="<?= $tindakan['idgurubk'] ?>">
        <div class="mb-3"><label class="form-label small fw-semibold">Tanggal</label><input type="date" name="tanggaltindakan" value="<?= $tindakan['tanggaltindakan'] ?>" class="form-control"></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Keputusan Sanksi</label><input type="text" name="keputusansanksi" value="<?= htmlspecialchars($tindakan['keputusansanksi']) ?>" class="form-control"></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Status</label>
            <select name="statustindakan" class="form-select">
                <?php foreach (['pembinaan','sp1','sp2','sp3','panggilortu','selesai'] as $st): ?>
                    <option value="<?= $st ?>" <?= $tindakan['statustindakan']==$st?'selected':'' ?>><?= strtoupper($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Catatan Saksi</label><textarea name="catatansaksi" rows="3" class="form-control"><?= htmlspecialchars($tindakan['catatansaksi']) ?></textarea></div>
        <button type="submit" class="btn btn-crimson">Update Tindakan</button>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>