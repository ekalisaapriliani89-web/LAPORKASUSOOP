<?php require __DIR__ . '/../component/header.php'; ?>
<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<main class="container-fluid p-4 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-white"><?= htmlspecialchars($title ?? 'Data Guru') ?></h4>
            <small style="color: rgba(245, 243, 248, 0.72);">Kelola data Guru BK, Wali Kelas, dan Guru Jurusan</small>
        </div>
        <a href="index.php?page=guru&action=create" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Guru
        </a>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card card-premium shadow-sm" style="background: #1b1022; color: #f5f3f8; border: 1px solid rgba(230, 195, 136, 0.25);">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="60">NO</th>
                            <th>NIP</th>
                            <th>NAMA GURU</th>
                            <th>JENIS GURU</th>
                            <th>KETERANGAN</th>
                            <th>NO. HP</th>
                            <th width="140" class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($guruList)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data guru.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($guruList as $i => $row): ?>
                                <?php
                                $rowId     = (int) ($row['idgurubk'] ?? $row['id'] ?? 0);
                                $nip       = $row['nip'] ?? '-';
                                $nama      = $row['nama'] ?? $row['namalengkap'] ?? $row['namaguru'] ?? $row['username'] ?? '-';
                                $jenisGuru = $row['jenis_guru'] ?? $row['jenisguru'] ?? $row['jabatan'] ?? 'Guru BK';
                                $ketTugas  = $row['keterangan_tugas'] ?? $row['keterangantugas'] ?? '-';
                                $nohp      = $row['nohp'] ?? $row['no_hp'] ?? $row['telepon'] ?? '-';
                                ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars((string) $nip) ?></td>
                                    <td><?= htmlspecialchars((string) $nama) ?></td>
                                    <td><span class="badge bg-warning text-dark"><?= htmlspecialchars((string) $jenisGuru) ?></span></td>
                                    <td><?= htmlspecialchars((string) ($ketTugas !== '' ? $ketTugas : '-')) ?></td>
                                    <td><?= htmlspecialchars((string) ($nohp !== '' ? $nohp : '-')) ?></td>
                                    <td class="text-center">
                                        <a href="index.php?page=guru&action=edit&id=<?= $rowId ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?page=guru&action=delete&id=<?= $rowId ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Hapus data guru ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../component/footerjs.php'; ?>