<!-- views/Siswa/edit.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:650px;">
    <h5 class="fw-bold text-crimson mb-3">Edit Data Siswa</h5>
    <form action="index.php?page=siswa&action=update&id=<?= (int) $siswa['idsiswa'] ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="idsiswa" value="<?= (int) $siswa['idsiswa'] ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">NIS</label>
                <input type="text" name="nis" value="<?= htmlspecialchars($siswa['nis'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($siswa['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kelas</label>
                <input type="text" name="kelas" value="<?= htmlspecialchars($siswa['kelas'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Jurusan</label>
                <input type="text" name="jurusan" value="<?= htmlspecialchars($siswa['jurusan'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                <select name="jeniskelamin" class="form-select">
                    <option value="L" <?= ($siswa['jeniskelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= ($siswa['jeniskelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">No HP</label>
                <input type="text" name="nohp" value="<?= htmlspecialchars($siswa['nohp'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Password Baru (Kosongkan jika tetap)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Ganti Foto</label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>
        </div>
        <button type="submit" class="btn btn-crimson mt-4">Update Siswa</button>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>