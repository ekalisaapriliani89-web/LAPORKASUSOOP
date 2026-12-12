<?php require __DIR__ . '/../component/header.php'; ?>
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$jenisOptions = $jenisGuruOptions ?? ['Guru BK', 'Wali Kelas', 'Guru Jurusan'];
?>

<main class="container-fluid p-4 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-white"><?= htmlspecialchars($title ?? 'Tambah Data Guru') ?></h4>
            <small style="color: rgba(245, 243, 248, 0.72);">Tambahkan data Guru BK, Wali Kelas, atau Guru Jurusan</small>
        </div>
        <a href="index.php?page=guru" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card card-premium shadow-sm" style="background: #1b1022; color: #f5f3f8; border: 1px solid rgba(230, 195, 136, 0.25);">
        <div class="card-body">
            <form action="index.php?page=guru&action=store" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="jenis_guru" class="form-label text-white">Jenis Guru <span class="text-danger">*</span></label>
                        <select id="jenis_guru" name="jenis_guru" class="form-select bg-dark text-white border-secondary" required>
                            <?php foreach ($jenisOptions as $opt): ?>
                                <option value="<?= htmlspecialchars($opt) ?>"><?= htmlspecialchars($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="nip" class="form-label text-white">NIP <span class="text-danger">*</span></label>
                        <input id="nip" type="text" name="nip" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="col-md-6">
                        <label for="nama" class="form-label text-white">Nama Guru <span class="text-danger">*</span></label>
                        <input id="nama" type="text" name="nama" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="col-md-6">
                        <label for="keterangan_tugas" class="form-label text-white">Keterangan Kelas / Jurusan</label>
                        <input
                            id="keterangan_tugas"
                            type="text"
                            name="keterangan_tugas"
                            class="form-control bg-dark text-white border-secondary"
                            placeholder="Contoh: Wali Kelas XI RPL 2 atau Guru Jurusan TKJ"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="nohp" class="form-label text-white">No. HP</label>
                        <input id="nohp" type="text" name="nohp" class="form-control bg-dark text-white border-secondary">
                    </div>

                    <div class="col-md-6">
                        <label for="alamat" class="form-label text-white">Alamat</label>
                        <input id="alamat" type="text" name="alamat" class="form-control bg-dark text-white border-secondary">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="index.php?page=guru" class="btn btn-outline-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../component/footerjs.php'; ?>