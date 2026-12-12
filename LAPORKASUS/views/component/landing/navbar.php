<?php require __DIR__ . '/../header.php'; ?>

<?php
$currentPage = (string)($_GET['page'] ?? 'home');
$isHome       = ($currentPage === '' || $currentPage === 'home');
$isTataTertib = ($currentPage === 'tatatertib');
$isTentang    = ($currentPage === 'tentang');
$isKontak     = ($currentPage === 'kontak');
?>

<style>
    .navbar-g4-grad {
        background:
            radial-gradient(circle at 18% 20%, rgba(126, 63, 143, 0.28) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(230, 195, 136, 0.16) 0%, transparent 50%),
            linear-gradient(135deg, #0b0910 0%, #1d1124 52%, #2c1c13 100%) !important;
        border-bottom: 1px solid rgba(230, 195, 136, 0.24);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    .navbar-g4-grad .brand-logo-g4 {
        width: 38px;
        height: 38px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.45);
        color: #e6c388;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
    }

    .navbar-g4-grad .brand-text-g4 {
        background: linear-gradient(90deg, #f5f3f8 0%, #d4cedc 48%, #e6c388 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .navbar-g4-grad .nav-link {
        color: rgba(245, 243, 248, 0.78) !important;
        font-weight: 500;
        font-size: 0.92rem;
        border-radius: 999px;
        padding: 6px 12px !important;
        transition: all 0.2s ease;
    }

    .navbar-g4-grad .nav-link:hover,
    .navbar-g4-grad .nav-link.active {
        color: #f5f3f8 !important;
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.14) 100%);
        box-shadow: inset 0 0 0 1px rgba(230, 195, 136, 0.32);
    }

    .nav-badge-g4 {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        margin-left: 5px;
        vertical-align: middle;
        letter-spacing: 0.2px;
    }

    .nav-badge-gold {
        background: rgba(230, 195, 136, 0.18);
        color: #f5dfb0;
        border: 1px solid rgba(230, 195, 136, 0.42);
    }

    .nav-badge-silver {
        background: rgba(212, 206, 220, 0.16);
        color: #f5f3f8;
        border: 1px solid rgba(245, 243, 248, 0.26);
    }

    .btn-nav-g4-primary {
        background: linear-gradient(95deg, #f5f3f8 0%, #efe3c8 50%, #e6c388 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.85);
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        transition: all 0.2s ease;
    }

    .btn-nav-g4-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(230, 195, 136, 0.28);
    }

    .btn-nav-g4-outline {
        background: rgba(255, 255, 255, 0.04);
        color: #f5f3f8 !important;
        border: 1px solid rgba(230, 195, 136, 0.36);
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-nav-g4-outline:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: #e6c388;
        color: #e6c388 !important;
    }

    .nav-click-badge {
        font-size: 0.65rem;
        padding: 2px 7px;
        border-radius: 999px;
        background: rgba(20, 15, 23, 0.85);
        color: #f5dfb0;
        border: 1px solid rgba(230, 195, 136, 0.45);
        margin-left: 6px;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-g4-grad sticky-top shadow-sm py-3" id="mainLandingNavbar">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php?page=home">
            <span class="rounded-circle brand-logo-g4 d-inline-flex align-items-center justify-content-center">
                <i class="fas fa-shield-halved"></i>
            </span>
            <span class="brand-text-g4">LAPOR KASUS <span class="fw-light opacity-75">BK</span></span>
            <span class="nav-badge-g4 nav-badge-gold d-none d-sm-inline-block">AKTIF</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navLanding" aria-controls="navLanding" aria-expanded="false" aria-label="Toggle navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navLanding">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $isHome ? 'active' : '' ?>" href="index.php?page=home">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isTataTertib ? 'active' : '' ?>" href="index.php?page=tatatertib">
                        Tata Tertib <span class="nav-badge-g4 nav-badge-silver">Poin</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isTentang ? 'active' : '' ?>" href="index.php?page=tentang">
                        Tentang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isKontak ? 'active' : '' ?>" href="index.php?page=kontak">
                        Kontak Darurat <span class="nav-badge-g4 nav-badge-gold">24/7</span>
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a href="index.php?page=loginsiswa" class="btn btn-nav-g4-primary rounded-pill px-4 py-2 d-inline-flex align-items-center" data-nav-track="Login Siswa">
                        <i class="fas fa-user-graduate me-1"></i>
                        <span>Login Siswa</span>
                        <span class="nav-click-badge" id="badgeClicksSiswa" title="Jumlah klik menuju halaman ini">0</span>
                    </a>
                </li>
                <li class="nav-item mt-2 mt-lg-0">
                    <a href="index.php?page=loginuser" class="btn btn-nav-g4-outline rounded-pill px-4 py-2 d-inline-flex align-items-center" data-nav-track="Guru BK / Admin">
                        <i class="fas fa-user-tie me-1"></i>
                        <span>Guru BK / Admin</span>
                        <span class="nav-click-badge" id="badgeClicksStaff" title="Jumlah klik menuju halaman ini">0</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'laporKasusNavClicks_v1';
    let counts = {};
    try {
        counts = JSON.parse(sessionStorage.getItem(storageKey) || '{}');
    } catch (e) {
        counts = {};
    }

    const siswaBadge = document.getElementById('badgeClicksSiswa');
    const staffBadge = document.getElementById('badgeClicksStaff');

    function syncBadges() {
        if (siswaBadge) siswaBadge.textContent = counts['Login Siswa'] || 0;
        if (staffBadge) staffBadge.textContent = counts['Guru BK / Admin'] || 0;
    }

    syncBadges();

    document.querySelectorAll('#mainLandingNavbar a[data-nav-track]').forEach(function (link) {
        link.addEventListener('click', function () {
            const label = this.getAttribute('data-nav-track');
            if (!label) return;
            counts[label] = (counts[label] || 0) + 1;
            try {
                sessionStorage.setItem(storageKey, JSON.stringify(counts));
            } catch (e) {}
            syncBadges();
        });
    });
});
</script>