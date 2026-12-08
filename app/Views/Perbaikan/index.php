<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$badgeDoc = function ($s) {
    $x = strtolower(trim($s ?? 'pending'));
    if (in_array($x, ['approved', 'valid'], true)) {
        return ['civic-badge-ok', 'Valid / Disetujui'];
    }
    if (in_array($x, ['rejected', 'invalid'], true)) {
        return ['civic-badge-err', 'Ditolak — Wajib Unggah Ulang'];
    }
    return ['civic-badge-warn', 'Menunggu Pemeriksaan'];
};

$docNames = [
    'KK'     => 'Kartu Keluarga (KK)',
    'AKTA'   => 'Akta Kelahiran',
    'IJAZAH' => 'Ijazah / Surat Keterangan Lulus',
];
?>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="civic-alert civic-alert-warn">
        <i class="fas fa-info-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('pesan')) ?></div>
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <span class="font-mono text-muted-civic" style="font-size:0.78rem;">
            NO. REGISTRASI: <strong style="color:var(--ink);"><?= esc($pendaftaran['no_pendaftaran'] ?? '-') ?></strong>
            &bull; NISN: <strong style="color:var(--ink);"><?= esc($pendaftaran['nisn'] ?? '-') ?></strong>
        </span>
    </div>
    <a href="<?= base_url('validasi') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
        <i class="fas fa-arrow-left"></i>
        <span>Kembali ke Bukti Validasi</span>
    </a>
</div>

<div class="civic-alert civic-alert-info">
    <i class="fas fa-file-upload mt-1"></i>
    <div>
        <strong>Petunjuk Perbaikan Berkas:</strong> Unggah ulang hanya pada dokumen yang berstatus <strong>Ditolak</strong>. Pastikan seluruh tulisan dan nomor dokumen terlihat tajam dalam format PDF, JPG, atau PNG. Setelah diunggah, status berkas otomatis kembali ke antrean verifikasi panitia.
    </div>
</div>

<?php if (!empty($dokumen)): ?>
    <?php foreach ($dokumen as $d): ?>
        <?php
        $rawSt = strtolower(trim($d['status'] ?? 'pending'));
        [$bCls, $bLbl] = $badgeDoc($rawSt);
        $isRejected = in_array($rawSt, ['rejected', 'invalid'], true);
        $jenisCode = strtoupper($d['jenis'] ?? '-');
        ?>
        <div class="civic-sheet mb-3" style="<?= $isRejected ? 'border-left: 4px solid var(--err);' : '' ?>">
            <div class="civic-sheet-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3" style="border-bottom:1px solid var(--line-subtle);">
                    <div>
                        <div class="font-mono text-muted-civic" style="font-size:0.72rem;">DOKUMEN PERSYARATAN &bull; <?= esc($jenisCode) ?></div>
                        <h3 style="font-size:1.05rem; margin:2px 0 0;"><?= esc($docNames[$jenisCode] ?? $jenisCode) ?></h3>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="civic-badge <?= esc($bCls) ?>">
                            <span class="civic-badge-dot"></span>
                            <?= esc($bLbl) ?>
                        </span>
                        <?php if (!empty($d['file_path'])): ?>
                            <a href="<?= base_url('dokumen/view/' . $d['id']) ?>" target="_blank" rel="noopener" class="btn-civic btn-civic-outline btn-civic-sm">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Lihat Berkas Saat Ini</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($isRejected): ?>
                    <form method="post" action="<?= base_url('perbaikan/upload') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_dokumen" value="<?= esc($d['id']) ?>">

                        <div class="row align-items-end">
                            <div class="col-md-8 mb-3 mb-md-0">
                                <label class="civic-label">Pilih Berkas Pengganti (PDF / JPG / PNG) <span class="req">*</span></label>
                                <input class="civic-input" type="file" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn-civic btn-civic-terra" style="width:100%;">
                                    <i class="fas fa-upload"></i>
                                    <span>Unggah Berkas Baru</span>
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-muted-civic" style="font-size:0.86rem;">
                        <i class="fas fa-check-circle mr-1" style="color:var(--ok);"></i>
                        Dokumen ini tidak memerlukan pengunggahan ulang.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="civic-sheet">
        <div class="civic-sheet-body text-center py-5 text-muted-civic">
            Data dokumen pendaftaran belum tersedia.
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
