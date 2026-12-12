<!-- views/siswa/create.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<style>
.siswa-card-dark {
    background: linear-gradient(145deg, rgba(36, 18, 16, 0.96), rgba(22, 12, 11, 0.98));
    border: 1px solid rgba(212, 160, 23, 0.35);
    border-radius: 16px;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
    color: #f8fafc;
}
.siswa-card-dark .siswa-title {
    color: #f8fafc;
    font-weight: 700;
}
.siswa-card-dark .form-label {
    color: #e2e8f0 !important;
    font-weight: 600;
}
.siswa-card-dark .form-control,
.siswa-card-dark .form-select {
    background-color: rgba(18, 10, 9, 0.85) !important;
    color: #f8fafc !important;
    border: 1px solid rgba(212, 160, 23, 0.25) !important;
    border-radius: 10px;
}
.siswa-card-dark .form-control:focus,
.siswa-card-dark .form-select:focus {
    background-color: rgba(24, 13, 12, 0.95) !important;
    color: #ffffff !important;
    border-color: #eab308 !important;
    box-shadow: 0 0 0 0.2rem rgba(234, 179, 8, 0.2) !important;
}
.siswa-card-dark .form-control::placeholder {
    color: #94a3b8 !important;
}
.siswa-card-dark .btn-gold-submit {
    background: linear-gradient(135deg, #facc15, #d97706);
    color: #18100c;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    padding: 8px 18px;
}
.siswa-card-dark .btn-gold-submit:hover {
    background: linear-gradient(135deg, #fde047, #f59e0b);
    color: #111827;
}
.siswa-card-dark .btn-back-dark {
    background: rgba(255, 255, 255, 0.06);
    color: #e2e8f0;
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 10px;
    padding: 8px 16px;
}
.siswa-card-dark .btn-back-dark:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
}
</style>

<div class="siswa-card-dark p-4 mx-auto" style="max-width: 720px;">
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom: 1px solid rgba(212, 160, 23, 0.2);">
        <h5 class="siswa-title mb-0">Tambah Data Siswa</h5>
        <a href="index.php?page=siswa" class="btn btn-back-dark btn-sm text-decoration-none">Kembali</a>
    </div>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger py-2 small">
            <?= htmlspecialchars((string) $_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="index.php?page=siswa&action=store" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small">NIS</label>
                <input type="text" name="nis" class="form-control" placeholder="Contoh: 0987654321" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama lengkap siswa" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Kelas</label>
                <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI RPL 2" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" placeholder="Contoh: RPL" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Jenis Kelamin</label>
                <select name="jeniskelamin" class="form-select" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small">No HP</label>
                <input type="text" name="nohp" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
            <div class="col-md-6">
                <label class="form-label small">Password Login</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Foto Siswa</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="index.php?page=siswa" class="btn btn-back-dark text-decoration-none">Batal</a>
            <button type="submit" class="btn btn-gold-submit">Simpan</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>