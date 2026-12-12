<?php require __DIR__ . '/../header.php'; ?>

<?php
$errorMsg = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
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

    .staff-login-g4-wrapper {
        position: relative;
        min-height: 100vh;
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.24) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        overflow: hidden;
    }

    .staff-login-g4-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(245, 243, 248, 0.022) 1px, transparent 1px),
            linear-gradient(90deg, rgba(245, 243, 248, 0.022) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 86%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 86%);
        pointer-events: none;
    }

    .staff-login-g4-card {
        position: relative;
        z-index: 2;
        max-width: 455px;
        width: 100%;
        border-radius: 26px;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.08) 0%, rgba(126, 63, 143, 0.05) 52%, rgba(230, 195, 136, 0.04) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 30px 68px rgba(0, 0, 0, 0.85),
            inset 0 1px 1px rgba(245, 243, 248, 0.16);
    }

    .staff-login-g4-badge {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        font-size: 0.72rem;
        font-weight: 600;
    }

    .staff-login-g4-avatar {
        width: 62px;
        height: 62px;
        border-radius: 20px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.45);
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.5), inset 0 1px 2px rgba(245, 243, 248, 0.24);
        color: var(--g4-warm-gold);
    }

    .text-staff-login-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .staff-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .staff-input-icon {
        position: absolute;
        left: 15px;
        color: var(--g4-warm-gold);
        font-size: 0.9rem;
        pointer-events: none;
        z-index: 3;
    }

    .staff-input-g4 {
        background: rgba(10, 7, 13, 0.62) !important;
        border: 1px solid rgba(230, 195, 136, 0.24) !important;
        color: var(--g4-silver) !important;
        border-radius: 14px !important;
        padding: 12px 46px 12px 42px !important;
        font-size: 0.95rem;
        transition: all 0.22s ease;
    }

    .staff-input-g4::placeholder {
        color: rgba(212, 206, 220, 0.42);
    }

    .staff-input-g4:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.2rem rgba(230, 195, 136, 0.16) !important;
        background: rgba(14, 9, 19, 0.82) !important;
    }

    .btn-staff-toggle-pass {
        position: absolute;
        right: 10px;
        background: transparent;
        border: 0;
        color: var(--g4-lavender-silver);
        padding: 6px 8px;
        border-radius: 10px;
        cursor: pointer;
        transition: color 0.2s ease, background 0.2s ease;
        z-index: 3;
    }

    .btn-staff-toggle-pass:hover {
        color: var(--g4-warm-gold);
        background: rgba(255, 255, 255, 0.05);
    }

    .quick-user-chip {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(230, 195, 136, 0.25);
        color: var(--g4-lavender-silver);
        border-radius: 999px;
        padding: 2px 9px;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .quick-user-chip:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.15) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .btn-staff-login-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 14px;
        font-weight: 700;
        letter-spacing: 0.2px;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.48), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.24s ease;
    }

    .btn-staff-login-g4:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px rgba(230, 195, 136, 0.28);
    }

    .staff-login-helper {
        background: rgba(10, 7, 13, 0.52);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 15px;
        padding: 11px 14px;
        font-size: 0.76rem;
        color: var(--g4-muted);
    }

    .alert-staff-error {
        background: rgba(159, 18, 57, 0.24);
        border: 1px solid rgba(251, 113, 133, 0.45);
        color: #ffe4e6;
        border-radius: 13px;
    }
</style>

<div class="staff-login-g4-wrapper min-vh-100 d-flex align-items-center justify-content-center p-3 py-5">
    <div class="staff-login-g4-grid"></div>

    <div class="staff-login-g4-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center staff-login-g4-badge px-3 py-1 rounded-pill mb-3">
                <i class="fas fa-lock me-1.5"></i>
                <span>Portal Petugas &amp; Administrator</span>
            </div>

            <div class="staff-login-g4-avatar d-inline-flex align-items-center justify-content-center mb-3 mx-auto">
                <i class="fas fa-user-shield fa-lg"></i>
            </div>

            <h4 class="fw-bold mb-1" style="color: var(--g4-silver);">
                Login Guru BK &amp; <span class="text-staff-login-g4">Admin</span>
            </h4>
            <p class="small mb-0" style="color: var(--g4-muted);">
                Akses Manajemen Kasus, Pembinaan &amp; Konseling
            </p>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-staff-error small py-2.5 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-circle-exclamation flex-shrink-0"></i>
                <div><?= htmlspecialchars((string)$errorMsg) ?></div>
            </div>
        <?php endif; ?>

        <form action="index.php?page=loginuser&action=proses" method="POST" id="formLoginStaff" novalidate>
            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                    <label for="staffUsername" class="form-label fw-semibold small mb-0" style="color: var(--g4-lavender-silver);">
                        Username
                    </label>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="quick-user-chip" data-user="admin">admin</button>
                        <button type="button" class="quick-user-chip" data-user="gurubk1">gurubk1</button>
                    </div>
                </div>

                <div class="staff-input-wrap">
                    <i class="fas fa-user-tie staff-input-icon"></i>
                    <input
                        type="text"
                        id="staffUsername"
                        name="username"
                        class="form-control staff-input-g4"
                        placeholder="admin / gurubk1"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                    <label for="staffPassword" class="form-label fw-semibold small mb-0" style="color: var(--g4-lavender-silver);">
                        Password
                    </label>
                    <span id="staffCapsHint" class="d-none" style="font-size: 0.72rem; color: var(--g4-warm-gold);">
                        <i class="fas fa-arrow-up-from-bracket me-1"></i>Caps Lock Aktif
                    </span>
                </div>

                <div class="staff-input-wrap">
                    <i class="fas fa-key staff-input-icon"></i>
                    <input
                        type="password"
                        id="staffPassword"
                        name="password"
                        class="form-control staff-input-g4"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="btn-staff-toggle-pass" id="btnStaffTogglePass" aria-label="Tampilkan atau sembunyikan password" title="Lihat / Sembunyikan Password">
                        <i class="fas fa-eye" id="iconStaffTogglePass"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4 small">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="rememberStaffUser" checked style="background-color: rgba(255,255,255,0.08); border-color: rgba(230,195,136,0.45);">
                    <label class="form-check-label" for="rememberStaffUser" style="color: var(--g4-muted); font-size: 0.8rem; cursor: pointer;">
                        Ingat username
                    </label>
                </div>
                <span style="color: var(--g4-warm-gold); font-size: 0.76rem;">
                    <i class="fas fa-shield-halved me-1"></i>Role Terbatas
                </span>
            </div>

            <button type="submit" id="btnSubmitStaff" class="btn btn-staff-login-g4 w-100 py-2.5 mb-3 d-flex align-items-center justify-content-center gap-2">
                <span id="staffBtnText">Masuk Sistem</span>
                <i class="fas fa-arrow-right" id="staffBtnIcon"></i>
            </button>
        </form>

        <div class="staff-login-helper mb-4 d-flex align-items-start gap-2.5">
            <i class="fas fa-circle-info mt-0.5 flex-shrink-0" style="color: var(--g4-warm-gold);"></i>
            <div style="line-height: 1.45;">
                Gunakan akun Guru BK atau Admin untuk memverifikasi laporan, mencatat tindakan, dan mengelola rekap kasus.
            </div>
        </div>

        <div class="text-center small">
            <a href="index.php?page=home" class="d-inline-flex align-items-center gap-1 text-decoration-none" style="color: var(--g4-lavender-silver); font-size: 0.82rem;">
                <i class="fas fa-arrow-left" style="font-size: 0.72rem;"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formLoginStaff');
    const userInput = document.getElementById('staffUsername');
    const passInput = document.getElementById('staffPassword');
    const rememberBox = document.getElementById('rememberStaffUser');
    const toggleBtn = document.getElementById('btnStaffTogglePass');
    const toggleIcon = document.getElementById('iconStaffTogglePass');
    const capsHint = document.getElementById('staffCapsHint');
    const submitBtn = document.getElementById('btnSubmitStaff');
    const btnText = document.getElementById('staffBtnText');
    const btnIcon = document.getElementById('staffBtnIcon');

    const storageKey = 'laporKasusSavedStaffUser_v1';

    try {
        const savedUser = localStorage.getItem(storageKey);
        if (savedUser && userInput && !userInput.value) {
            userInput.value = savedUser;
        }
    } catch (e) {}

    document.querySelectorAll('.quick-user-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            const u = this.getAttribute('data-user') || '';
            if (userInput) {
                userInput.value = u;
                if (passInput) passInput.focus();
            }
        });
    });

    if (toggleBtn && passInput && toggleIcon) {
        toggleBtn.addEventListener('click', function () {
            const hidden = passInput.getAttribute('type') === 'password';
            passInput.setAttribute('type', hidden ? 'text' : 'password');
            toggleIcon.classList.toggle('fa-eye', !hidden);
            toggleIcon.classList.toggle('fa-eye-slash', hidden);
        });
    }

    function checkCaps(e) {
        if (!capsHint || typeof e.getModifierState !== 'function') return;
        capsHint.classList.toggle('d-none', !e.getModifierState('CapsLock'));
    }

    if (passInput) {
        passInput.addEventListener('keydown', checkCaps);
        passInput.addEventListener('keyup', checkCaps);
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            const uVal = (userInput?.value || '').trim();
            const pVal = passInput?.value || '';

            if (!uVal || !pVal) {
                e.preventDefault();
                if (!uVal && userInput) userInput.focus();
                else if (passInput) passInput.focus();
                return;
            }

            try {
                if (rememberBox && rememberBox.checked) {
                    localStorage.setItem(storageKey, uVal);
                } else {
                    localStorage.removeItem(storageKey);
                }
            } catch (err) {}

            if (submitBtn) submitBtn.disabled = true;
            if (btnText) btnText.textContent = 'Memeriksa Akses...';
            if (btnIcon) btnIcon.className = 'fas fa-spinner fa-spin';
        });
    }
});
</script>

<?php require __DIR__ . '/../footerjs.php'; ?>