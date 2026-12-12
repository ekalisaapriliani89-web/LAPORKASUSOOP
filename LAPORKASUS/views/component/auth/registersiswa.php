<?php require __DIR__ . '/../component/header.php'; ?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background: linear-gradient(135deg, #5c0606, #240101);">
    <div class="card-premium p-4 p-md-5" style="max-width:520px; width:100%;">
        <h4 class="fw-bold text-crimson text-center mb-1">Registrasi Akun Siswa</h4>
        <p class="text-muted text-center small mb-4">Lengkapi biodata sesuai kartu pelajar</p>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger small"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <form action="index.php?page=registersiswa&action=proses" method="POST">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label small fw-semibold">NIS</label><input type="text" name="nis" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Jenis Kelamin</label>
                    <select name="jeniskelamin" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
                </div>
                <div class="col-12"><label class="form-label small fw-semibold">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Kelas</label><input type="text" name="kelas" placeholder="XII RPL 1" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Jurusan</label><input type="text" name="jurusan" placeholder="RPL" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">No. HP / WA</label><input type="text" name="nohp" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
            </div>
            <button type="submit" class="btn btn-crimson w-100 mt-4">Daftar Sekarang</button>
        </form>
        <div class="text-center small mt-3"><a href="index.php?page=loginsiswa" class="text-crimson">Sudah punya akun? Login</a></div>
    </div>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>