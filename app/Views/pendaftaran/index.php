<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$prefNama    = old('nama_lengkap', $profile['nama_lengkap'] ?? session()->get('nama_user') ?? '');
$prefSekolah = old('asal_sekolah', $profile['asal_sekolah'] ?? '');
$prefAlamat  = old('alamat', $profile['alamat'] ?? '');
?>

<style>
  .form-stepper {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    background: var(--surface);
    overflow: hidden;
    margin-bottom: 22px;
  }

  .f-step {
    padding: 13px 14px;
    border-right: 1px solid var(--line);
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .f-step:last-child {
    border-right: none;
  }

  .f-step-num {
    font-family: var(--font-mono);
    font-size: 0.74rem;
    font-weight: 700;
    padding: 3px 7px;
    border-radius: 3px;
    background: var(--indigo-soft);
    color: var(--indigo);
  }

  .f-step-lbl {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.2;
  }

  @media (max-width: 991px) {
    .form-stepper {
      grid-template-columns: 1fr;
    }
    .f-step {
      border-right: none;
      border-bottom: 1px solid var(--line-subtle);
    }
    .f-step:last-child {
      border-bottom: none;
    }
  }

  .form-block {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--line-subtle);
  }
  .form-block:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
  }

  .doc-upload-tile {
    border: 1px dashed var(--line-strong);
    border-radius: var(--r-sm);
    background: var(--surface-alt);
    padding: 16px;
    height: 100%;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }
  .doc-upload-tile.has-file {
    border-style: solid;
    border-color: var(--ok);
    background: var(--ok-bg);
  }
</style>

<?php if (!empty($existing)): ?>
    <div class="civic-alert civic-alert-info">
        <i class="fas fa-clipboard-check mt-1"></i>
        <div class="flex-grow-1 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div style="font-weight:800;">Anda Sudah Mengirim Formulir Pendaftaran</div>
                <div style="font-size:0.85rem;">
                    Nomor Pendaftaran Aktif: <strong class="font-mono"><?= esc($existing['no_pendaftaran']) ?></strong>
                    &bull; Status: <strong class="text-uppercase"><?= esc($existing['status']) ?></strong>
                </div>
            </div>
            <a href="<?= base_url('validasi') ?>" class="btn-civic btn-civic-primary btn-civic-sm">
                <span>Buka Status &amp; Bukti Validasi</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="civic-alert civic-alert-ok">
        <i class="fas fa-check-circle mt-1"></i>
        <div><?= session()->getFlashdata('success') ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="civic-alert civic-alert-err">
        <i class="fas fa-exclamation-triangle mt-1"></i>
        <div><?= session()->getFlashdata('error') ?></div>
    </div>
<?php endif; ?>

<!-- 5-PART STRUCTURE BAR -->
<div class="form-stepper">
    <div class="f-step"><span class="f-step-num">01</span><span class="f-step-lbl">Identitas &amp; Nilai</span></div>
    <div class="f-step"><span class="f-step-num">02</span><span class="f-step-lbl">Domisili KK</span></div>
    <div class="f-step"><span class="f-step-num">03</span><span class="f-step-lbl">Pilihan Sekolah</span></div>
    <div class="f-step"><span class="f-step-num">04</span><span class="f-step-lbl">Unggah Berkas</span></div>
    <div class="f-step"><span class="f-step-num">05</span><span class="f-step-lbl">Pernyataan Resmi</span></div>
</div>

<div class="civic-sheet">
    <div class="civic-sheet-head">
        <h2 class="civic-sheet-title">
            <i class="fas fa-file-signature" style="color:var(--indigo);"></i>
            <span>Formulir Pendaftaran Peserta Didik Baru</span>
        </h2>
        <span class="civic-badge">Kabupaten Brebes</span>
    </div>

    <div class="civic-sheet-body">
        <form action="<?= base_url('pendaftaran/simpan') ?>" method="post" enctype="multipart/form-data" id="ppdbForm">
            <?= csrf_field() ?>

            <!-- BAGIAN 01: DATA PRIBADI & AKADEMIK -->
            <div class="form-block">
                <div class="civic-kicker">Bagian 01</div>
                <h3 style="font-size:1.08rem; margin-bottom:14px;">Identitas Peserta &amp; Jalur Seleksi</h3>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="civic-label" for="fNama">Nama Lengkap (Sesuai Ijazah/Akta) <span class="req">*</span></label>
                        <input id="fNama" type="text" name="nama_lengkap" class="civic-input"
                               value="<?= esc($prefNama) ?>" placeholder="Contoh: Ahmad Maulana" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="civic-label" for="fNisn">Nomor Induk Siswa Nasional (NISN) <span class="req">*</span></label>
                        <input id="fNisn" type="text" name="nisn" class="civic-input font-mono"
                               value="<?= esc(old('nisn')) ?>" placeholder="10 digit angka NISN"
                               maxlength="10" pattern="\d{10}" inputmode="numeric" required>
                    </div>

                    <div class="col-md-5 mb-3 mb-md-0">
                        <label class="civic-label" for="fAsal">Sekolah Asal (SMP / MTs) <span class="req">*</span></label>
                        <input id="fAsal" type="text" name="asal_sekolah" class="civic-input"
                               value="<?= esc($prefSekolah) ?>" placeholder="Contoh: SMPN 1 Brebes" required>
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="civic-label" for="fJalur">Jalur Pendaftaran <span class="req">*</span></label>
                        <select id="fJalur" name="jalur_id" class="civic-select" required>
                            <option value="">— Pilih Jalur Seleksi —</option>
                            <?php foreach (($jalur ?? []) as $j): ?>
                                <?php $jid = $j['id'] ?? $j['id_jalur'] ?? ''; ?>
                                <option value="<?= esc($jid) ?>" <?= old('jalur_id') == $jid ? 'selected' : '' ?>>
                                    <?= esc($j['nama'] ?? $j['nama_jalur'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="civic-label" for="fNilai">Nilai Rata-rata Rapor <span class="req">*</span></label>
                        <input id="fNilai" type="number" step="0.01" min="0" max="100" name="nilai"
                               class="civic-input font-mono" value="<?= esc(old('nilai')) ?>"
                               placeholder="87.50" required>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 02: ALAMAT DOMISILI -->
            <div class="form-block">
                <div class="civic-kicker">Bagian 02</div>
                <h3 style="font-size:1.08rem; margin-bottom:14px;">Alamat Domisili Kartu Keluarga</h3>

                <div class="mb-3">
                    <label class="civic-label" for="fAlamat">Alamat Jalan, RT/RW, Dusun <span class="req">*</span></label>
                    <input id="fAlamat" type="text" name="alamat" class="civic-input"
                           value="<?= esc($prefAlamat) ?>" placeholder="Contoh: Jl. Diponegoro No. 12, RT 02 / RW 04" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="civic-label" for="kecamatan">Kecamatan <span class="req">*</span></label>
                        <select name="kecamatan_id" id="kecamatan" class="civic-select" required>
                            <option value="">— Pilih Kecamatan —</option>
                            <?php foreach (($kecamatan ?? []) as $k): ?>
                                <option value="<?= esc($k['id']) ?>" <?= old('kecamatan_id') == $k['id'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="civic-label" for="desa">Desa / Kelurahan <span class="req">*</span></label>
                        <select name="desa_id" id="desa" class="civic-select" required>
                            <option value="">— Pilih Kecamatan Terlebih Dahulu —</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 03: PILIHAN SEKOLAH -->
            <div class="form-block">
                <div class="civic-kicker">Bagian 03</div>
                <h3 style="font-size:1.08rem; margin-bottom:14px;">Pilihan Satuan Pendidikan Tujuan</h3>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="civic-label" for="pilihan1">Sekolah Pilihan Pertama (Utama) <span class="req">*</span></label>
                        <select name="id_sekolah" id="pilihan1" class="civic-select" required>
                            <option value="">— Pilih Sekolah Tujuan 1 —</option>
                            <?php foreach (($sekolah ?? []) as $s): ?>
                                <option value="<?= esc($s['id_sekolah']) ?>" <?= old('id_sekolah') == $s['id_sekolah'] ? 'selected' : '' ?>>
                                    <?= esc(trim($s['nama_sekolah'])) ?> (Kuota: <?= esc($s['kuota']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="civic-label" for="pilihan2">Sekolah Pilihan Kedua (Cadangan / Opsional)</label>
                        <select name="id_sekolah2" id="pilihan2" class="civic-select">
                            <option value="">— Tidak Memilih Pilihan Kedua —</option>
                            <?php foreach (($sekolah ?? []) as $s): ?>
                                <option value="<?= esc($s['id_sekolah']) ?>" <?= old('id_sekolah2') == $s['id_sekolah'] ? 'selected' : '' ?>>
                                    <?= esc(trim($s['nama_sekolah'])) ?> (Kuota: <?= esc($s['kuota']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="civic-hint" id="schoolWarn">Pilihan kedua tidak boleh sama dengan sekolah pilihan pertama.</div>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 04: UNGGAH DOKUMEN -->
            <div class="form-block">
                <div class="civic-kicker">Bagian 04</div>
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <h3 style="font-size:1.08rem; margin:0;">Unggah Dokumen Persyaratan Wajib</h3>
                    <span class="font-mono text-muted-civic" style="font-size:0.75rem;">FORMAT: PDF / JPG / PNG &bull; MAKS. 10 MB</span>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="doc-upload-tile" id="tile_kk">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-mono" style="font-size:0.72rem; font-weight:700; color:var(--indigo);">DOKUMEN 01</span>
                                <i class="fas fa-file-alt text-muted-civic"></i>
                            </div>
                            <label class="civic-label" for="dok_kk">Kartu Keluarga (KK) <span class="req">*</span></label>
                            <input type="file" id="dok_kk" name="dok_kk" class="civic-input doc-input" data-tile="tile_kk" data-info="info_kk" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="civic-hint" id="info_kk">Pindai asli KK yang terbaca jelas.</div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="doc-upload-tile" id="tile_akta">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-mono" style="font-size:0.72rem; font-weight:700; color:var(--indigo);">DOKUMEN 02</span>
                                <i class="fas fa-file-alt text-muted-civic"></i>
                            </div>
                            <label class="civic-label" for="dok_akta">Akta Kelahiran <span class="req">*</span></label>
                            <input type="file" id="dok_akta" name="dok_akta" class="civic-input doc-input" data-tile="tile_akta" data-info="info_akta" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="civic-hint" id="info_akta">Kutipan Akta Kelahiran resmi.</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="doc-upload-tile" id="tile_ijazah">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-mono" style="font-size:0.72rem; font-weight:700; color:var(--indigo);">DOKUMEN 03</span>
                                <i class="fas fa-file-alt text-muted-civic"></i>
                            </div>
                            <label class="civic-label" for="dok_ijazah">Ijazah / SKL SMP/MTs <span class="req">*</span></label>
                            <input type="file" id="dok_ijazah" name="dok_ijazah" class="civic-input doc-input" data-tile="tile_ijazah" data-info="info_ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="civic-hint" id="info_ijazah">Ijazah atau Surat Keterangan Lulus.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 05: PERNYATAAN & KIRIM -->
            <div class="form-block">
                <div class="p-3 mb-4" style="background:var(--surface-alt); border:1px solid var(--line); border-radius:var(--r-sm);">
                    <label style="display:flex; align-items:flex-start; gap:10px; margin:0; cursor:pointer;">
                        <input type="checkbox" value="1" id="stmt" name="pernyataan" style="margin-top:4px; width:17px; height:17px; accent-color:var(--indigo);" required>
                        <span style="font-size:0.88rem; color:var(--ink);">
                            <strong>Pernyataan Kebenaran Data:</strong> Saya menyatakan dengan sesungguhnya bahwa seluruh data dan dokumen persyaratan yang diunggah adalah benar, sah, dan dapat dipertanggungjawabkan sesuai ketentuan hukum yang berlaku.
                        </span>
                    </label>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <a href="<?= base_url('profile') ?>" class="btn-civic btn-civic-outline">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Biodata</span>
                    </a>

                    <button type="submit" class="btn-civic btn-civic-primary btn-civic-lg" id="btnSubmitPpdb" <?= !empty($existing) ? 'disabled' : '' ?>>
                        <i class="fas fa-paper-plane"></i>
                        <span>Kirim Berkas Pendaftaran</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var kecamatanSelect = document.getElementById('kecamatan');
    var desaSelect = document.getElementById('desa');

    async function loadDesa(kecId) {
        if (!kecId) {
            desaSelect.innerHTML = '<option value="">— Pilih Kecamatan Terlebih Dahulu —</option>';
            return;
        }
        desaSelect.innerHTML = '<option value="">Memuat daftar desa...</option>';
        try {
            var url = "<?= base_url('pendaftaran/desa') ?>/" + encodeURIComponent(kecId);
            var res = await fetch(url);
            var data = await res.json();
            var html = '<option value="">— Pilih Desa / Kelurahan —</option>';
            data.forEach(function(d) {
                html += '<option value="' + d.id + '">' + d.nama + '</option>';
            });
            desaSelect.innerHTML = html;
        } catch (e) {
            desaSelect.innerHTML = '<option value="">Gagal memuat data desa</option>';
        }
    }

    if (kecamatanSelect && desaSelect) {
        kecamatanSelect.addEventListener('change', function () {
            loadDesa(this.value);
        });
        if (kecamatanSelect.value) {
            loadDesa(kecamatanSelect.value);
        }
    }

    // Prevent duplicate school choices
    var p1 = document.getElementById('pilihan1');
    var p2 = document.getElementById('pilihan2');
    var warn = document.getElementById('schoolWarn');
    function checkDuplicateSchool() {
        if (p1 && p2 && p1.value && p1.value === p2.value) {
            p2.value = '';
            if (warn) {
                warn.style.color = '#B42318';
                warn.textContent = 'Pilihan kedua telah direset karena tidak boleh sama dengan pilihan pertama.';
            }
        }
    }
    p1 && p1.addEventListener('change', checkDuplicateSchool);
    p2 && p2.addEventListener('change', checkDuplicateSchool);

    // File upload feedback
    document.querySelectorAll('.doc-input').forEach(function(inp){
        inp.addEventListener('change', function(){
            var tile = document.getElementById(this.getAttribute('data-tile'));
            var info = document.getElementById(this.getAttribute('data-info'));
            var f = this.files && this.files[0];
            if (f) {
                tile && tile.classList.add('has-file');
                var mb = (f.size / (1024 * 1024)).toFixed(2);
                if (info) info.textContent = 'Terpilih: ' + f.name + ' (' + mb + ' MB)';
            } else {
                tile && tile.classList.remove('has-file');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
