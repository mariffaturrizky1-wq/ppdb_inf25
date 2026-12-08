<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$mapStatus = function ($st) {
    $s = strtolower(trim((string) $st));
    if ($s === 'diterima') {
        return ['civic-badge-ok', 'Diterima', 'diterima'];
    }
    if ($s === 'ditolak') {
        return ['civic-badge-err', 'Ditolak', 'ditolak'];
    }
    return ['civic-badge-warn', 'Menunggu', 'submit'];
};

$mapDoc = function ($st) {
    $s = strtolower(trim((string) $st));
    if (in_array($s, ['approved', 'valid'], true)) {
        return ['civic-badge-ok', 'Disetujui', 'approved'];
    }
    if (in_array($s, ['rejected', 'invalid'], true)) {
        return ['civic-badge-err', 'Ditolak', 'rejected'];
    }
    return ['civic-badge-warn', 'Menunggu', 'pending'];
};

$docNames = [
    'KK'     => 'Kartu Keluarga (KK)',
    'AKTA'   => 'Akta Kelahiran',
    'IJAZAH' => 'Ijazah / Surat Keterangan Lulus',
];
?>

<style>
  .applicant-list-scroll {
    max-height: 68vh;
    overflow-y: auto;
    padding-right: 4px;
  }

  .applicant-item {
    display: block;
    padding: 13px 14px;
    border: 1px solid var(--line);
    border-radius: var(--r-sm);
    background: var(--surface);
    color: var(--ink) !important;
    margin-bottom: 8px;
    transition: border-color 0.15s ease, background-color 0.15s ease;
    text-decoration: none !important;
  }
  .applicant-item:hover {
    border-color: var(--indigo);
    background: var(--surface-alt);
  }
  .applicant-item.active {
    border-color: var(--indigo);
    border-left: 4px solid var(--indigo);
    background: var(--indigo-soft);
  }

  .filter-pill-btn {
    border: 1px solid var(--line);
    background: var(--surface-alt);
    color: var(--ink-2);
    border-radius: var(--r-xs);
    padding: 4px 10px;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
  }
  .filter-pill-btn.active {
    background: var(--indigo);
    border-color: var(--indigo);
    color: #FFFFFF;
  }

  .dossier-meta-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  @media (max-width: 767px) {
    .dossier-meta-grid { grid-template-columns: 1fr; }
  }

  .dossier-meta-box {
    background: var(--surface-alt);
    border: 1px solid var(--line-subtle);
    border-radius: var(--r-sm);
    padding: 11px 14px;
  }

  .doc-verify-row {
    border: 1px solid var(--line);
    border-radius: var(--r-sm);
    background: var(--surface);
    padding: 14px 16px;
    margin-bottom: 10px;
  }
</style>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="civic-alert civic-alert-info">
        <i class="fas fa-info-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('pesan')) ?></div>
    </div>
<?php endif; ?>

<div class="row">
    <!-- LEFT: DAFTAR PENDAFTAR -->
    <div class="col-lg-5 mb-4 mb-lg-0">
        <div class="civic-sheet">
            <div class="civic-sheet-head">
                <h2 class="civic-sheet-title">
                    <i class="fas fa-users" style="color:var(--indigo);"></i>
                    <span>Antrean Pendaftar</span>
                </h2>
                <span class="civic-badge"><?= count($rows ?? []) ?> Berkas</span>
            </div>

            <div class="civic-sheet-body">
                <div class="mb-2">
                    <input id="qSearch" type="search" class="civic-input" placeholder="Cari nama, NISN, atau nomor registrasi...">
                </div>

                <div class="d-flex flex-wrap gap-1 mb-3">
                    <button type="button" class="filter-pill-btn active" data-st="all">Semua</button>
                    <button type="button" class="filter-pill-btn" data-st="submit">Menunggu</button>
                    <button type="button" class="filter-pill-btn" data-st="diterima">Diterima</button>
                    <button type="button" class="filter-pill-btn" data-st="ditolak">Ditolak</button>
                </div>

                <div class="applicant-list-scroll" id="applicantList">
                    <?php if (!empty($rows)): ?>
                        <?php foreach ($rows as $r): ?>
                            <?php
                            [$bCls, $bLbl, $normSt] = $mapStatus($r['status'] ?? 'submit');
                            $isActive = ((int) $activeId === (int) $r['id_pendaftaran']) ? 'active' : '';
                            $searchTxt = strtolower(($r['no_pendaftaran'] ?? '') . ' ' . ($r['nama_lengkap'] ?? '') . ' ' . ($r['nisn'] ?? '') . ' ' . ($r['sekolah_pilihan1'] ?? ''));
                            ?>
                            <a class="applicant-item <?= $isActive ?>"
                               data-text="<?= esc($searchTxt) ?>"
                               data-status="<?= esc($normSt) ?>"
                               href="<?= base_url('admin/validasi?id=' . $r['id_pendaftaran']) ?>">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div style="min-width:0;">
                                        <div style="font-weight:700; font-size:0.92rem;"><?= esc($r['nama_lengkap']) ?></div>
                                        <div class="font-mono text-muted-civic" style="font-size:0.74rem;">
                                            NISN: <?= esc($r['nisn']) ?> &bull; <?= esc($r['no_pendaftaran']) ?>
                                        </div>
                                        <?php if (!empty($r['sekolah_pilihan1'])): ?>
                                            <div style="font-size:0.78rem; color:var(--indigo); font-weight:600; margin-top:2px;">
                                                <?= esc(trim($r['sekolah_pilihan1'])) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="civic-badge <?= esc($bCls) ?>">
                                        <?= esc($bLbl) ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted-civic py-4">Belum ada data pendaftar.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: MEJA PEMERIKSAAN DETAIL -->
    <div class="col-lg-7">
        <div class="civic-sheet">
            <?php if (!$detail): ?>
                <div class="civic-sheet-body text-center py-5">
                    <i class="fas fa-clipboard-check mb-3" style="font-size:2.2rem; color:var(--ink-faint);"></i>
                    <h3 style="font-size:1.15rem; margin-bottom:6px;">Pilih Berkas Pendaftar</h3>
                    <p class="text-muted-civic mb-0">Pilih salah satu peserta di panel sebelah kiri untuk memeriksa dokumen dan menetapkan keputusan verifikasi.</p>
                </div>
            <?php else: ?>
                <?php [$mainCls, $mainLbl] = $mapStatus($detail['status'] ?? 'submit'); ?>
                <div class="civic-sheet-head">
                    <div>
                        <div class="font-mono text-muted-civic" style="font-size:0.72rem;">
                            NO. REGISTRASI: <strong style="color:var(--ink);"><?= esc($detail['no_pendaftaran'] ?? '-') ?></strong>
                        </div>
                        <h2 class="civic-sheet-title" style="font-size:1.15rem; margin-top:2px;">
                            <?= esc($detail['nama_lengkap']) ?>
                        </h2>
                    </div>
                    <span class="civic-badge <?= esc($mainCls) ?>" style="font-size:0.78rem; padding:6px 12px;">
                        <span class="civic-badge-dot"></span>
                        <?= esc($mainLbl) ?>
                    </span>
                </div>

                <div class="civic-sheet-body">
                    <!-- BIODATA & PILIHAN -->
                    <div class="dossier-meta-grid mb-4">
                        <div class="dossier-meta-box">
                            <div class="font-mono text-muted-civic" style="font-size:0.68rem; text-transform:uppercase;">NISN &amp; Sekolah Asal</div>
                            <div style="font-weight:700;"><span class="font-mono"><?= esc($detail['nisn']) ?></span> &bull; <?= esc($detail['asal_sekolah'] ?? '-') ?></div>
                        </div>

                        <div class="dossier-meta-box">
                            <div class="font-mono text-muted-civic" style="font-size:0.68rem; text-transform:uppercase;">Jalur &amp; Nilai Rata-rata</div>
                            <div style="font-weight:700;">
                                <?= esc($detail['nama_jalur'] ?? ('Jalur #' . ($detail['jalur_id'] ?? '-'))) ?>
                                &bull; <span class="font-mono" style="color:var(--indigo);"><?= esc($detail['nilai_rata_rata'] ?? '-') ?></span>
                            </div>
                        </div>

                        <div class="dossier-meta-box">
                            <div class="font-mono text-muted-civic" style="font-size:0.68rem; text-transform:uppercase;">Pilihan Sekolah 1 &amp; 2</div>
                            <div style="font-weight:700; color:var(--indigo);">1. <?= esc(trim($detail['sekolah_pilihan1'] ?? '-')) ?></div>
                            <?php if (!empty($detail['sekolah_pilihan2'])): ?>
                                <div style="font-size:0.82rem; color:var(--ink-2);">2. <?= esc(trim($detail['sekolah_pilihan2'])) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="dossier-meta-box">
                            <div class="font-mono text-muted-civic" style="font-size:0.68rem; text-transform:uppercase;">Alamat Domisili</div>
                            <div style="font-weight:600; font-size:0.86rem;">
                                <?= esc($detail['alamat'] ?? '-') ?>
                                <?php if (!empty($detail['nama_desa']) || !empty($detail['nama_kecamatan'])): ?>
                                    <div class="text-muted-civic" style="font-size:0.78rem;">
                                        <?= esc(trim(($detail['nama_desa'] ?? '') . ', Kec. ' . ($detail['nama_kecamatan'] ?? ''), ', ')) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- DOKUMEN UNGGAHAN -->
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="font-mono" style="font-size:0.74rem; font-weight:700; text-transform:uppercase; color:var(--terracotta);">
                            Pemeriksaan Dokumen Persyaratan (<?= count($dok ?? []) ?> Berkas)
                        </div>
                    </div>

                    <?php if (!empty($dok)): ?>
                        <?php foreach ($dok as $d): ?>
                            <?php
                            [$dCls, $dLbl, $dNorm] = $mapDoc($d['status'] ?? 'pending');
                            $jCode = strtoupper($d['jenis'] ?? '-');
                            ?>
                            <div class="doc-verify-row">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <div>
                                        <div style="font-weight:700;"><?= esc($docNames[$jCode] ?? $jCode) ?></div>
                                        <div class="font-mono text-muted-civic" style="font-size:0.74rem;"><?= esc($d['file_path']) ?></div>
                                    </div>
                                    <span class="civic-badge <?= esc($dCls) ?>"><?= esc($dLbl) ?></span>
                                </div>

                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2" style="border-top:1px dashed var(--line-subtle);">
                                    <a href="<?= base_url('admin/dokumen/' . $d['id'] . '/view') ?>" target="_blank" rel="noopener" class="btn-civic btn-civic-outline btn-civic-sm">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>Buka Berkas</span>
                                    </a>

                                    <form method="post" action="<?= base_url('admin/dokumen/set-status') ?>" class="d-flex align-items-center gap-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_pendaftaran" value="<?= esc($detail['id_pendaftaran']) ?>">
                                        <input type="hidden" name="id_dokumen" value="<?= esc($d['id']) ?>">

                                        <select name="status" class="civic-select" style="width:auto; min-height:34px; padding:4px 10px; font-size:0.82rem;" required>
                                            <option value="pending"  <?= $dNorm === 'pending' ? 'selected' : '' ?>>Menunggu (Pending)</option>
                                            <option value="approved" <?= $dNorm === 'approved' ? 'selected' : '' ?>>Valid (Disetujui)</option>
                                            <option value="rejected" <?= $dNorm === 'rejected' ? 'selected' : '' ?>>Tolak (Perlu Perbaikan)</option>
                                        </select>

                                        <button type="submit" class="btn-civic btn-civic-primary btn-civic-sm">
                                            <i class="fas fa-check"></i>
                                            <span>Simpan</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-3 text-center text-muted-civic mb-3" style="background:var(--surface-alt); border-radius:var(--r-sm);">
                            Tidak ada dokumen yang terlampir pada pendaftaran ini.
                        </div>
                    <?php endif; ?>

                    <!-- KEPUTUSAN AKHIR -->
                    <div class="mt-4 pt-3" style="border-top:2px solid var(--line);">
                        <div class="font-mono mb-2" style="font-size:0.74rem; font-weight:700; text-transform:uppercase; color:var(--indigo);">
                            Keputusan Akhir Verifikasi Pendaftaran
                        </div>

                        <form method="post" action="<?= base_url('admin/validasi/set-status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_pendaftaran" value="<?= esc($detail['id_pendaftaran']) ?>">

                            <div class="row">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <label class="civic-label">Status Keputusan</label>
                                    <select class="civic-select" name="status" required>
                                        <option value="diterima" <?= ($detail['status'] ?? '') === 'diterima' ? 'selected' : '' ?>>Diterima (Lolos Verifikasi)</option>
                                        <option value="ditolak"  <?= ($detail['status'] ?? '') === 'ditolak' ? 'selected' : '' ?>>Ditolak (Minta Perbaikan)</option>
                                        <option value="submit"   <?= ($detail['status'] ?? '') === 'submit' ? 'selected' : '' ?>>Kembalikan ke Antrean</option>
                                    </select>
                                </div>

                                <div class="col-md-8">
                                    <label class="civic-label">Catatan Verifikator untuk Peserta</label>
                                    <input class="civic-input"
                                           name="keterangan"
                                           value="<?= esc($detail['keterangan'] ?? '') ?>"
                                           placeholder="Contoh: Pindai Kartu Keluarga buram pada bagian NIK, mohon unggah ulang.">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="submit" class="btn-civic btn-civic-success">
                                    <i class="fas fa-check-double"></i>
                                    <span>Tetapkan Keputusan Verifikasi</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function(){
    var q = document.getElementById('qSearch');
    var items = Array.prototype.slice.call(document.querySelectorAll('.applicant-item'));
    var filterBtns = Array.prototype.slice.call(document.querySelectorAll('.filter-pill-btn'));
    var activeFilter = 'all';

    function applyFilter() {
        var v = (q ? q.value : '').toLowerCase().trim();
        items.forEach(function(el){
            var matchText = el.getAttribute('data-text').indexOf(v) !== -1;
            var matchSt = (activeFilter === 'all') || (el.getAttribute('data-status') === activeFilter);
            el.style.display = (matchText && matchSt) ? '' : 'none';
        });
    }

    q && q.addEventListener('input', applyFilter);

    filterBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
            filterBtns.forEach(function(b){ b.classList.remove('active'); });
            btn.classList.add('active');
            activeFilter = btn.getAttribute('data-st');
            applyFilter();
        });
    });
})();
</script>
<?= $this->endSection() ?>
