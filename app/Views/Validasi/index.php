<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$statusKey = strtolower(trim($pendaftaran['status'] ?? ''));

$statusMap = [
    'draft'        => ['badge' => 'civic-badge-warn', 'label' => 'Draf Belum Dikirim'],
    'pending'      => ['badge' => 'civic-badge-warn', 'label' => 'Menunggu Verifikasi'],
    'submit'       => ['badge' => 'civic-badge-warn', 'label' => 'Menunggu Verifikasi'],
    'verifikasi'   => ['badge' => 'civic-badge-indigo', 'label' => 'Dalam Pemeriksaan'],
    'terverifikasi'=> ['badge' => 'civic-badge-ok',   'label' => 'Terverifikasi'],
    'diterima'     => ['badge' => 'civic-badge-ok',   'label' => 'Diterima / Lolos Verifikasi'],
    'ditolak'      => ['badge' => 'civic-badge-err',  'label' => 'Perlu Perbaikan / Ditolak'],
];

$picked = $statusMap[$statusKey] ?? [
    'badge' => 'civic-badge-indigo',
    'label' => strtoupper($pendaftaran['status'] ?? 'Status'),
];

$alasanDitolak = $pendaftaran['alasan_admin'] ?? ($pendaftaran['keterangan'] ?? '');

$docBadge = function ($s) {
    $x = strtolower(trim($s ?? 'pending'));
    if (in_array($x, ['approved', 'valid'], true)) {
        return ['civic-badge-ok', 'Valid / Disetujui'];
    }
    if (in_array($x, ['rejected', 'invalid'], true)) {
        return ['civic-badge-err', 'Ditolak / Perlu Perbaikan'];
    }
    return ['civic-badge-warn', 'Menunggu Pemeriksaan'];
};

$perbaikanUrl = base_url('perbaikan');
$showPerbaikan = ($statusKey === 'ditolak');
if (!$showPerbaikan && !empty($dokumen)) {
    foreach ($dokumen as $d) {
        $dx = strtolower(trim($d['status'] ?? 'pending'));
        if (in_array($dx, ['rejected', 'invalid'], true)) {
            $showPerbaikan = true;
            break;
        }
    }
}
?>

<style>
  .dossier-ticket {
    background: var(--surface);
    border: 1px solid var(--line-strong);
    border-top: 4px solid var(--indigo);
    border-radius: var(--r-md);
    overflow: hidden;
    margin-bottom: 22px;
  }

  .ticket-head {
    padding: 20px 24px;
    background: var(--surface-alt);
    border-bottom: 1px solid var(--line);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }

  .reg-number-box {
    background: var(--indigo-soft);
    border: 1px solid var(--indigo-line);
    border-radius: var(--r-sm);
    padding: 12px 16px;
  }

  .data-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px 28px;
  }
  @media (max-width: 767px) {
    .data-grid { grid-template-columns: 1fr; }
  }

  .data-pair {
    padding-bottom: 10px;
    border-bottom: 1px dashed var(--line-subtle);
  }
  .data-pair-lbl {
    font-family: var(--font-mono);
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ink-muted);
    margin-bottom: 2px;
  }
  .data-pair-val {
    font-weight: 700;
    color: var(--ink);
    font-size: 0.94rem;
  }
</style>

<?php if (session()->getFlashdata('success')): ?>
    <div class="civic-alert civic-alert-ok no-print">
        <i class="fas fa-check-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('success')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="civic-alert civic-alert-info no-print">
        <i class="fas fa-info-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('pesan')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="civic-alert civic-alert-warn no-print">
        <i class="fas fa-exclamation-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('error')) ?></div>
    </div>
<?php endif; ?>

<!-- ACTION TOOLBAR -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 no-print">
    <div class="text-muted-civic" style="font-size:0.86rem;">
        Simpan atau cetak halaman ini sebagai tanda bukti pendaftaran resmi Anda.
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" onclick="window.print()">
            <i class="fas fa-print"></i>
            <span>Cetak Bukti Pendaftaran</span>
        </button>
        <a href="<?= base_url('validasi') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
            <i class="fas fa-sync-alt"></i>
            <span>Segarkan Status</span>
        </a>
        <?php if ($showPerbaikan): ?>
            <a href="<?= $perbaikanUrl ?>" class="btn-civic btn-civic-terra btn-civic-sm">
                <i class="fas fa-upload"></i>
                <span>Perbaiki Dokumen</span>
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- OFFICIAL REGISTRATION DOSSIER -->
<div class="dossier-ticket">
    <div class="ticket-head">
        <div>
            <div class="font-mono text-muted-civic" style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.06em;">
                Tanda Bukti Pendaftaran PPDB SMA Kabupaten Brebes
            </div>
            <h2 style="font-size:1.25rem; margin:3px 0 0;"><?= esc($pendaftaran['nama_lengkap'] ?? '-') ?></h2>
        </div>

        <span class="civic-badge <?= esc($picked['badge']) ?>" style="font-size:0.78rem; padding:6px 12px;">
            <span class="civic-badge-dot"></span>
            <?= esc($picked['label']) ?>
        </span>
    </div>

    <div style="padding: 24px;">
        <div class="row align-items-center mb-4">
            <div class="col-md-7 mb-3 mb-md-0">
                <div class="reg-number-box">
                    <div class="font-mono" style="font-size:0.7rem; color:var(--indigo); text-transform:uppercase; font-weight:700;">
                        Nomor Registrasi Resmi
                    </div>
                    <div class="font-mono" style="font-size:1.25rem; font-weight:800; color:var(--ink); letter-spacing:0.02em;">
                        <?= esc($pendaftaran['no_pendaftaran'] ?? '-') ?>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-right">
                <div class="font-mono text-muted-civic" style="font-size:0.74rem;">WAKTU PENGAJUAN</div>
                <div class="font-mono fw-bold" style="font-size:0.9rem;">
                    <?= !empty($pendaftaran['created_at']) ? date('d M Y, H:i', strtotime($pendaftaran['created_at'])) . ' WIB' : esc($pendaftaran['tanggal_daftar'] ?? '-') ?>
                </div>
            </div>
        </div>

        <div class="data-grid">
            <div class="data-pair">
                <div class="data-pair-lbl">NISN Peserta</div>
                <div class="data-pair-val font-mono"><?= esc($pendaftaran['nisn'] ?? '-') ?></div>
            </div>

            <div class="data-pair">
                <div class="data-pair-lbl">Sekolah Asal (SMP / MTs)</div>
                <div class="data-pair-val"><?= esc($pendaftaran['asal_sekolah'] ?? '-') ?></div>
            </div>

            <div class="data-pair">
                <div class="data-pair-lbl">Jalur Seleksi &amp; Nilai Rapor</div>
                <div class="data-pair-val">
                    <?= esc($pendaftaran['nama_jalur'] ?? 'Jalur #' . ($pendaftaran['jalur_id'] ?? '-')) ?>
                    &bull; <span class="font-mono"><?= esc($pendaftaran['nilai_rata_rata'] ?? '-') ?></span>
                </div>
            </div>

            <div class="data-pair">
                <div class="data-pair-lbl">Alamat Domisili</div>
                <div class="data-pair-val">
                    <?= esc($pendaftaran['alamat'] ?? '-') ?>
                    <?php if (!empty($pendaftaran['nama_desa']) || !empty($pendaftaran['nama_kecamatan'])): ?>
                        <span class="text-muted-civic" style="font-weight:500;">
                            (<?= esc(trim(($pendaftaran['nama_desa'] ?? '') . ', Kec. ' . ($pendaftaran['nama_kecamatan'] ?? ''), ', ')) ?>)
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="data-pair">
                <div class="data-pair-lbl">Sekolah Pilihan Pertama</div>
                <div class="data-pair-val" style="color:var(--indigo);">
                    <?= esc(trim($pendaftaran['sekolah_pilihan1'] ?? ('Sekolah #' . ($pendaftaran['id_sekolah'] ?? '-')))) ?>
                </div>
            </div>

            <div class="data-pair">
                <div class="data-pair-lbl">Sekolah Pilihan Kedua</div>
                <div class="data-pair-val">
                    <?= !empty($pendaftaran['sekolah_pilihan2']) ? esc(trim($pendaftaran['sekolah_pilihan2'])) : '— Tidak Memilih —' ?>
                </div>
            </div>
        </div>

        <?php if ($statusKey === 'ditolak' || !empty($alasanDitolak)): ?>
            <div class="mt-4 p-3" style="background:var(--err-bg); border:1px solid var(--err-line); border-left:4px solid var(--err); border-radius:var(--r-sm);">
                <div style="font-weight:800; color:var(--err); margin-bottom:4px;">
                    <i class="fas fa-exclamation-circle mr-1"></i> Catatan Verifikator / Alasan Perbaikan
                </div>
                <div style="font-size:0.9rem; color:#7F1911; margin-bottom:<?= $showPerbaikan ? '12px' : '0' ?>;">
                    <?= esc($alasanDitolak ?: 'Terdapat berkas persyaratan yang belum memenuhi ketentuan. Silakan periksa tabel dokumen di bawah dan unggah ulang berkas yang ditolak.') ?>
                </div>
                <?php if ($showPerbaikan): ?>
                    <div class="d-flex flex-wrap gap-2 no-print">
                        <a href="<?= $perbaikanUrl ?>" class="btn-civic btn-civic-terra btn-civic-sm">
                            <i class="fas fa-upload"></i>
                            <span>Unggah Ulang Berkas Sekarang</span>
                        </a>
                        <a href="<?= base_url('contact') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
                            <span>Hubungi Panitia</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- TABEL VERIFIKASI DOKUMEN -->
<div class="civic-sheet mb-4">
    <div class="civic-sheet-head">
        <h3 class="civic-sheet-title">
            <i class="fas fa-folder-open" style="color:var(--indigo);"></i>
            <span>Rincian Verifikasi Berkas Persyaratan</span>
        </h3>
        <?php if ($showPerbaikan): ?>
            <a href="<?= $perbaikanUrl ?>" class="btn-civic btn-civic-terra btn-civic-sm no-print">
                <i class="fas fa-edit"></i>
                <span>Halaman Perbaikan</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="p-0">
        <div class="civic-table-wrap" style="border:none; border-radius:0;">
            <table class="civic-table">
                <thead>
                    <tr>
                        <th style="width:36%;">Jenis Dokumen</th>
                        <th style="width:34%;">Status Pemeriksaan</th>
                        <th style="width:30%; text-align:right;" class="no-print">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dokumen)): ?>
                        <?php foreach ($dokumen as $d): ?>
                            <?php
                            [$bCls, $bLbl] = $docBadge($d['status'] ?? 'pending');
                            $isRej = in_array(strtolower(trim($d['status'] ?? 'pending')), ['rejected', 'invalid'], true);
                            $docNames = [
                                'KK'     => 'Kartu Keluarga (KK)',
                                'AKTA'   => 'Akta Kelahiran',
                                'IJAZAH' => 'Ijazah / Surat Keterangan Lulus',
                            ];
                            $jenisCode = strtoupper($d['jenis'] ?? '-');
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight:700;"><?= esc($docNames[$jenisCode] ?? $jenisCode) ?></div>
                                    <div class="font-mono text-muted-civic" style="font-size:0.74rem;">KODE: <?= esc($jenisCode) ?></div>
                                </td>
                                <td>
                                    <span class="civic-badge <?= esc($bCls) ?>">
                                        <span class="civic-badge-dot"></span>
                                        <?= esc($bLbl) ?>
                                    </span>
                                </td>
                                <td style="text-align:right;" class="no-print">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <?php if (!empty($d['file_path'])): ?>
                                            <a href="<?= base_url('dokumen/view/' . $d['id']) ?>" target="_blank" rel="noopener" class="btn-civic btn-civic-outline btn-civic-sm">
                                                <i class="fas fa-external-link-alt"></i>
                                                <span>Lihat Berkas</span>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($isRej): ?>
                                            <a href="<?= $perbaikanUrl ?>" class="btn-civic btn-civic-terra btn-civic-sm">
                                                <i class="fas fa-upload"></i>
                                                <span>Unggah Ulang</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted-civic py-4">Belum ada berkas terunggah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- RIWAYAT LOG PROSES -->
<div class="civic-sheet">
    <div class="civic-sheet-head">
        <h3 class="civic-sheet-title">
            <i class="fas fa-history" style="color:var(--ink-muted);"></i>
            <span>Catatan Riwayat Aktivitas Berkas</span>
        </h3>
    </div>
    <div class="p-0">
        <div class="civic-table-wrap" style="border:none; border-radius:0;">
            <table class="civic-table">
                <thead>
                    <tr>
                        <th style="width:240px;">Waktu Tercatat</th>
                        <th>Keterangan Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($log)): ?>
                        <?php foreach ($log as $l): ?>
                            <tr>
                                <td class="font-mono" style="font-size:0.8rem; color:var(--ink-muted);">
                                    <?= !empty($l['waktu']) ? date('d M Y, H:i:s', strtotime($l['waktu'])) : '-' ?>
                                </td>
                                <td style="font-weight:600;"><?= esc($l['aksi'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted-civic py-4">Belum ada catatan riwayat proses.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
