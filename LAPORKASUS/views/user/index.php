<?php
$title = $title ?? 'Manajemen User';
require __DIR__ . '/../component/user/navbar.php';
$userList = is_array($userList ?? null) ? $userList : [];
?>
<div class="card-premium p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-crimson mb-0">Manajemen User</h5>
        <a href="index.php?page=user&action=create" class="btn btn-crimson btn-sm">+ Tambah User</a>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
            <?= htmlspecialchars((string) $_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
            <?= htmlspecialchars((string) $_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($userList)): ?>
                    <?php foreach ($userList as $u): ?>
                        <?php $idUser = (int) ($u['iduser'] ?? $u['id'] ?? 0); ?>
                        <tr>
                            <td class="fw-bold"><?= $idUser ?></td>
                            <td><?= htmlspecialchars((string) ($u['nama'] ?? '-')) ?></td>
                            <td><?= htmlspecialchars((string) ($u['username'] ?? '-')) ?></td>
                            <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars((string) ($u['role'] ?? '-')) ?></span></td>
                            <td>
                                <a href="index.php?page=user&action=show&id=<?= $idUser ?>" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="index.php?page=user&action=edit&id=<?= $idUser ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="index.php?page=user&action=delete&id=<?= $idUser ?>" onclick="return confirm('Hapus user ini?')" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted small py-4">Belum ada data user.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../component/user/footer.php'; ?>