<?php require __DIR__ . '/../component/landing/navbar.php'; ?>

<?php
$waNumberDisplay = '082379317557';
$waNumberDigits  = '6281265001122';
$waDefaultText   = rawurlencode('Halo Guru BK, saya ingin menyampaikan laporan darurat/mendesak di lingkungan sekolah.');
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

    .kontak-g4-page {
        position: relative;
        min-height: calc(100vh - 76px);
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, var(--g4-void) 0%, var(--g4-plum) 52%, var(--g4-umber) 100%);
        color: var(--g4-silver);
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .kontak-g4-grid {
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

    .badge-kontak-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        backdrop-filter: blur(10px);
        font-weight: 500;
    }

    .text-kontak-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .glass-emergency-g4 {
        position: relative;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(126, 63, 143, 0.04) 55%, rgba(230, 195, 136, 0.03) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        border-radius: 26px;
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 28px 65px rgba(0, 0, 0, 0.84),
            inset 0 1px 1px rgba(245, 243, 248, 0.15);
        overflow: hidden;
    }

    .emergency-icon-g4 {
        width: 72px;
        height: 72px;
        border-radius: 22px;
        background: linear-gradient(145deg, #2d1b36 0%, #261912 100%);
        border: 1px solid rgba(230, 195, 136, 0.44);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.5), inset 0 1px 2px rgba(245, 243, 248, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.65rem;
        color: var(--g4-warm-gold);
    }

    .contact-g4-box {
        height: 100%;
        padding: 20px;
        border-radius: 18px;
        background: rgba(10, 7, 13, 0.56);
        border: 1px solid rgba(255, 255, 255, 0.09);
        transition: border-color 0.25s ease, transform 0.25s ease;
    }

    .contact-g4-box:hover {
        border-color: rgba(230, 195, 136, 0.38);
        transform: translateY(-2px);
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
        color: var(--g4-lavender-silver) !important;
        border: 1px solid rgba(230, 195, 136, 0.28);
        font-weight: 600;
        backdrop-filter: blur(10px);
        transition: all 0.24s ease;
    }

    .btn-g4-outline:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold) !important;
    }
</style>

<div class="kontak-g4-page py-5">
    <div class="kontak-g4-grid"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="glass-emergency-g4 p-4 p-md-5 text-center">
                    <div class="d-inline-flex align-items-center badge-kontak-g4 px-3 py-1.5 rounded-pill mb-3 small">
                        <i class="fas fa-life-ring me-2"></i>
                        <span>Bantuan Cepat &amp; Jalur Prioritas</span>
                    </div>

                    <div class="mb-3">
                        <div class="emergency-icon-g4">
                            <i class="fas fa-phone-volume"></i>
                        </div>
                    </div>

                    <h3 class="display-6 fw-bold mb-2" style="color: var(--g4-silver);">
                        Kontak Darurat <span class="text-kontak-g4">Bimbingan Konseling</span>
                    </h3>

                    <p class="mx-auto mb-4" style="color: var(--g4-muted); max-width: 600px;">
                        Jika terjadi keadaan mendesak atau ancaman fisik di lingkungan sekolah, segera hubungi ruang BK atau kontak resmi berikut:
                    </p>

                    <div class="row g-3 text-start mb-4">
                        <div class="col-md-6">
                            <div class="contact-g4-box">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fas fa-building" style="color: var(--g4-warm-gold);"></i>
                                    <strong style="color: var(--g4-silver);">Ruang BK Utama</strong>
                                </div>
                                <div class="small" style="color: var(--g4-muted); line-height: 1.55;">
                                    Gedung Utama Lt. 1 (Senin - Sabtu, 07.30 - 15.00 WIB)
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="contact-g4-box d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fab fa-whatsapp" style="color: var(--g4-warm-gold);"></i>
                                        <strong style="color: var(--g4-silver);">Hotline WhatsApp BK</strong>
                                    </div>
                                    <div class="fw-bold mb-1" style="color: var(--g4-warm-gold);">
                                        <?= htmlspecialchars($waNumberDisplay) ?> (Dra. Siti Rahmah, M.Pd)
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <a href="https://wa.me/<?= $waNumberDigits ?>?text=<?= $waDefaultText ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-g4-primary rounded-pill px-3">
                                        <i class="fab fa-whatsapp me-1"></i> Chat WhatsApp
                                    </a>
                                    <button type="button" id="btnCopyWa" class="btn btn-sm btn-g4-outline rounded-pill px-3" data-number="<?= htmlspecialchars($waNumberDisplay) ?>">
                                        <i class="far fa-copy me-1"></i> <span id="copyWaLabel">Salin Nomor</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-3 pt-2">
                        <a href="index.php?page=loginsiswa" class="btn btn-g4-outline rounded-pill px-4 py-2 small">
                            <i class="fas fa-bullhorn me-1"></i> Buat Laporan Tertulis
                        </a>
                        <a href="index.php?page=home" class="btn btn-g4-outline rounded-pill px-4 py-2 small">
                            <i class="fas fa-home me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnCopyWa = document.getElementById('btnCopyWa');
    const copyWaLabel = document.getElementById('copyWaLabel');

    if (btnCopyWa && copyWaLabel) {
        btnCopyWa.addEventListener('click', function () {
            const number = this.getAttribute('data-number') || '';
            if (!number) return;

            navigator.clipboard?.writeText(number).then(() => {
                copyWaLabel.textContent = 'Tersalin!';
                setTimeout(() => {
                    copyWaLabel.textContent = 'Salin Nomor';
                }, 1800);
            }).catch(() => {
                copyWaLabel.textContent = number;
            });
        });
    }
});
</script>

<?php require __DIR__ . '/../component/landing/footer.php'; ?>