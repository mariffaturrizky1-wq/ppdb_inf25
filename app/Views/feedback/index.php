<?= $this->extend('template/template-frontend') ?>
<?= $this->section('content') ?>

<style>
  .fb-header {
    background: var(--surface);
    border-bottom: 1px solid var(--line);
    padding: 38px 0 32px;
  }

  .topic-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border: 1px solid var(--line-strong);
    border-radius: var(--r-sm);
    background: var(--surface);
    cursor: pointer;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--ink-2);
    margin: 0;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }
  .topic-option:hover {
    border-color: var(--indigo);
    background: var(--surface-alt);
  }
  .topic-option input {
    accent-color: var(--indigo);
    width: 16px;
    height: 16px;
  }

  .preview-frame {
    max-height: 200px;
    border-radius: var(--r-sm);
    border: 1px solid var(--line);
    object-fit: cover;
  }
</style>

<section class="fb-header">
    <div class="civic-container">
        <div class="civic-kicker">Partisipasi &amp; Pengawasan Publik</div>
        <h1 style="font-size:2rem; margin-bottom:6px;">Evaluasi Layanan PPDB</h1>
        <p class="text-muted-civic mb-0" style="max-width:65ch;">
            Sampaikan masukan, laporan kendala teknis, maupun saran peningkatan kualitas pelayanan PPDB SMA Wilayah Kabupaten Brebes.
        </p>
    </div>
</section>

<section style="padding: 36px 0 16px;">
    <div class="civic-container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="civic-alert civic-alert-ok">
                        <i class="fas fa-check-circle mt-1"></i>
                        <div><?= esc(session()->getFlashdata('success')) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="civic-alert civic-alert-err">
                        <i class="fas fa-exclamation-triangle mt-1"></i>
                        <div>
                            <div style="font-weight:700; margin-bottom:4px;">Mohon periksa kembali isian formulir:</div>
                            <ul class="mb-0 pl-3">
                                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                                    <li><?= esc($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="civic-sheet">
                    <div class="civic-sheet-head">
                        <h2 class="civic-sheet-title">
                            <i class="fas fa-clipboard-list" style="color:var(--indigo);"></i>
                            <span>Formulir Masukan Masyarakat</span>
                        </h2>
                        <span class="civic-badge">Tercatat Resmi</span>
                    </div>

                    <div class="civic-sheet-body">
                        <form action="<?= base_url('feedback') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>

                            <div class="row">
                                <div class="col-md-7 mb-3">
                                    <label class="civic-label" for="fbNama">Nama Lengkap Pengirim <span class="req">*</span></label>
                                    <input
                                        type="text"
                                        id="fbNama"
                                        name="nama"
                                        class="civic-input"
                                        placeholder="Masukkan nama lengkap Anda"
                                        value="<?= esc(old('nama')) ?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-5 mb-3">
                                    <label class="civic-label">Jenis Kelamin <span class="req">*</span></label>
                                    <div class="d-flex gap-2">
                                        <?php $oldJk = old('jenis_kelamin'); ?>
                                        <label class="topic-option flex-fill">
                                            <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $oldJk === 'Laki-laki' ? 'checked' : '' ?> required>
                                            <span>Laki-laki</span>
                                        </label>
                                        <label class="topic-option flex-fill">
                                            <input type="radio" name="jenis_kelamin" value="Perempuan" <?= $oldJk === 'Perempuan' ? 'checked' : '' ?> required>
                                            <span>Perempuan</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Kategori Kendala / Keluhan -->
                            <div class="mb-3">
                                <label class="civic-label">Kategori Kendala / Evaluasi (Dapat pilih lebih dari satu)</label>
                                <div class="row">
                                    <?php
                                    $opsi = [
                                        'Antrian verifikasi lama',
                                        'Respon sistem lambat',
                                        'Informasi kurang jelas',
                                        'Kendala unggah berkas',
                                        'Pelayanan petugas',
                                        'Saran pengembangan',
                                    ];
                                    ?>
                                    <?php foreach ($opsi as $o): ?>
                                        <div class="col-md-6 mb-2">
                                            <label class="topic-option">
                                                <input type="checkbox" name="keluhan[]" value="<?= esc($o) ?>">
                                                <span><?= esc($o) ?></span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Domisili Pengirim -->
                            <div class="mb-3 p-3" style="background:var(--surface-alt); border:1px solid var(--line-subtle); border-radius:var(--r-sm);">
                                <div class="font-mono mb-2" style="font-size:0.72rem; font-weight:700; text-transform:uppercase; color:var(--ink-muted);">
                                    Wilayah Domisili Pengirim
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="civic-label">Provinsi</label>
                                        <select class="civic-select" name="provinsi">
                                            <option value="Jawa Tengah" selected>Jawa Tengah</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="civic-label">Kabupaten / Kota</label>
                                        <select class="civic-select" name="kabupaten">
                                            <option value="Brebes" selected>Kabupaten Brebes</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="civic-label" for="fbKec">Kecamatan</label>
                                        <select name="kecamatan" id="fbKec" class="civic-select">
                                            <option value="" data-id="">— Pilih Kecamatan —</option>
                                            <?php foreach (($kecamatan ?? []) as $kec): ?>
                                                <option value="<?= esc($kec['nama_kecamatan']) ?>" data-id="<?= esc($kec['id_kecamatan']) ?>">
                                                    <?= esc($kec['nama_kecamatan']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="civic-label" for="fbDesa">Desa / Kelurahan</label>
                                        <select name="desa" id="fbDesa" class="civic-select">
                                            <option value="">— Pilih Desa / Kelurahan —</option>
                                            <?php foreach (($desa ?? []) as $d): ?>
                                                <option value="<?= esc($d['nama']) ?>" data-kec="<?= esc($d['id_kecamatan']) ?>">
                                                    <?= esc($d['nama']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Uraian -->
                            <div class="mb-3">
                                <label class="civic-label" for="fbKet">Uraian Masukan / Detail Kendala</label>
                                <textarea
                                    id="fbKet"
                                    name="keterangan"
                                    rows="4"
                                    class="civic-textarea"
                                    placeholder="Tuliskan kronologi kendala atau saran perbaikan layanan secara jelas..."
                                ><?= esc(old('keterangan')) ?></textarea>
                            </div>

                            <!-- Lampiran Foto -->
                            <div class="mb-4">
                                <label class="civic-label" for="fotoInput">Lampiran Tangkapan Layar / Foto Pendukung (Opsional)</label>
                                <input type="file" name="foto" class="civic-input" id="fotoInput" accept="image/*">
                                <div class="civic-hint">Format JPG atau PNG, ukuran maksimal 2 MB.</div>
                                <div class="mt-3 d-none" id="previewBox">
                                    <img id="previewImg" class="preview-frame img-fluid" alt="Pratinjau lampiran">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 pt-2" style="border-top:1px solid var(--line-subtle);">
                                <a href="<?= base_url() ?>" class="btn-civic btn-civic-outline">Batal</a>
                                <button type="submit" class="btn-civic btn-civic-primary">
                                    <i class="fas fa-paper-plane"></i>
                                    <span>Kirim Evaluasi</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function(){
    var fotoInput = document.getElementById('fotoInput');
    var previewBox = document.getElementById('previewBox');
    var previewImg = document.getElementById('previewImg');

    if (fotoInput) {
        fotoInput.addEventListener('change', function () {
            var file = this.files && this.files[0];
            if (!file) {
                previewBox.classList.add('d-none');
                return;
            }
            previewImg.src = URL.createObjectURL(file);
            previewBox.classList.remove('d-none');
        });
    }

    // Dynamic Kecamatan -> Desa filter
    var kecSel = document.getElementById('fbKec');
    var desaSel = document.getElementById('fbDesa');
    if (kecSel && desaSel) {
        var allOptions = Array.prototype.slice.call(desaSel.querySelectorAll('option[data-kec]'));
        kecSel.addEventListener('change', function(){
            var selectedOpt = kecSel.options[kecSel.selectedIndex];
            var kecId = selectedOpt ? selectedOpt.getAttribute('data-id') : '';
            desaSel.innerHTML = '<option value="">— Pilih Desa / Kelurahan —</option>';
            allOptions.forEach(function(opt){
                if (!kecId || opt.getAttribute('data-kec') === kecId) {
                    desaSel.appendChild(opt.cloneNode(true));
                }
            });
        });
    }
})();
</script>
<?= $this->endSection() ?>
