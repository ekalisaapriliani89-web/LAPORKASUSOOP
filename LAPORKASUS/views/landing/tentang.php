<?php require __DIR__ . '/../component/landing/navbar.php'; ?>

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

    .tentang-g4-page {
        position: relative;
        min-height: calc(100vh - 76px);
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        overflow: hidden;
    }

    .tentang-g4-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(245, 243, 248, 0.022) 1px, transparent 1px),
            linear-gradient(90deg, rgba(245, 243, 248, 0.022) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 85%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 85%);
        pointer-events: none;
    }

    .badge-tentang-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        backdrop-filter: blur(10px);
        font-weight: 500;
    }

    .text-tentang-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .glass-about-g4 {
        position: relative;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        border-radius: 26px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 28px 65px rgba(0, 0, 0, 0.82),
            inset 0 1px 1px rgba(245, 243, 248, 0.15);
        overflow: hidden;
    }

    .glass-pillar-g4 {
        height: 100%;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.07) 0%, rgba(126, 63, 143, 0.035) 55%, rgba(230, 195, 136, 0.025) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-radius: 22px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid rgba(230, 195, 136, 0.28);
        padding: 24px;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-pillar-g4:hover {
        transform: translateY(-4px);
        border-color: var(--g4-warm-gold);
        box-shadow: 0 20px 42px rgba(0, 0, 0, 0.65);
    }

    .pillar-icon-g4 {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.42);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(245, 243, 248, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: var(--g4-warm-gold);
        margin-bottom: 16px;
    }

    .btn-g4-primary {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.85);
        font-weight: 700;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.85);
        transition: all 0.24s ease;
    }

    .btn-g4-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(230, 195, 136, 0.26);
    }

    .btn-g4-outline {
        background: rgba(255, 255, 255, 0.03);
        color: var(--g4-silver) !important;
        border: 1px solid rgba(245, 243, 248, 0.22);
        font-weight: 600;
        backdrop-filter: blur(10px);
        transition: all 0.24s ease;
    }

    .btn-g4-outline:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold) !important;
        transform: translateY(-2px);
    }

    .commitment-g4-item {
        padding: 12px 16px;
        border-radius: 14px;
        background: rgba(10, 7, 13, 0.56);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
</style>

<div class="tentang-g4-page py-5">
    <div class="tentang-g4-grid"></div>

    <div class="container position-relative" style="z-index: 2;">
        <!-- Kartu Utama Tentang -->
        <div class="glass-about-g4 p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center badge-tentang-g4 px-3 py-1.5 rounded-pill mb-3 small">
                        <i class="fas fa-info-circle me-2"></i>
                        <span>Profil Sistem &amp; Komitmen Layanan</span>
                    </div>

                    <h2 class="display-6 fw-bold mb-3" style="color: var(--g4-silver);">
                        Tentang Aplikasi <span class="text-tentang-g4">Lapor Kasus Sekolah</span>
                    </h2>

                    <p class="lead mb-4" style="color: var(--g4-muted); font-size: 1rem; line-height: 1.7;">
                        Aplikasi ini dirancang untuk menjembatani komunikasi yang aman antara siswa dan Guru Bimbingan Konseling (BK) dalam menangani pelanggaran tata tertib, perundungan, serta pembinaan karakter siswa secara terstruktur dan terdokumentasi.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="index.php?page=loginsiswa" class="btn btn-g4-primary rounded-pill px-4 py-2.5">
                            <i class="fas fa-bullhorn me-2"></i> Ajukan Laporan
                        </a>
                        <a href="index.php?page=tatatertib" class="btn btn-g4-outline rounded-pill px-4 py-2.5">
                            <i class="fas fa-gavel me-2"></i> Poin Tata Tertib
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-2.5">
                        <div class="commitment-g4-item">
                            <div class="small fw-bold" style="color: var(--g4-warm-gold);">
                                <i class="fas fa-user-secret me-2"></i>Kerahasiaan Terjaga
                            </div>
                            <div style="font-size: 0.78rem; color: var(--g4-muted);">
                                Mendukung pelaporan anonim untuk mengurangi rasa takut atau tertekan.
                            </div>
                        </div>
                        <div class="commitment-g4-item">
                            <div class="small fw-bold" style="color: var(--g4-silver);">
                                <i class="fas fa-clipboard-check me-2" style="color: var(--g4-warm-gold);"></i>Alur Terdokumentasi
                            </div>
                            <div style="font-size: 0.78rem; color: var(--g4-muted);">
                                Setiap laporan tercatat rapi dari verifikasi hingga pembinaan.
                            </div>
                        </div>
                        <div class="commitment-g4-item">
                            <div class="small fw-bold" style="color: var(--g4-silver);">
                                <i class="fas fa-seedling me-2" style="color: var(--g4-warm-gold);"></i>Fokus Pembinaan Karakter
                            </div>
                            <div style="font-size: 0.78rem; color: var(--g4-muted);">
                                Mengutamakan pendekatan edukatif dan pemulihan lingkungan belajar.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Pilar Utama -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-pillar-g4">
                    <div class="pillar-icon-g4">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--g4-silver);">Ruang Lapor Aman</h5>
                    <p class="mb-0 small" style="color: var(--g4-muted); line-height: 1.65;">
                        Memberikan jalur pelaporan yang mudah diakses siswa saat menghadapi perundungan, konflik, atau situasi darurat di lingkungan sekolah.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-pillar-g4">
                    <div class="pillar-icon-g4">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--g4-silver);">Penelaahan Objektif</h5>
                    <p class="mb-0 small" style="color: var(--g4-muted); line-height: 1.65;">
                        Membantu Guru BK meninjau kronologi, bukti, dan acuan poin tata tertib secara terukur, adil, serta profesional.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-pillar-g4">
                    <div class="pillar-icon-g4">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--g4-silver);">Pembinaan Berkelanjutan</h5>
                    <p class="mb-0 small" style="color: var(--g4-muted); line-height: 1.65;">
                        Mendukung tindak lanjut konseling dan pembinaan karakter sehingga penyelesaian kasus berorientasi pada perbaikan jangka panjang.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../component/landing/footer.php'; ?>