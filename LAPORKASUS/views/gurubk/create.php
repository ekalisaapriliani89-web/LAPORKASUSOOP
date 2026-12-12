<!-- views/Siswa/create.php -->
<?php require __DIR__ . '/../component/user/navbar.php'; ?>
<div class="card-premium p-4 mx-auto" style="max-width:650px;">
    <h5 class="fw-bold text-crimson mb-3">Tambah Data Siswa</h5>
    <form action="index.php?page=siswa&action=store" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">NIS</label><input type="text" name="nis" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Kelas</label><input type="text" name="kelas" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Jurusan</label><input type="text" name="jurusan" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Jenis Kelamin</label><select name="jeniskelamin" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">No HP</label><input type="text" name="nohp" class="form-control"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Password Login</label><input type="password" name="password" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Foto Siswa</label><input type="file" name="foto" class="form-control"></div>
        </div>
        <button type="submit" class="btn btn-crimson mt-4">Simpan Siswa</button>
    </form>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>