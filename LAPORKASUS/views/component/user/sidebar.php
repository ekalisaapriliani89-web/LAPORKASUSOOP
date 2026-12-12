<?php
$currentPage   = $_GET['page'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? 'index';
$role          = strtolower($_SESSION['role'] ?? 'siswa');

$isDashboard      = ($currentPage === 'dashboard');
$isCreateLaporan  = in_array($currentPage, ['lapor', 'laporan'], true) && $currentAction === 'create';
$isRiwayatLaporan = in_array($currentPage, ['riwayat', 'laporan'], true) && $currentAction !== 'create';
?>

<style>
    :root {
        --g4-void: #070609;
        --g4-plum: #1b1022;
        --g4-umber: #2e1d14;
        --g4-silver: #f5f3f8;
        --g4-lavender-silver: #d4cedc;
        --g4-warm-gold: #e6c388;
        --g4-muted: rgba(245, 243, 248, 0.72);
        --g4-border: rgba(245, 243, 248, 0.12);
        --g4-top-grad: rgba(230, 195, 136, 0.38);
    }

    .sidebar-g4 {
        position: relative;
        width: 256px;
        min-height: 100vh;
        background:
            radial-gradient(circle at 20% 12%, rgba(126, 63, 143, 0.25) 0%, transparent 50%),
            radial-gradient(circle at 80% 88%, rgba(212, 163, 95, 0.18) 0%, transparent 52%),
            linear-gradient(165deg, var(--g4-void) 0%, var(--g4-plum) 55%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        border-right: 1px solid var(--g4-border);
        box-shadow: 12px 0 36px rgba(0, 0, 0, 0.65);
    }

    .sidebar-g4-brand-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.44);
        color: var(--g4-warm-gold);
        box-shadow: inset 0 1px 1px rgba(245, 243, 248, 0.2);
    }

    .sidebar-g4-title {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 0.4px;
    }

    .sidebar-g4-role {
        background: rgba(230, 195, 136, 0.12);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 999px;
        padding: 2px 8px;
        font-size: 0.66rem;
        font-weight: 600;
        display: inline-block;
        margin-top: 3px;
    }

    .sidebar-g4-section {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: rgba(212, 206, 220, 0.45);
        padding: 10px 12px 4px;
        font-weight: 600;
    }

    .sidebar-g4 .sidebar-link {
        color: var(--g4-lavender-silver);
        border-radius: 12px !important;
        border: 1px solid transparent;
        font-size: 0.88rem;
        transition: all 0.2s ease;
    }

    .sidebar-g4 .sidebar-link i {
        width: 18px;
        text-align: center;
        color: var(--g4-warm-gold);
        opacity: 0.85;
        transition: all 0.2s ease;
    }

    .sidebar-g4 .sidebar-link:hover {
        color: var(--g4-silver);
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.1) 100%);
        border-color: rgba(230, 195, 136, 0.24);
        transform: translateX(2px);
    }

    .sidebar-g4 .sidebar-link.active {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 52%, var(--g4-warm-gold) 100%) !important;
        color: #140f17 !important;
        font-weight: 700;
        border-color: rgba(255, 255, 255, 0.85);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.85);
    }

    .sidebar-g4 .sidebar-link.active i {
        color: #140f17;
        opacity: 1;
    }

    .btn-logout-g4 {
        background: rgba(255, 255, 255, 0.03);
        color: var(--g4-lavender-silver);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-logout-g4:hover {
        background: linear-gradient(90deg, rgba(159, 18, 57, 0.35) 0%, rgba(230, 195, 136, 0.15) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }
</style>

<aside class="sidebar-g4 d-flex flex-column flex-shrink-0">
    <div class="p-4 border-bottom border-white border-opacity-10">
        <div class="d-flex align-items-center gap-3">
            <div class="sidebar-g4-brand-icon d-flex align-items-center justify-content-center flex-shrink-0">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div>
                <div class="fw-bold lh-1 sidebar-g4-title">LAPOR KASUS</div>
                <span class="sidebar-g4-role text-uppercase"><?= htmlspecialchars($role) ?></span>
            </div>
        </div>
    </div>

    <div class="p-3 flex-grow-1 overflow-auto">
        <div class="sidebar-g4-section">Menu Utama</div>
        <div class="nav flex-column gap-1">
            <a href="index.php?page=dashboard" class="nav-link sidebar-link px-3 py-2 <?= $isDashboard ? 'active' : '' ?>">
                <i class="fas fa-chart-pie me-2"></i>Dashboard
            </a>

            <?php if ($role === 'siswa'): ?>
                <div class="sidebar-g4-section mt-2">Layanan Siswa</div>
                <a href="index.php?page=laporan&action=create" class="nav-link sidebar-link px-3 py-2 <?= $isCreateLaporan ? 'active' : '' ?>">
                    <i class="fas fa-edit me-2"></i>Buat Laporan Baru
                </a>
                <a href="index.php?page=laporan" class="nav-link sidebar-link px-3 py-2 <?= $isRiwayatLaporan ? 'active' : '' ?>">
                    <i class="fas fa-folder-open me-2"></i>Riwayat Laporan Saya
                </a>
            <?php else: ?>
                <div class="sidebar-g4-section mt-2">Pengelolaan Kasus</div>
                <a href="index.php?page=laporan" class="nav-link sidebar-link px-3 py-2 <?= in_array($currentPage, ['laporan', 'lapor', 'riwayat'], true) ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-list me-2"></i>Data Laporan Kasus
                </a>
                <a href="index.php?page=siswa" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'siswa' ? 'active' : '' ?>">
                    <i class="fas fa-user-graduate me-2"></i>Data Siswa
                </a>
                <a href="index.php?page=guru" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'guru' ? 'active' : '' ?>">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Data Guru
                </a>
                <a href="index.php?page=kategori" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'kategori' ? 'active' : '' ?>">
                    <i class="fas fa-tags me-2"></i>Kategori Kasus
                </a>
                <a href="index.php?page=jeniskasus" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'jeniskasus' ? 'active' : '' ?>">
                    <i class="fas fa-gavel me-2"></i>Jenis Kasus
                </a>
                <a href="index.php?page=tindakan" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'tindakan' ? 'active' : '' ?>">
                    <i class="fas fa-hands-helping me-2"></i>Tindakan
                </a>
                <a href="index.php?page=rekap" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'rekap' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt me-2"></i>Rekap Laporan
                </a>

                <?php if ($role === 'admin'): ?>
                    <div class="sidebar-g4-section mt-2">Administrasi</div>
                    <a href="index.php?page=gurubk" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'gurubk' ? 'active' : '' ?>">
                        <i class="fas fa-user-tie me-2"></i>Guru BK
                    </a>
                    <a href="index.php?page=user" class="nav-link sidebar-link px-3 py-2 <?= $currentPage === 'user' ? 'active' : '' ?>">
                        <i class="fas fa-users-cog me-2"></i>Manajemen User
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="p-3 border-top border-white border-opacity-10">
        <a href="index.php?page=logout" class="btn btn-logout-g4 btn-sm w-100 py-2">
            <i class="fas fa-sign-out-alt me-1"></i>Keluar
        </a>
    </div>
</aside>