<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$foto    = $profile['foto'] ?? null;
$fotoUrl = $foto ? base_url('uploads/profile/' . $foto) : null;
$nm      = $profile['nama_lengkap'] ?? session()->get('nama_user') ?? '-';
$email   = session()->get('email') ?? '-';

$filled = 0;
$total  = 6;
if (!empty($profile['nama_lengkap']))  $filled++;
if (!empty($profile['asal_sekolah']))  $filled++;
if (!empty($profile['tanggal_lahir'])) $filled++;
if (!empty($profile['alamat']))        $filled++;
if (!empty($profile['no_hp']))         $filled++;
if (!empty($profile['foto']))          $filled++;
$percent = (int) round(($filled / $total) * 100);
?>

<style>
  .id-card-official {
    background: var(--surface);
    border: 1px solid var(--line-strong);
    border-radius: var(--r-md);
    overflow: hidden;
    box-shadow: var(--shadow-xs);
  }

  .id-card-banner {
    background: var(--indigo-deep);
    color: #FFFFFF;
    padding: 16px 18px;
    border-bottom: 3px solid var(--terracotta);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .id-photo-box {
    width: 84px;
    height: 104px;
    border-radius: var(--r-sm);
    border: 1px solid var(--line-strong);
    background: var(--paper);
    object-fit: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--ink-faint);
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-weight: 700;
    flex-shrink: 0;
  }

  .kv-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 9px 0;
    border-bottom: 1px dashed var(--line-subtle);
    font-size: 0.84rem;
  }
  .kv-row:last-child {
    border-bottom: none;
  }

  .upload-well {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px;
    border: 1px dashed var(--line-strong);
    border-radius: var(--r-sm);
    background: var(--surface-alt);
  }

  .meter-track {
    height: 8px;
    border-radius: 4px;
    background: var(--paper-warm);
    overflow: hidden;
  }
  .meter-fill {
    height: 100%;
    background: var(--indigo);
    transition: width 0.3s ease;
  }
</style>

<?php if (session()->getFlashdata('success')): ?>
    <div class="civic-alert civic-alert-ok">
        <i class="fas fa-check-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('success')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="civic-alert civic-alert-warn">
        <i class="fas fa-info-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('pesan')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="civic-alert civic-alert-err">
        <i class="fas fa-exclamation-triangle mt-1"></i>
        <div>
            <div style="font-weight:700; margin-bottom:4px;">Periksa kembali isian biodata:</div>
            <ul class="mb-0 pl-3">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<div class="row">
    <!-- FORM BIODATA -->
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="civic-sheet">
            <div class="civic-sheet-head">
                <h2 class="civic-sheet-title">
                    <i class="fas fa-user-edit" style="color:var(--indigo);"></i>
                    <span>Formulir Biodata Calon Peserta Didik</span>
                </h2>
                <span class="civic-badge <?= $percent === 100 ? 'civic-badge-ok' : 'civic-badge-warn' ?>">
                    Kelengkapan <?= $percent ?>%
                </span>
            </div>

            <div class="civic-sheet-body">
                <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- PASFOTO -->
                    <div class="mb-4">
                        <label class="civic-label">Pasfoto Resmi Peserta</label>
                        <div class="upload-well">
                            <?php if ($fotoUrl): ?>
                                <img src="<?= esc($fotoUrl) ?>" id="avatarPreview" class="id-photo-box" alt="Pasfoto Peserta">
                            <?php else: ?>
                                <div class="id-photo-box" id="avatarPlaceholder">3 x 4</div>
                                <img src="" id="avatarPreview" class="id-photo-box d-none" alt="Pasfoto Peserta">
                            <?php endif; ?>

                            <div class="flex-grow-1">
                                <label for="fotoInput" class="btn-civic btn-civic-outline btn-civic-sm mb-2" style="cursor:pointer;">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih File Pasfoto</span>
                                </label>
                                <input id="fotoInput" type="file" name="foto" accept="image/png,image/jpeg,image/jpg" style="display:none;">
                                <div id="fileName" style="font-size:0.84rem; font-weight:600; color:var(--ink-2);">
                                    <?= $foto ? 'Foto tersimpan di sistem' : 'Belum ada file dipilih' ?>
                                </div>
                                <div class="civic-hint">Gunakan pasfoto wajah menghadap depan, latar belakang polos, format JPG/PNG maks. 2 MB.</div>
                            </div>
                        </div>
                    </div>

                    <!-- IDENTITAS PRIBADI -->
                    <div class="font-mono mb-2" style="font-size:0.72rem; font-weight:700; text-transform:uppercase; color:var(--terracotta); letter-spacing:0.06em;">
                        A. Identitas Pribadi
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label class="civic-label" for="pNama">Nama Lengkap <span class="req">*</span></label>
                            <input id="pNama" type="text" name="nama_lengkap" class="civic-input"
                                   value="<?= esc(old('nama_lengkap', $profile['nama_lengkap'] ?? '')) ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="civic-label" for="pJk">Jenis Kelamin</label>
                            <?php $jk = old('jenis_kelamin', $profile['jenis_kelamin'] ?? ''); ?>
                            <select id="pJk" name="jenis_kelamin" class="civic-select">
                                <option value="">— Pilih —</option>
                                <option value="L" <?= $jk === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="P" <?= $jk === 'P' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="civic-label" for="pTmp">Tempat Lahir</label>
                            <input id="pTmp" type="text" name="tempat_lahir" class="civic-input"
                                   placeholder="Contoh: Brebes"
                                   value="<?= esc(old('tempat_lahir', $profile['tempat_lahir'] ?? '')) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="civic-label" for="pTgl">Tanggal Lahir</label>
                            <input id="pTgl" type="date" name="tanggal_lahir" class="civic-input"
                                   value="<?= esc(old('tanggal_lahir', $profile['tanggal_lahir'] ?? '')) ?>">
                        </div>

                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="civic-label" for="pAgama">Agama</label>
                            <?php $ag = old('agama', $profile['agama'] ?? ''); ?>
                            <select id="pAgama" name="agama" class="civic-select">
                                <option value="">— Pilih —</option>
                                <?php foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $a): ?>
                                    <option value="<?= $a ?>" <?= $ag === $a ? 'selected' : '' ?>><?= $a ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="civic-label" for="pHp">Nomor Telepon / WhatsApp Aktif</label>
                            <input id="pHp" type="text" name="no_hp" class="civic-input font-mono"
                                   placeholder="08xxxxxxxxxx"
                                   value="<?= esc(old('no_hp', $profile['no_hp'] ?? '')) ?>">
                        </div>
                    </div>

                    <!-- ASAL SEKOLAH & ALAMAT -->
                    <div class="font-mono mt-4 mb-2" style="font-size:0.72rem; font-weight:700; text-transform:uppercase; color:var(--terracotta); letter-spacing:0.06em;">
                        B. Riwayat Sekolah &amp; Domisili
                    </div>
                    <div class="mb-3">
                        <label class="civic-label" for="pSekolah">Sekolah Asal (SMP / MTs)</label>
                        <input id="pSekolah" type="text" name="asal_sekolah" class="civic-input"
                               placeholder="Contoh: SMP Negeri 1 Brebes"
                               value="<?= esc(old('asal_sekolah', $profile['asal_sekolah'] ?? '')) ?>">
                    </div>

                    <div class="mb-4">
                        <label class="civic-label" for="pAlamat">Alamat Domisili Lengkap (Sesuai KK)</label>
                        <textarea id="pAlamat" name="alamat" class="civic-textarea" rows="3"
                                  placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan..."><?= esc(old('alamat', $profile['alamat'] ?? '')) ?></textarea>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3" style="border-top:1px solid var(--line-subtle);">
                        <button type="submit" class="btn-civic btn-civic-primary">
                            <i class="fas fa-save"></i>
                            <span>Simpan Biodata</span>
                        </button>
                        <a href="<?= base_url('pendaftaran') ?>" class="btn-civic btn-civic-terra">
                            <span>Lanjut ke Formulir Pendaftaran</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- KARTU IDENTITAS PESERTA -->
    <div class="col-lg-4">
        <div class="id-card-official mb-3">
            <div class="id-card-banner">
                <div>
                    <div class="font-mono" style="font-size:0.68rem; letter-spacing:0.08em; opacity:0.8;">KARTU PESERTA PPDB</div>
                    <div style="font-weight:800; font-size:0.95rem;">KABUPATEN BREBES</div>
                </div>
                <span class="font-mono" style="font-size:0.72rem; background:rgba(255,255,255,0.14); padding:3px 8px; border-radius:4px;">
                    ID #<?= str_pad((string) session()->get('id_user'), 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>

            <div style="padding: 18px;">
                <div class="d-flex gap-3 align-items-start pb-3 mb-3" style="border-bottom:1px solid var(--line-subtle);">
                    <?php if ($fotoUrl): ?>
                        <img src="<?= esc($fotoUrl) ?>" class="id-photo-box" alt="Foto">
                    <?php else: ?>
                        <div class="id-photo-box">PASFOTO</div>
                    <?php endif; ?>

                    <div style="min-width:0;">
                        <div style="font-weight:800; font-size:1rem; color:var(--ink); line-height:1.25; margin-bottom:4px;">
                            <?= esc($nm) ?>
                        </div>
                        <div class="text-muted-civic" style="font-size:0.78rem; word-break:break-all; margin-bottom:8px;">
                            <?= esc($email) ?>
                        </div>
                        <span class="civic-badge civic-badge-indigo">Calon Peserta</span>
                    </div>
                </div>

                <div class="kv-row">
                    <span class="text-muted-civic">Sekolah Asal</span>
                    <strong class="text-right"><?= esc($profile['asal_sekolah'] ?: '-') ?></strong>
                </div>
                <div class="kv-row">
                    <span class="text-muted-civic">Tempat, Tgl Lahir</span>
                    <strong class="text-right">
                        <?= esc(($profile['tempat_lahir'] ?: '-') . ', ' . (!empty($profile['tanggal_lahir']) ? date('d/m/Y', strtotime($profile['tanggal_lahir'])) : '-')) ?>
                    </strong>
                </div>
                <div class="kv-row">
                    <span class="text-muted-civic">Agama</span>
                    <strong><?= esc($profile['agama'] ?: '-') ?></strong>
                </div>
                <div class="kv-row">
                    <span class="text-muted-civic">Kontak</span>
                    <strong class="font-mono"><?= esc($profile['no_hp'] ?: '-') ?></strong>
                </div>

                <div class="mt-3 pt-3" style="border-top:1px solid var(--line-subtle);">
                    <div class="d-flex justify-content-between mb-1" style="font-size:0.78rem; font-weight:700;">
                        <span>Kesiapan Profil</span>
                        <span class="font-mono"><?= $percent ?>%</span>
                    </div>
                    <div class="meter-track">
                        <div class="meter-fill" style="width: <?= $percent ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="civic-sheet">
            <div class="civic-sheet-body">
                <div class="font-mono mb-1" style="font-size:0.72rem; font-weight:700; color:var(--indigo); text-transform:uppercase;">
                    Catatan Verifikator
                </div>
                <p class="text-muted-civic mb-0" style="font-size:0.84rem; line-height:1.6;">
                    Data yang Anda simpan pada halaman ini akan otomatis membantu pengisian awal pada menu <strong>Formulir Pendaftaran</strong>.
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function(){
    var input = document.getElementById('fotoInput');
    var label = document.getElementById('fileName');
    var prev  = document.getElementById('avatarPreview');
    var ph    = document.getElementById('avatarPlaceholder');

    if (input) {
        input.addEventListener('change', function(){
            var f = this.files && this.files[0];
            if (!f) return;
            if (label) label.textContent = f.name;
            if (prev) {
                prev.src = URL.createObjectURL(f);
                prev.classList.remove('d-none');
            }
            if (ph) ph.classList.add('d-none');
        });
    }
})();
</script>
<?= $this->endSection() ?>
