<?php require __DIR__ . '/../component/user/navbar.php'; ?>

<?php
$jenisList = is_array($jenisList ?? null) ? $jenisList : [];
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

    .form-g4-wrap {
        position: relative;
        max-width: 860px;
        margin: 16px auto;
        padding: 32px;
        border-radius: 26px;
        background:
            radial-gradient(circle at 18% 18%, rgba(126, 63, 143, 0.24) 0%, transparent 48%),
            radial-gradient(circle at 86% 80%, rgba(212, 163, 95, 0.18) 0%, transparent 50%),
            linear-gradient(135deg, rgba(7, 6, 9, 0.96) 0%, rgba(27, 16, 34, 0.95) 52%, rgba(46, 29, 20, 0.96) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        color: var(--g4-silver);
        border: 1px solid var(--g4-border);
        border-top: 1px solid var(--g4-top-grad);
        box-shadow:
            0 30px 68px rgba(0, 0, 0, 0.84),
            inset 0 1px 1px rgba(245, 243, 248, 0.16);
        overflow: hidden;
    }

    @media (max-width: 575.98px) {
        .form-g4-wrap {
            padding: 22px 18px;
            border-radius: 20px;
        }
    }

    .badge-form-g4 {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.24) 0%, rgba(230, 195, 136, 0.14) 100%);
        border: 1px solid rgba(230, 195, 136, 0.34);
        color: var(--g4-warm-gold);
        font-weight: 500;
    }

    .text-form-g4 {
        background: linear-gradient(90deg, var(--g4-silver) 0%, var(--g4-lavender-silver) 45%, var(--g4-warm-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .form-label-g4 {
        color: var(--g4-lavender-silver);
        font-weight: 600;
        font-size: 0.84rem;
        margin-bottom: 6px;
    }

    .input-g4,
    .select-g4,
    .textarea-g4 {
        background: rgba(10, 7, 13, 0.64) !important;
        border: 1px solid rgba(230, 195, 136, 0.24) !important;
        color: var(--g4-silver) !important;
        border-radius: 12px !important;
        padding: 10px 14px;
        font-size: 0.9rem;
        transition: border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .input-g4::placeholder,
    .textarea-g4::placeholder {
        color: rgba(212, 206, 220, 0.42);
    }

    .input-g4:focus,
    .select-g4:focus,
    .textarea-g4:focus {
        border-color: var(--g4-warm-gold) !important;
        box-shadow: 0 0 0 0.18rem rgba(230, 195, 136, 0.15) !important;
    }

    .select-g4 option {
        background-color: #160d1c;
        color: var(--g4-silver);
    }

    input[type="date"].input-g4::-webkit-calendar-picker-indicator {
        filter: invert(0.85) sepia(0.2);
        cursor: pointer;
    }

    .loc-chip-g4 {
        background: rgba(255, 255, 255, 0.035);
        border: 1px solid rgba(230, 195, 136, 0.24);
        color: var(--g4-lavender-silver);
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.72rem;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .loc-chip-g4:hover,
    .loc-chip-g4.active {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.32) 0%, rgba(230, 195, 136, 0.18) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold);
    }

    .info-g4-card {
        background: rgba(10, 7, 13, 0.56);
        border: 1px solid rgba(230, 195, 136, 0.24);
        border-radius: 14px;
        padding: 11px 14px;
        font-size: 0.82rem;
        color: var(--g4-muted);
    }

    .anonim-g4-box {
        background: rgba(10, 7, 13, 0.54);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 16px;
        padding: 14px 16px;
        transition: background 0.22s ease, border-color 0.22s ease;
    }

    .anonim-g4-box.is-active {
        background: linear-gradient(120deg, rgba(126, 63, 143, 0.28) 0%, rgba(230, 195, 136, 0.14) 100%);
        border-color: var(--g4-warm-gold);
    }

    .form-check-input:checked {
        background-color: #9f1239;
        border-color: var(--g4-warm-gold);
    }

    .progress-g4-track {
        height: 5px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
    }

    .progress-g4-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--g4-lavender-silver) 0%, var(--g4-warm-gold) 100%);
        transition: width 0.25s ease;
    }

    .preview-summary-g4 {
        background: rgba(8, 6, 12, 0.65);
        border: 1px solid rgba(230, 195, 136, 0.25);
        border-radius: 18px;
        padding: 16px 18px;
        font-size: 0.82rem;
    }

    .btn-submit-g4 {
        background: linear-gradient(95deg, var(--g4-silver) 0%, #efe3c8 48%, var(--g4-warm-gold) 100%);
        color: #140f17 !important;
        border: 1px solid rgba(255, 255, 255, 0.88);
        border-radius: 999px;
        padding: 10px 24px;
        font-weight: 700;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.48), inset 0 1px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.24s ease;
    }

    .btn-submit-g4:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(230, 195, 136, 0.28);
    }

    .btn-cancel-g4 {
        background: rgba(255, 255, 255, 0.04);
        color: var(--g4-lavender-silver) !important;
        border: 1px solid rgba(245, 243, 248, 0.2);
        border-radius: 999px;
        padding: 10px 20px;
        transition: all 0.22s ease;
    }

    .btn-cancel-g4:hover {
        background: linear-gradient(90deg, rgba(126, 63, 143, 0.22) 0%, rgba(230, 195, 136, 0.12) 100%);
        border-color: var(--g4-warm-gold);
        color: var(--g4-warm-gold) !important;
    }

    .foto-preview-img {
        max-height: 165px;
        border-radius: 12px;
        border: 1px solid rgba(230, 195, 136, 0.35);
        object-fit: cover;
    }
</style>

<div class="form-g4-wrap">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom border-white border-opacity-10">
        <div>
            <div class="d-inline-flex align-items-center badge-form-g4 px-3 py-1 rounded-pill mb-2 small">
                <i class="fas fa-shield-alt me-2"></i>
                <span>Pelaporan Terstruktur &amp; Rahasia</span>
            </div>
            <h4 class="fw-bold mb-0">
                Formulir Laporan <span class="text-form-g4">Kasus Siswa</span>
            </h4>
        </div>
        <div class="text-end" style="min-width: 170px;">
            <div class="d-flex justify-content-between small mb-1" style="font-size: 0.74rem; color: var(--g4-muted);">
                <span>Kelengkapan Form</span>
                <strong id="formProgressLabel" style="color: var(--g4-warm-gold);">20%</strong>
            </div>
            <div class="progress-g4-track">
                <div class="progress-g4-fill" id="formProgressBar" style="width: 20%;"></div>
            </div>
        </div>
    </div>

    <form action="index.php?page=laporan&action=store" method="POST" enctype="multipart/form-data" id="formLaporanKasus">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="fieldTerlapor" class="form-label form-label-g4">Nama Terlapor / Tersangka</label>
                <input type="text" id="fieldTerlapor" name="namaterlapor" class="form-control input-g4 req-field" placeholder="Nama siswa yang dilaporkan" required>
            </div>

            <div class="col-md-6">
                <label for="fieldKelas" class="form-label form-label-g4">Kelas Terlapor</label>
                <input type="text" id="fieldKelas" name="kelasterlapor" class="form-control input-g4 req-field" placeholder="Contoh: XI TKJ 1" required>
            </div>

            <div class="col-md-6">
                <label for="selectJenisKasus" class="form-label form-label-g4">Jenis Pelanggaran</label>
                <select name="idjeniskasus" id="selectJenisKasus" class="form-select select-g4 req-field" required>
                    <option value="">-- Pilih Pelanggaran --</option>
                    <?php foreach ($jenisList as $j): ?>
                        <?php
                            $idJenis   = htmlspecialchars((string)($j['idjeniskasus'] ?? ''));
                            $namaKasus = htmlspecialchars((string)($j['namakasus'] ?? ''));
                            $namaKat   = htmlspecialchars((string)($j['namakategori'] ?? ''));
                            $poinPel   = htmlspecialchars((string)($j['poinpelanggaran'] ?? '0'));
                        ?>
                        <option value="<?= $idJenis ?>"
                                data-nama="<?= $namaKasus ?>"
                                data-kategori="<?= $namaKat ?>"
                                data-poin="<?= $poinPel ?>">
                            <?= $namaKasus ?> (<?= $namaKat ?> - <?= $poinPel ?> Poin)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="info-g4-card mt-2 d-none" id="infoPelanggaranBox">
                    Kategori: <strong style="color: var(--g4-silver);" id="infoKatText">-</strong> •
                    Bobot: <strong style="color: var(--g4-warm-gold);" id="infoPoinText">0 Poin</strong>
                </div>
            </div>

            <div class="col-md-3">
                <label for="fieldTanggal" class="form-label form-label-g4">Tanggal Kejadian</label>
                <input type="date" id="fieldTanggal" name="tanggalkejadian" value="<?= date('Y-m-d') ?>" class="form-control input-g4 req-field" required>
            </div>

            <div class="col-md-3">
                <label for="fieldLokasi" class="form-label form-label-g4">Lokasi Kejadian</label>
                <input type="text" id="fieldLokasi" name="lokasikejadian" class="form-control input-g4 req-field" placeholder="Kantin / Kelas" required>
            </div>

            <div class="col-12">
                <div class="d-flex flex-wrap align-items-center gap-1.5">
                    <span style="font-size: 0.72rem; color: var(--g4-muted);">Lokasi cepat:</span>
                    <?php foreach (['Kelas', 'Kantin', 'Lorong', 'Lapangan', 'Gerbang', 'Kamar Mandi'] as $lok): ?>
                        <button type="button" class="loc-chip-g4" data-loc="<?= htmlspecialchars($lok) ?>"><?= htmlspecialchars($lok) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-1.5">
                    <label for="fieldKronologi" class="form-label form-label-g4 mb-0">Kronologi Lengkap</label>
                    <span id="kronologiCounter" style="font-size: 0.74rem; color: var(--g4-muted);">0 kata • 0 karakter</span>
                </div>
                <textarea id="fieldKronologi" name="kronologi" rows="4" class="form-control textarea-g4 req-field" placeholder="Ceritakan kejadian secara jelas, runtut, dan objektif (waktu, tempat, urutan kejadian)..." required></textarea>
            </div>

            <div class="col-md-6">
                <label for="inputBuktiFoto" class="form-label form-label-g4">Upload Bukti Foto (Opsional, Maks. 3 MB)</label>
                <input type="file" name="buktifoto" id="inputBuktiFoto" class="form-control input-g4" accept="image/jpeg,image/png,image/webp,image/*">
                <div id="fotoErrorMsg" class="small text-warning mt-1 d-none"></div>
                <div id="previewFotoWrap" class="mt-2 d-none">
                    <img id="previewFotoImg" src="" alt="Pratinjau Bukti Foto" class="foto-preview-img img-fluid d-block mb-2">
                    <button type="button" id="btnHapusFoto" class="btn-cancel-g4 py-1 px-3 small" style="font-size: 0.75rem;">
                        <i class="fas fa-trash-alt me-1"></i>Hapus Foto
                    </button>
                </div>
            </div>

            <div class="col-md-6 d-flex align-items-center">
                <div class="anonim-g4-box w-100 mt-md-3" id="anonimBox">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="isanonim" id="anonimSwitch" value="1">
                        <label class="form-check-label fw-semibold" for="anonimSwitch" style="color: var(--g4-warm-gold); cursor: pointer;">
                            <i class="fas fa-user-secret me-1"></i> Kirim Sebagai Anonim (Sembunyikan Identitas Saya)
                        </label>
                    </div>
                    <div class="mt-1.5 small" id="anonimStatusNote" style="color: var(--g4-muted); font-size: 0.76rem;">
                        Identitas pelapor akan tercatat sesuai akun login.
                    </div>
                </div>
            </div>

            <!-- Pratinjau Ringkasan Laporan -->
            <div class="col-12 mt-2">
                <div class="preview-summary-g4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold" style="color: var(--g4-warm-gold);">
                            <i class="fas fa-eye me-1"></i> Pratinjau Ringkasan Laporan
                        </span>
                        <span id="prevAnonimTag" class="badge rounded-pill" style="background: rgba(212,206,220,0.14); color: var(--g4-lavender-silver); font-size: 0.7rem;">
                            Identitas Terdaftar
                        </span>
                    </div>
                    <div class="row g-2" style="color: var(--g4-muted);">
                        <div class="col-sm-6">Terlapor: <strong style="color: var(--g4-silver);" id="prevTerlapor">-</strong> (<span id="prevKelas">-</span>)</div>
                        <div class="col-sm-6">Pelanggaran: <strong style="color: var(--g4-warm-gold);" id="prevKasus">-</strong></div>
                        <div class="col-sm-6">Tanggal: <strong style="color: var(--g4-silver);" id="prevTanggal">-</strong></div>
                        <div class="col-sm-6">Lokasi: <strong style="color: var(--g4-silver);" id="prevLokasi">-</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top border-white border-opacity-10 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-submit-g4" id="btnSubmitLaporan">
                <i class="fas fa-paper-plane me-2"></i> Kirim Laporan
            </button>
            <a href="index.php?page=laporan" class="btn btn-cancel-g4">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectJenis = document.getElementById('selectJenisKasus');
    const infoBox = document.getElementById('infoPelanggaranBox');
    const infoKatText = document.getElementById('infoKatText');
    const infoPoinText = document.getElementById('infoPoinText');

    const fieldTerlapor = document.getElementById('fieldTerlapor');
    const fieldKelas = document.getElementById('fieldKelas');
    const fieldTanggal = document.getElementById('fieldTanggal');
    const fieldLokasi = document.getElementById('fieldLokasi');
    const fieldKronologi = document.getElementById('fieldKronologi');
    const kronologiCounter = document.getElementById('kronologiCounter');

    const progressBar = document.getElementById('formProgressBar');
    const progressLabel = document.getElementById('formProgressLabel');

    const prevTerlapor = document.getElementById('prevTerlapor');
    const prevKelas = document.getElementById('prevKelas');
    const prevKasus = document.getElementById('prevKasus');
    const prevTanggal = document.getElementById('prevTanggal');
    const prevLokasi = document.getElementById('prevLokasi');
    const prevAnonimTag = document.getElementById('prevAnonimTag');

    function syncProgressAndPreview() {
        const reqInputs = document.querySelectorAll('#formLaporanKasus .req-field');
        let filled = 0;
        reqInputs.forEach(el => {
            if ((el.value || '').trim() !== '') filled++;
        });
        const pct = reqInputs.length ? Math.round((filled / reqInputs.length) * 100) : 0;
        if (progressBar) progressBar.style.width = pct + '%';
        if (progressLabel) progressLabel.textContent = pct + '%';

        if (prevTerlapor) prevTerlapor.textContent = (fieldTerlapor?.value || '').trim() || '-';
        if (prevKelas) prevKelas.textContent = (fieldKelas?.value || '').trim() || '-';
        if (prevTanggal) prevTanggal.textContent = fieldTanggal?.value || '-';
        if (prevLokasi) prevLokasi.textContent = (fieldLokasi?.value || '').trim() || '-';

        if (selectJenis && prevKasus) {
            const opt = selectJenis.options[selectJenis.selectedIndex];
            if (selectJenis.value && opt) {
                const nama = opt.getAttribute('data-nama') || opt.text;
                const poin = opt.getAttribute('data-poin') || '0';
                prevKasus.textContent = `${nama} (${poin} Poin)`;
            } else {
                prevKasus.textContent = '-';
            }
        }

        if (fieldKronologi && kronologiCounter) {
            const raw = fieldKronologi.value || '';
            const trimmed = raw.trim();
            const words = trimmed ? trimmed.split(/\s+/).length : 0;
            kronologiCounter.textContent = `${words} kata • ${raw.length} karakter`;
        }
    }

    if (selectJenis && infoBox) {
        selectJenis.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (!this.value || !opt) {
                infoBox.classList.add('d-none');
            } else {
                infoKatText.textContent = opt.getAttribute('data-kategori') || '-';
                infoPoinText.textContent = (opt.getAttribute('data-poin') || '0') + ' Poin';
                infoBox.classList.remove('d-none');
            }
            syncProgressAndPreview();
        });
    }

    document.querySelectorAll('.loc-chip-g4').forEach(chip => {
        chip.addEventListener('click', function () {
            const loc = this.getAttribute('data-loc') || '';
            if (fieldLokasi) {
                fieldLokasi.value = loc;
            }
            document.querySelectorAll('.loc-chip-g4').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            syncProgressAndPreview();
        });
    });

    [fieldTerlapor, fieldKelas, fieldTanggal, fieldLokasi, fieldKronologi].forEach(el => {
        if (el) {
            el.addEventListener('input', syncProgressAndPreview);
            el.addEventListener('change', syncProgressAndPreview);
        }
    });

    const inputFoto = document.getElementById('inputBuktiFoto');
    const previewWrap = document.getElementById('previewFotoWrap');
    const previewImg = document.getElementById('previewFotoImg');
    const fotoErrorMsg = document.getElementById('fotoErrorMsg');
    const btnHapusFoto = document.getElementById('btnHapusFoto');
    const maxBytes = 3 * 1024 * 1024;

    function resetFoto() {
        if (inputFoto) inputFoto.value = '';
        if (previewImg) previewImg.src = '';
        if (previewWrap) previewWrap.classList.add('d-none');
    }

    if (inputFoto && previewWrap && previewImg) {
        inputFoto.addEventListener('change', function () {
            if (fotoErrorMsg) {
                fotoErrorMsg.classList.add('d-none');
                fotoErrorMsg.textContent = '';
            }
            const file = this.files && this.files[0];
            if (!file) {
                resetFoto();
                return;
            }
            if (file.size > maxBytes) {
                resetFoto();
                if (fotoErrorMsg) {
                    fotoErrorMsg.textContent = 'Ukuran foto melebihi batas 3 MB. Pilih file yang lebih kecil.';
                    fotoErrorMsg.classList.remove('d-none');
                }
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result || '';
                previewWrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    if (btnHapusFoto) {
        btnHapusFoto.addEventListener('click', resetFoto);
    }

    const anonimSwitch = document.getElementById('anonimSwitch');
    const anonimBox = document.getElementById('anonimBox');
    const anonimNote = document.getElementById('anonimStatusNote');

    if (anonimSwitch && anonimBox && anonimNote) {
        anonimSwitch.addEventListener('change', function () {
            if (this.checked) {
                anonimBox.classList.add('is-active');
                anonimNote.innerHTML = '<i class="fas fa-shield-alt me-1" style="color: var(--g4-warm-gold);"></i> Mode Anonim aktif: identitas Anda disamarkan dari tampilan pelapor umum.';
                if (prevAnonimTag) prevAnonimTag.textContent = 'Mode Anonim Aktif';
            } else {
                anonimBox.classList.remove('is-active');
                anonimNote.textContent = 'Identitas pelapor akan tercatat sesuai akun login.';
                if (prevAnonimTag) prevAnonimTag.textContent = 'Identitas Terdaftar';
            }
        });
    }

    syncProgressAndPreview();
});
</script>

<?php require __DIR__ . '/../component/user/footer.php'; ?>