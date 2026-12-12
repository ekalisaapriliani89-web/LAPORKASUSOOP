<?php require __DIR__ . '/../header.php'; ?>

<?php
$errorMsg   = $_SESSION['error'] ?? null;
$successMsg = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);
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

    .login-g4-wrapper {
        position: relative;
        min-height: 100vh;
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.24) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        overflow: hidden;
    }

    .login-g4-grid {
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

    .login-g4-card {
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

    .login-g4-badge {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        font-size: 0.72rem;
        font-weight: 600;
    }

    .login-g4-avatar {
        width: 62px;
        height: 62px;
        border-radius: 20px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.45);
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.5), inset 0 1px 2px rgba(245, 243, 248, 0.24);
        color: var(--g4-warm-gold);
    }

    .text-login-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .login-g4-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .login-g4-icon {
        position: absolute;
        left: 15px;
        color: var(--g4-warm-gold);
        font-size: 0.9rem;
        pointer-events: none;
        z-index: 3;
    }

    .login-g4-input {
        background: rgba(10, 7, 13, 0.62) !important;
        border: 1px solid rgba(230, 195, 136, 0.24) !important;
        color: var(--g4-silver) !important;
        border-radius: 14px !important;
        padding: 12px 46px 12px 42px !important;
        font-size: 0.95rem;
        transition: all 0.22s ease;
    }

    .login-g4-input::placeholder {
        color: rgba(212, 206, 220, 0.42);
    }

    .login-g4-input:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.2rem rgba(230, 195, 136, 0.16) !important;
        background: rgba(14, 9, 19, 0.82) !important;
    }

    .btn-toggle-pass {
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

    .btn-toggle-pass:hover {
        color: var(--g4-warm-gold);
        background: rgba(255, 255, 255, 0.05);
    }

    .btn-login-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 14px;
        font-weight: 700;
        letter-spacing: 0.2px;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.48), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.24s ease;
    }

    .btn-login-g4:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px rgba(230, 195, 136, 0.28);
    }

    .login-g4-helper {
        background: rgba(10, 7, 13, 0.52);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 15px;
        padding: 11px 14px;
        font-size: 0.76rem;
        color: var(--g4-muted);
    }

    .link-g4-gold {
        color: var(--g4-warm-gold);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .link-g4-gold:hover {
        color: var(--g4-silver);
        text-decoration: underline;
    }

    .alert-g4-error {
        background: rgba(159, 18, 57, 0.24);
        border: 1px solid rgba(251, 113, 133, 0.45);
        color: #ffe4e6;
        border-radius: 13px;
    }

    .alert-g4-success {
        background: rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(110, 231, 183, 0.38);
        color: #d1fae5;
        border-radius: 13px;
    }
</style>

<div class="login-g4-wrapper min-vh-100 d-flex align-items-center justify-content-center p-3 py-5">
    <div class="login-g4-grid"></div>

    <div class="login-g4-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center login-g4-badge px-3 py-1 rounded-pill mb-3">
                <i class="fas fa-shield-halved me-1.5"></i>
                <span>Akses Siswa Terverifikasi</span>
            </div>

            <div class="login-g4-avatar d-inline-flex align-items-center justify-content-center mb-3 mx-auto">
                <i class="fas fa-user-graduate fa-lg"></i>
            </div>

            <h4 class="fw-bold mb-1" style="color: var(--g4-silver);">
                Portal Login <span class="text-login-g4">Siswa</span>
            </h4>
            <p class="small mb-0" style="color: var(--g4-muted);">
                Masuk menggunakan Nomor Induk Siswa (NIS) untuk melapor &amp; memantau kasus
            </p>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-g4-error small py-2.5 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-circle-exclamation flex-shrink-0"></i>
                <div><?= htmlspecialchars((string)$errorMsg) ?></div>
            </div>
        <?php endif; ?>

        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-g4-success small py-2.5 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-circle-check flex-shrink-0"></i>
                <div><?= htmlspecialchars((string)$successMsg) ?></div>
            </div>
        <?php endif; ?>

        <form action="index.php?page=loginsiswa&action=proses" method="POST" id="formLoginSiswa" novalidate>
            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                    <label for="inputNis" class="form-label fw-semibold small mb-0" style="color: var(--g4-lavender-silver);">
                        Nomor Induk Siswa (NIS)
                    </label>
                    <button type="button" id="btnSampleNis" class="btn btn-link p-0 small link-g4-gold" style="font-size: 0.74rem;">
                        <i class="fas fa-wand-magic-sparkles me-1"></i>Contoh: 2026001
                    </button>
                </div>

                <div class="login-g4-input-wrap">
                    <i class="fas fa-id-card login-g4-icon"></i>
                    <input
                        type="text"
                        id="inputNis"
                        name="nis"
                        class="form-control login-g4-input"
                        placeholder="Masukkan NIS (contoh: 2026001)"
                        inputmode="numeric"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                    <label for="inputPassword" class="form-label fw-semibold small mb-0" style="color: var(--g4-lavender-silver);">
                        Password
                    </label>
                    <span id="capsLockHint" class="d-none" style="font-size: 0.72rem; color: var(--g4-warm-gold);">
                        <i class="fas fa-arrow-up-from-bracket me-1"></i>Caps Lock Aktif
                    </span>
                </div>

                <div class="login-g4-input-wrap">
                    <i class="fas fa-lock login-g4-icon"></i>
                    <input
                        type="password"
                        id="inputPassword"
                        name="password"
                        class="form-control login-g4-input"
                        placeholder="Masukkan password akun"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="btn-toggle-pass" id="btnTogglePass" aria-label="Tampilkan atau sembunyikan password" title="Lihat / Sembunyikan Password">
                        <i class="fas fa-eye" id="iconTogglePass"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4 small">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="rememberNis" checked style="background-color: rgba(255,255,255,0.08); border-color: rgba(230,195,136,0.45);">
                    <label class="form-check-label" for="rememberNis" style="color: var(--g4-muted); font-size: 0.8rem; cursor: pointer;">
                        Ingat NIS di perangkat ini
                    </label>
                </div>
                <span style="color: var(--g4-warm-gold); font-size: 0.76rem;">
                    <i class="fas fa-lock me-1"></i>Rahasia
                </span>
            </div>

            <button type="submit" id="btnSubmitLogin" class="btn btn-login-g4 w-100 py-2.5 mb-3 d-flex align-items-center justify-content-center gap-2">
                <span id="loginBtnText">Masuk ke Dashboard</span>
                <i class="fas fa-arrow-right" id="loginBtnIcon"></i>
            </button>
        </form>

        <div class="login-g4-helper mb-4 d-flex align-items-start gap-2.5">
            <i class="fas fa-circle-info mt-0.5 flex-shrink-0" style="color: var(--g4-warm-gold);"></i>
            <div style="line-height: 1.45;">
                Setelah masuk, kamu bisa mengirim laporan kasus, melampirkan bukti, dan memantau status penanganan dari Guru BK.
            </div>
        </div>

        <div class="text-center small" style="color: var(--g4-muted);">
            Belum punya akun siswa?
            <a href="index.php?page=registersiswa" class="link-g4-gold ms-1">Daftar Siswa</a>
            <br>
            <a href="index.php?page=home" class="d-inline-flex align-items-center gap-1 mt-2.5 text-decoration-none" style="color: var(--g4-lavender-silver); font-size: 0.82rem;">
                <i class="fas fa-arrow-left" style="font-size: 0.72rem;"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formLoginSiswa');
    const nisInput = document.getElementById('inputNis');
    const passInput = document.getElementById('inputPassword');
    const rememberCheckbox = document.getElementById('rememberNis');
    const btnSampleNis = document.getElementById('btnSampleNis');
    const btnTogglePass = document.getElementById('btnTogglePass');
    const iconTogglePass = document.getElementById('iconTogglePass');
    const capsLockHint = document.getElementById('capsLockHint');
    const btnSubmit = document.getElementById('btnSubmitLogin');
    const loginBtnText = document.getElementById('loginBtnText');
    const loginBtnIcon = document.getElementById('loginBtnIcon');

    const storageNisKey = 'laporKasusSavedNis_v1';

    try {
        const savedNis = localStorage.getItem(storageNisKey);
        if (savedNis && nisInput && !nisInput.value) {
            nisInput.value = savedNis;
        }
    } catch (e) {}

    if (btnSampleNis && nisInput) {
        btnSampleNis.addEventListener('click', function () {
            nisInput.value = '2026001';
            nisInput.focus();
        });
    }

    if (btnTogglePass && passInput && iconTogglePass) {
        btnTogglePass.addEventListener('click', function () {
            const isHidden = passInput.getAttribute('type') === 'password';
            passInput.setAttribute('type', isHidden ? 'text' : 'password');
            iconTogglePass.classList.toggle('fa-eye', !isHidden);
            iconTogglePass.classList.toggle('fa-eye-slash', isHidden);
        });
    }

    function updateCapsLock(e) {
        if (!capsLockHint || typeof e.getModifierState !== 'function') return;
        capsLockHint.classList.toggle('d-none', !e.getModifierState('CapsLock'));
    }

    if (passInput) {
        passInput.addEventListener('keydown', updateCapsLock);
        passInput.addEventListener('keyup', updateCapsLock);
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            const nisVal = (nisInput?.value || '').trim();
            const passVal = passInput?.value || '';

            if (!nisVal || !passVal) {
                e.preventDefault();
                if (!nisVal && nisInput) {
                    nisInput.focus();
                } else if (passInput) {
                    passInput.focus();
                }
                return;
            }

            try {
                if (rememberCheckbox && rememberCheckbox.checked) {
                    localStorage.setItem(storageNisKey, nisVal);
                } else {
                    localStorage.removeItem(storageNisKey);
                }
            } catch (err) {}

            if (btnSubmit) {
                btnSubmit.disabled = true;
            }
            if (loginBtnText) {
                loginBtnText.textContent = 'Memverifikasi Akun...';
            }
            if (loginBtnIcon) {
                loginBtnIcon.className = 'fas fa-spinner fa-spin';
            }
        });
    }
});
</script>

<?php require __DIR__ . '/../footerjs.php'; ?>