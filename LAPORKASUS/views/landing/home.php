<?php require __DIR__ . '/../component/landing/navbar.php'; ?>

<style>
    :root {
        --g4-void: #070609;
        --g4-plum: #1b1022;
        --g4-umber: #2e1d14;
        --g4-silver: #f5f3f8;
        --g4-lavender-silver: #d4cedc;
        --g4-warm-gold: #e6c388;
        --g4-soft-bronze: #c79a6b;
        --g4-muted: rgba(245, 243, 248, 0.72);
        --g4-border: rgba(245, 243, 248, 0.12);
        --g4-top-grad: rgba(230, 195, 136, 0.38);
    }

    body.splash-locked {
        overflow: hidden;
    }

    /* =========================================
       PEMBUKA APLIKASI (GRADASI NOIR-PLUM-GOLD)
       ========================================= */
    #appOpeningGate {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background:
            radial-gradient(circle at 22% 20%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 80% 78%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        opacity: 1;
        visibility: visible;
        transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                    visibility 0.6s;
    }

    #appOpeningGate.is-opened {
        opacity: 0;
        transform: scale(1.05);
        visibility: hidden;
        pointer-events: none;
    }

    .g4-opening-card {
        position: relative;
        max-width: 630px;
        width: 100%;
        padding: 40px 34px;
        border-radius: 26px;
        background: linear-gradient(140deg, rgba(255, 255, 255, 0.08) 0%, rgba(126, 63, 143, 0.05) 50%, rgba(230, 195, 136, 0.04) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 30px 70px rgba(0, 0, 0, 0.86),
            inset 0 1px 1px rgba(245, 243, 248, 0.15);
        text-align: center;
        color: var(--g4-silver);
        overflow: hidden;
    }

    .g4-logo-box {
        width: 78px;
        height: 78px;
        margin: 0 auto 18px;
        border-radius: 22px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.42);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.55), inset 0 1px 2px rgba(245, 243, 248, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.95rem;
        color: var(--g4-warm-gold);
    }

    .g4-mode-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        text-align: left;
    }

    @media (max-width: 575.98px) {
        .g4-mode-grid {
            grid-template-columns: 1fr;
        }
        .g4-opening-card {
            padding: 30px 22px;
        }
    }

    .g4-mode-btn {
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-radius: 15px;
        padding: 12px 14px;
        color: var(--g4-silver);
        transition: all 0.22s ease;
        cursor: pointer;
        width: 100%;
    }

    .g4-mode-btn:hover {
        background: rgba(255, 255, 255, 0.055);
        border-color: rgba(230, 195, 136, 0.36);
    }

    .g4-mode-btn.active {
        background: linear-gradient(135deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.38);
    }

    .g4-progress-track {
        width: 100%;
        height: 4px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
        margin-top: 8px;
    }

    .g4-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--g4-lavender-silver) 0%, var(--g4-warm-gold) 100%);
        transition: width 0.28s ease;
    }

    /* =========================================
       BERANDA UTAMA (GRADASI NOIR-PLUM-GOLD)
       ========================================= */
    .g4-hero-section {
        --mouse-x: 50%;
        --mouse-y: 35%;
        position: relative;
        min-height: calc(100vh - 76px);
        background:
            radial-gradient(600px circle at var(--mouse-x) var(--mouse-y), rgba(230, 195, 136, 0.12), transparent 62%),
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.2) 0%, transparent 50%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.16) 0%, transparent 52%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .g4-subtle-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(245, 243, 248, 0.022) 1px, transparent 1px),
            linear-gradient(90deg, rgba(245, 243, 248, 0.022) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(ellipse at center, black 38%, transparent 84%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 38%, transparent 84%);
        pointer-events: none;
    }

    .text-g4-gradient {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 42%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .g4-pill {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        backdrop-filter: blur(10px);
        font-weight: 500;
    }

    .btn-g4-grad {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.85);
        font-weight: 700;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.85);
        transition: all 0.24s ease;
    }

    .btn-g4-grad:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(230, 195, 136, 0.26);
    }

    .btn-g4-ghost {
        background: rgba(255, 255, 255, 0.03);
        color: var(--g4-silver) !important;
        border: 1px solid rgba(245, 243, 248, 0.22);
        font-weight: 600;
        transition: all 0.24s ease;
    }

    .btn-g4-ghost:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.2) 0%, rgba(230, 195, 136, 0.12) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold) !important;
        transform: translateY(-2px);
    }

    .g4-chip {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: var(--g4-lavender-silver);
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.79rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .g4-chip:hover,
    .g4-chip.active {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.16) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .g4-preview-card {
        background: linear-gradient(120deg, rgba(12, 9, 16, 0.72) 0%, rgba(24, 15, 12, 0.72) 100%);
        border: 1px solid rgba(230, 195, 136, 0.22);
        border-radius: 16px;
        padding: 14px 18px;
        font-size: 0.85rem;
    }

    .g4-glass-panel {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 24px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow: 0 26px 60px rgba(0, 0, 0, 0.82), inset 0 1px 1px rgba(245, 243, 248, 0.15);
    }

    .g4-step-item {
        padding: 12px 14px;
        border-radius: 15px;
        background: rgba(10, 7, 13, 0.56);
        border: 1px solid rgba(255, 255, 255, 0.075);
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .g4-step-item:hover {
        border-color: rgba(230, 195, 136, 0.35);
        transform: translateX(3px);
    }

    .g4-step-num {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 11px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.42);
        color: var(--g4-warm-gold);
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .g4-tracker-box {
        background: rgba(10, 7, 13, 0.64);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 17px;
        padding: 15px;
    }

    .g4-tracker-input {
        background: rgba(255, 255, 255, 0.04) !important;
        border: 1px solid rgba(230, 195, 136, 0.28) !important;
        color: var(--g4-warm-gold) !important;
        border-radius: 11px !important;
        font-size: 0.85rem;
    }

    .g4-tracker-input:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .btn-g4-reopen {
        position: fixed;
        bottom: 18px;
        right: 18px;
        z-index: 50;
        background: linear-gradient(120deg, #170e1d 0%, #1d130e 100%);
        color: var(--g4-warm-gold);
        border: 1px solid rgba(230, 195, 136, 0.36);
        backdrop-filter: blur(10px);
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 0.78rem;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.55);
        transition: all 0.2s ease;
    }

    .btn-g4-reopen:hover {
        border-color: var(--g4-silver);
        color: var(--g4-silver);
        transform: translateY(-2px);
    }
</style>

<!-- Pembuka Aplikasi -->
<div id="appOpeningGate" role="dialog" aria-modal="true" aria-label="Pembuka Aplikasi Lapor Kasus BK">
    <div class="g4-opening-card">
        <div class="d-inline-flex align-items-center g4-pill px-3 py-1.5 rounded-pill mb-3 small">
            <i class="fas fa-shield-alt me-2"></i>
            <span>Pembukaan Aplikasi • Sistem Lapor Kasus BK</span>
        </div>

        <div class="g4-logo-box">
            <i class="fas fa-shield-heart"></i>
        </div>

        <h2 class="fw-bold mb-2" style="letter-spacing: -0.4px; color: var(--g4-silver);">
            LAPOR KASUS <span class="text-g4-gradient">BK</span>
        </h2>

        <p class="mb-4 mx-auto" style="color: var(--g4-muted); max-width: 470px; font-size: 0.92rem;">
            Selamat datang di layanan pelaporan dan pembinaan Bimbingan Konseling. Pilih mode awal lalu tekan <strong class="text-g4-gradient">Masuk ke Beranda</strong>.
        </p>

        <div class="g4-mode-grid mb-3" id="openingModeSelector">
            <button type="button" class="g4-mode-btn active" data-mode="anonim">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="fw-bold small" style="color: var(--g4-silver);">
                        <i class="fas fa-user-secret me-1" style="color: var(--g4-warm-gold);"></i> Mode Anonim
                    </span>
                    <span class="badge" style="background: rgba(230,195,136,0.14); color: var(--g4-warm-gold); font-size: 0.68rem;">Privasi Aman</span>
                </div>
                <div style="font-size: 0.76rem; color: var(--g4-muted);">
                    Laporkan kejadian tanpa menampilkan identitas pelapor sejak awal.
                </div>
            </button>

            <button type="button" class="g4-mode-btn" data-mode="nis">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="fw-bold small" style="color: var(--g4-silver);">
                        <i class="fas fa-id-card me-1" style="color: var(--g4-warm-gold);"></i> Akun Siswa (NIS)
                    </span>
                    <span class="badge" style="background: rgba(212,206,220,0.12); color: var(--g4-lavender-silver); font-size: 0.68rem;">Pantau Tiket</span>
                </div>
                <div style="font-size: 0.76rem; color: var(--g4-muted);">
                    Masuk dengan NIS untuk memantau riwayat dan status penanganan kasus.
                </div>
            </button>
        </div>

        <div class="mb-3">
            <div class="small" id="openingStatusText" style="color: var(--g4-warm-gold);">
                <i class="fas fa-lock me-1"></i> Mode Anonim siap • Tekan "Masuk ke Beranda"
            </div>
            <div class="g4-progress-track">
                <div class="g4-progress-fill" id="openingProgressBar"></div>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
            <button type="button" id="btnOpenHome" class="btn btn-g4-grad btn-lg rounded-pill px-5 py-3">
                <span>Masuk ke Beranda</span>
                <i class="fas fa-arrow-right ms-2"></i>
            </button>
            <a href="index.php?page=loginsiswa" class="btn btn-g4-ghost btn-lg rounded-pill px-4 py-3">
                <i class="fas fa-bullhorn me-2"></i> Buat Laporan
            </a>
        </div>

        <div class="mt-4 pt-3 border-top border-white border-opacity-10 d-flex flex-wrap justify-content-center gap-4 small" style="color: rgba(245,243,248,0.55);">
            <span><i class="fas fa-shield-alt me-1" style="color: var(--g4-warm-gold);"></i> Identitas Terlindungi</span>
            <span><i class="fas fa-user-check me-1" style="color: var(--g4-warm-gold);"></i> Verifikasi Guru BK</span>
            <span><i class="fas fa-check-double me-1" style="color: var(--g4-warm-gold);"></i> Alur Transparan</span>
        </div>
    </div>
</div>

<!-- Beranda Utama -->
<section class="g4-hero-section py-5" id="g4HeroSection">
    <div class="g4-subtle-grid"></div>

    <div class="container py-3 position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center g4-pill px-3 py-2 rounded-pill mb-3 small">
                    <i class="fas fa-lock me-2"></i>
                    <span id="activePrivacyBadge">Privasi &amp; Identitas Pelapor Terlindungi (Mode Anonim)</span>
                </div>

                <h1 class="display-4 fw-bold mb-3 lh-sm" style="letter-spacing: -0.5px; color: var(--g4-silver);">
                    Suarakan Kebenaran, Wujudkan <span class="text-g4-gradient">Sekolah Aman &amp; Nyaman.</span>
                </h1>

                <p class="lead mb-4" style="color: var(--g4-muted); font-weight: 400; max-width: 600px;">
                    Laporkan tindakan perundungan (<em>bullying</em>), pelanggaran tata tertib, atau kejadian darurat langsung kepada Guru Bimbingan Konseling secara cepat—tersedia opsi <strong class="text-g4-gradient">Anonim</strong>.
                </p>

                <div class="mb-4" style="max-width: 580px;">
                    <div class="small fw-semibold mb-2" style="color: var(--g4-lavender-silver);">
                        <i class="fas fa-sliders-h me-1" style="color: var(--g4-warm-gold);"></i> Pratinjau Kategori Cepat:
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-2" id="categoryChips">
                        <button type="button" class="g4-chip active" data-cat="bullying">
                            <i class="fas fa-user-shield me-1"></i> Perundungan (Bullying)
                        </button>
                        <button type="button" class="g4-chip" data-cat="tatib">
                            <i class="fas fa-clipboard-list me-1"></i> Pelanggaran Tata Tertib
                        </button>
                        <button type="button" class="g4-chip" data-cat="darurat">
                            <i class="fas fa-exclamation-triangle me-1"></i> Kejadian Darurat
                        </button>
                        <button type="button" class="g4-chip" data-cat="konseling">
                            <i class="fas fa-comments me-1"></i> Konseling Pribadi
                        </button>
                    </div>

                    <div class="g4-preview-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <strong class="d-block mb-0.5 text-g4-gradient" id="catTitle">Perundungan (Bullying)</strong>
                            <span style="color: var(--g4-muted);" id="catDesc">
                                Prioritas perlindungan korban &amp; pendampingan psikologis oleh Guru BK. Mode Anonim sangat disarankan.
                            </span>
                        </div>
                        <a href="index.php?page=loginsiswa" class="btn btn-sm btn-g4-grad rounded-pill px-3 flex-shrink-0">
                            Lapor
                        </a>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="index.php?page=loginsiswa" class="btn btn-g4-grad btn-lg rounded-pill px-4 py-3">
                        <i class="fas fa-bullhorn me-2"></i> Buat Laporan Sekarang
                    </a>
                    <a href="index.php?page=tatatertib" class="btn btn-g4-ghost btn-lg rounded-pill px-4 py-3">
                        <i class="fas fa-book-open me-2"></i> Lihat Poin Tata Tertib
                    </a>
                </div>

                <div class="row g-3 pt-3 border-top border-white border-opacity-10" style="max-width: 560px;">
                    <div class="col-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-user-secret fs-5" style="color: var(--g4-warm-gold);"></i>
                            <div>
                                <div class="fw-bold small" style="color: var(--g4-silver);">100% Rahasia</div>
                                <div style="font-size: 0.74rem; color: var(--g4-muted);">Opsi Tanpa Nama</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-bolt fs-5" style="color: var(--g4-warm-gold);"></i>
                            <div>
                                <div class="fw-bold small" style="color: var(--g4-silver);">Respon Cepat</div>
                                <div style="font-size: 0.74rem; color: var(--g4-muted);">Langsung ke Guru BK</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-balance-scale fs-5" style="color: var(--g4-warm-gold);"></i>
                            <div>
                                <div class="fw-bold small" style="color: var(--g4-silver);">Objektif</div>
                                <div style="font-size: 0.74rem; color: var(--g4-muted);">Berbasis Poin Resmi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="g4-glass-panel p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-white border-opacity-10">
                        <h5 class="fw-bold mb-0 d-flex align-items-center" style="color: var(--g4-silver);">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-2" style="width: 32px; height: 32px; background: rgba(230, 195, 136, 0.12); border: 1px solid rgba(230, 195, 136, 0.34);">
                                <i class="fas fa-route small" style="color: var(--g4-warm-gold);"></i>
                            </span>
                            Alur Penanganan Kasus
                        </h5>
                        <span class="badge rounded-pill" style="background: rgba(230, 195, 136, 0.14); color: var(--g4-warm-gold); border: 1px solid rgba(230, 195, 136, 0.3); font-size: 0.7rem;">
                            ● Sistem Aktif
                        </span>
                    </div>

                    <div class="d-flex flex-column gap-2.5 mb-3">
                        <div class="g4-step-item d-flex align-items-start gap-3">
                            <div class="g4-step-num">1</div>
                            <div>
                                <h6 class="fw-bold mb-0.5 small" style="color: var(--g4-silver);">Login / Lapor Anonim</h6>
                                <p class="mb-0" style="font-size: 0.78rem; color: var(--g4-muted); line-height: 1.4;">
                                    Masuk menggunakan NIS atau mode anonim, isi kronologi serta bukti foto.
                                </p>
                            </div>
                        </div>

                        <div class="g4-step-item d-flex align-items-start gap-3">
                            <div class="g4-step-num">2</div>
                            <div>
                                <h6 class="fw-bold mb-0.5 small" style="color: var(--g4-silver);">Verifikasi Guru BK</h6>
                                <p class="mb-0" style="font-size: 0.78rem; color: var(--g4-muted); line-height: 1.4;">
                                    Guru BK menelaah validitas laporan secara rahasia dan objektif.
                                </p>
                            </div>
                        </div>

                        <div class="g4-step-item d-flex align-items-start gap-3">
                            <div class="g4-step-num">3</div>
                            <div>
                                <h6 class="fw-bold mb-0.5 small" style="color: var(--g4-silver);">Pembinaan &amp; Sanksi</h6>
                                <p class="mb-0" style="font-size: 0.78rem; color: var(--g4-muted); line-height: 1.4;">
                                    Tindak lanjut konseling &amp; sanksi edukatif sesuai poin tata tertib.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="g4-tracker-box">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small fw-semibold" style="color: var(--g4-warm-gold);">
                                <i class="fas fa-search me-1"></i> Simulasi Cek Status Tiket
                            </span>
                            <span style="font-size: 0.7rem; color: var(--g4-muted);">
                                Coba: <code style="color: var(--g4-silver);">BK-2026-084</code>
                            </span>
                        </div>

                        <form id="ticketSimForm" class="d-flex gap-2">
                            <input type="text" id="ticketInput" class="form-control g4-tracker-input" placeholder="Masukkan kode tiket..." value="BK-2026-084">
                            <button type="submit" class="btn btn-sm btn-g4-grad px-3 rounded-3 flex-shrink-0">
                                Cek
                            </button>
                        </form>

                        <div id="ticketResult" class="mt-2.5 p-2.5 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.075); font-size: 0.78rem; color: var(--g4-silver);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Status: <strong style="color: var(--g4-warm-gold);">Sedang Diverifikasi Guru BK</strong></span>
                                <span class="badge" style="background: rgba(212, 206, 220, 0.14); color: var(--g4-lavender-silver);">Tahap 2/3</span>
                            </div>
                            <div class="mt-1" style="color: var(--g4-muted); font-size: 0.73rem;">
                                Laporan diterima &amp; dijadwalkan klarifikasi mediasi secara tertutup.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<button type="button" id="btnReopenGate" class="btn-g4-reopen" title="Buka kembali layar pembuka aplikasi">
    <i class="fas fa-door-open me-1"></i> Pembuka Aplikasi
</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const openingGate = document.getElementById('appOpeningGate');
    const btnOpenHome = document.getElementById('btnOpenHome');
    const btnReopenGate = document.getElementById('btnReopenGate');
    const openingStatusText = document.getElementById('openingStatusText');
    const openingProgressBar = document.getElementById('openingProgressBar');
    const activePrivacyBadge = document.getElementById('activePrivacyBadge');
    const modeButtons = document.querySelectorAll('.g4-mode-btn');

    let selectedMode = 'anonim';
    let isOpening = false;

    const modeLabels = {
        anonim: {
            opening: '<i class="fas fa-user-secret me-1"></i> Mode Anonim siap • Tekan "Masuk ke Beranda"',
            badge: 'Privasi & Identitas Pelapor Terlindungi (Mode Anonim)'
        },
        nis: {
            opening: '<i class="fas fa-id-card me-1"></i> Akun Siswa (NIS) siap • Tekan "Masuk ke Beranda"',
            badge: 'Privasi & Identitas Pelapor Terlindungi (Mode NIS)'
        }
    };

    document.body.classList.add('splash-locked');

    modeButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            modeButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedMode = this.getAttribute('data-mode');
            if (modeLabels[selectedMode]) {
                openingStatusText.innerHTML = modeLabels[selectedMode].opening;
                activePrivacyBadge.textContent = modeLabels[selectedMode].badge;
            }
        });
    });

    function openHomePage() {
        if (isOpening) return;
        isOpening = true;
        btnOpenHome.disabled = true;

        openingProgressBar.style.width = '40%';
        openingStatusText.innerHTML = '<i class="fas fa-shield-alt me-1"></i> Menyiapkan proteksi privasi...';

        setTimeout(() => {
            openingProgressBar.style.width = '82%';
            openingStatusText.innerHTML = '<i class="fas fa-sparkles me-1"></i> Membuka halaman Beranda...';
        }, 240);

        setTimeout(() => {
            openingProgressBar.style.width = '100%';
            openingGate.classList.add('is-opened');
            document.body.classList.remove('splash-locked');
            isOpening = false;
            btnOpenHome.disabled = false;
        }, 520);
    }

    if (btnOpenHome) {
        btnOpenHome.addEventListener('click', openHomePage);
    }

    if (btnReopenGate) {
        btnReopenGate.addEventListener('click', function () {
            if (openingProgressBar) openingProgressBar.style.width = '0%';
            if (openingStatusText && modeLabels[selectedMode]) {
                openingStatusText.innerHTML = modeLabels[selectedMode].opening;
            }
            if (openingGate) {
                openingGate.classList.remove('is-opened');
            }
            document.body.classList.add('splash-locked');
        });
    }

    const heroSection = document.getElementById('g4HeroSection');
    if (heroSection) {
        heroSection.addEventListener('mousemove', function (e) {
            const rect = heroSection.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            heroSection.style.setProperty('--mouse-x', x + '%');
            heroSection.style.setProperty('--mouse-y', y + '%');
        });
    }

    const categoryData = {
        bullying: {
            title: 'Perundungan (Bullying)',
            desc: 'Prioritas perlindungan korban & pendampingan psikologis oleh Guru BK. Mode Anonim sangat disarankan.'
        },
        tatib: {
            title: 'Pelanggaran Tata Tertib',
            desc: 'Pencatatan pelanggaran disiplin sekolah secara objektif sesuai pedoman poin tata tertib.'
        },
        darurat: {
            title: 'Kejadian Darurat',
            desc: 'Penanganan cepat untuk situasi mendesak atau ancaman keamanan di lingkungan sekolah.'
        },
        konseling: {
            title: 'Konseling Pribadi',
            desc: 'Ruang konsultasi tertutup bersama Guru BK untuk masalah belajar, emosi, atau pengembangan diri.'
        }
    };

    const chips = document.querySelectorAll('.g4-chip');
    const catTitle = document.getElementById('catTitle');
    const catDesc = document.getElementById('catDesc');

    chips.forEach(chip => {
        chip.addEventListener('click', function () {
            chips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const key = this.getAttribute('data-cat');
            if (categoryData[key]) {
                if (catTitle) catTitle.textContent = categoryData[key].title;
                if (catDesc) catDesc.textContent = categoryData[key].desc;
            }
        });
    });

    const ticketForm = document.getElementById('ticketSimForm');
    const ticketInput = document.getElementById('ticketInput');
    const ticketResult = document.getElementById('ticketResult');

    if (ticketForm && ticketInput && ticketResult) {
        ticketForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const raw = (ticketInput.value || '').trim();
            const code = raw ? raw.toUpperCase() : 'BK-2026-084';

            if (code === 'BK-2026-084') {
                ticketResult.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Status: <strong style="color: var(--g4-warm-gold);">Sedang Diverifikasi Guru BK</strong></span>
                        <span class="badge" style="background: rgba(212, 206, 220, 0.14); color: var(--g4-lavender-silver);">Tahap 2/3</span>
                    </div>
                    <div class="mt-1" style="color: var(--g4-muted); font-size: 0.73rem;">
                        Laporan diterima &amp; dijadwalkan klarifikasi mediasi secara tertutup.
                    </div>
                `;
            } else if (code.endsWith('01') || code.includes('SELESAI')) {
                ticketResult.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Status: <strong style="color: var(--g4-warm-gold);">Selesai &amp; Pembinaan Tercatat</strong></span>
                        <span class="badge" style="background: rgba(230, 195, 136, 0.2); color: var(--g4-warm-gold);">Tahap 3/3</span>
                    </div>
                    <div class="mt-1" style="color: var(--g4-muted); font-size: 0.73rem;">
                        Keputusan pembinaan telah ditetapkan dan didokumentasikan oleh Guru BK.
                    </div>
                `;
            } else {
                const safeCode = code.replace(/[&<>"']/g, m => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[m]));
                ticketResult.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Tiket <strong>${safeCode}</strong>: <strong style="color: var(--g4-warm-gold);">Laporan Diterima</strong></span>
                        <span class="badge" style="background: rgba(212, 206, 220, 0.14); color: var(--g4-lavender-silver);">Tahap 1/3</span>
                    </div>
                    <div class="mt-1" style="color: var(--g4-muted); font-size: 0.73rem;">
                        Menunggu telaah awal oleh tim Bimbingan Konseling sekolah.
                    </div>
                `;
            }
        });
    }
});
</script>

<?php require __DIR__ . '/../component/landing/footer.php'; ?>