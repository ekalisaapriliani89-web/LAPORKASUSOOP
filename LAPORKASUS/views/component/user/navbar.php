<?php require __DIR__ . '/../header.php'; ?>

<?php
$namaPengguna = (string)($_SESSION['nama'] ?? 'Pengguna');
$rolePengguna = strtolower((string)($_SESSION['role'] ?? 'siswa'));
$inisialNama  = strtoupper(mb_substr($namaPengguna, 0, 1, 'UTF-8') ?: 'U');
$flashSuccess = $_SESSION['success'] ?? null;
$flashError   = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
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

    .shell-g4-body {
        background:
            radial-gradient(circle at 82% 14%, rgba(126, 63, 143, 0.18) 0%, transparent 45%),
            radial-gradient(circle at 20% 88%, rgba(212, 163, 95, 0.14) 0%, transparent 48%),
            linear-gradient(145deg, #0b0810 0%, #150d1b 55%, #1c120e 100%);
        color: var(--g4-silver);
    }

    .topbar-g4 {
        background: linear-gradient(90deg, rgba(10, 7, 13, 0.92) 0%, rgba(27, 16, 34, 0.9) 55%, rgba(46, 29, 20, 0.92) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-bottom: 1px solid var(--g4-border);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
        z-index: 10;
    }

    .topbar-g4-title {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 55%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-sidebar-toggle-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.28);
        border-radius: 10px;
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-sidebar-toggle-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
    }

    .topbar-g4-clock {
        background: rgba(10, 7, 13, 0.55);
        border: 1px solid rgba(230, 195, 136, 0.2);
        color: var(--g4-lavender-silver);
        border-radius: 999px;
        padding: 4px 11px;
        font-size: 0.74rem;
    }

    .topbar-g4-role-badge {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.35);
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .topbar-g4-avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.45);
        color: var(--g4-warm-gold);
        box-shadow: inset 0 1px 1px rgba(245, 243, 248, 0.22);
    }

    .alert-g4-success {
        background: rgba(16, 185, 129, 0.16);
        color: #d1fae5;
        border: 1px solid rgba(110, 231, 183, 0.36);
        backdrop-filter: blur(12px);
    }

    .alert-g4-error {
        background: rgba(159, 18, 57, 0.26);
        color: #ffe4e6;
        border: 1px solid rgba(251, 113, 133, 0.42);
        backdrop-filter: blur(12px);
    }

    /* Mendukung toggle sidebar baik di mobile maupun desktop */
    body.sidebar-collapsed aside.sidebar-g4 {
        margin-left: -256px;
        transition: margin-left 0.24s ease;
    }

    aside.sidebar-g4 {
        transition: margin-left 0.24s ease;
    }

    @media (max-width: 767.98px) {
        aside.sidebar-g4 {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            margin-left: -256px;
        }
        body.sidebar-mobile-open aside.sidebar-g4 {
            margin-left: 0;
        }
    }
</style>

<div class="d-flex min-vh-100" id="appShellG4">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="flex-grow-1 d-flex flex-column min-vh-100 shell-g4-body">
        <nav class="navbar topbar-g4 px-4 py-3">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn-sidebar-toggle-g4" id="btnToggleSidebarG4" title="Buka / Sembunyikan Menu" aria-label="Toggle Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="fw-bold fs-5 mb-0 topbar-g4-title">
                    <?= htmlspecialchars($title ?? 'Dashboard Utama') ?>
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="topbar-g4-clock d-none d-md-inline-flex align-items-center gap-1.5" id="topbarLiveClock">
                    <i class="far fa-clock" style="color: var(--g4-warm-gold);"></i>
                    <span><?= date('H:i') ?> WIB</span>
                </span>

                <div class="text-end">
                    <div class="fw-semibold small" style="color: var(--g4-silver);">
                        <?= htmlspecialchars($namaPengguna) ?>
                    </div>
                    <span class="badge rounded-pill topbar-g4-role-badge text-uppercase px-2.5 py-1">
                        <?= htmlspecialchars($rolePengguna) ?>
                    </span>
                </div>

                <div class="topbar-g4-avatar d-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                    <?= htmlspecialchars($inisialNama) ?>
                </div>
            </div>
        </nav>

        <main class="p-4 flex-grow-1">
            <?php if (!empty($flashSuccess)): ?>
                <div class="alert alert-g4-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars((string)$flashSuccess) ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($flashError)): ?>
                <div class="alert alert-g4-error alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars((string)$flashError) ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('btnToggleSidebarG4');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth < 768) {
                document.body.classList.toggle('sidebar-mobile-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        });
    }

    const clockEl = document.querySelector('#topbarLiveClock span');
    if (clockEl) {
        function refreshClock() {
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            clockEl.textContent = `${hh}:${mm}`;
        }
        refreshClock();
        setInterval(refreshClock, 15000);
    }
});
</script>