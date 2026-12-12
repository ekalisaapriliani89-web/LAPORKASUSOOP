<?php
$title = $title ?? 'Data Guru BK';
require __DIR__ . '/../component/user/navbar.php';
$guruList = is_array($guruList ?? null) ? $guruList : [];
?>
<div class="card-premium p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-crimson mb-0">Data Guru BK</h5>
        <a href="index.php?page=gurubk&action=create" class="btn btn-crimson btn-sm">+ Tambah Guru BK</a>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama Guru BK</th>
                    <th>Spesialisasi / Jabatan</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($guruList)): ?>
                    <?php foreach ($guruList as $g): ?>
                        <?php $idGuru = (int) ($g['idgurubk'] ?? $g['id'] ?? 0); ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($g['nip'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($g['nama'] ?? $g['namaguru'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($g['spesialisasi'] ?? $g['jabatan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($g['nohp'] ?? '-') ?></td>
                            <td>
                                <a href="index.php?page=gurubk&action=show&id=<?= $idGuru ?>" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="index.php?page=gurubk&action=edit&id=<?= $idGuru ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="index.php?page=gurubk&action=delete&id=<?= $idGuru ?>" onclick="return confirm('Hapus data Guru BK ini?')" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted small py-4">Belum ada data Guru BK.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>