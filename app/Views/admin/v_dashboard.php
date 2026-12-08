<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$statusBadge = function ($st) {
    $s = strtolower(trim((string) $st));
    if ($s === 'diterima') {
        return ['civic-badge-ok', 'Diterima'];
    }
    if ($s === 'ditolak') {
        return ['civic-badge-err', 'Ditolak'];
    }
    return ['civic-badge-warn', 'Menunggu'];
};
?>

<!-- KPI ROW -->
<div class="row mb-4">
    <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="civic-kpi">
            <div class="civic-kpi-top">
                <span class="civic-kpi-label">Total Pendaftar</span>
                <div class="civic-kpi-icon"><i class="fas fa-users"></i></div>
            </div>
            <div class="civic-kpi-val"><?= number_format((int) ($totalPendaftar ?? 0)) ?></div>
            <div class="civic-kpi-foot">
                <span style="color:var(--ok); font-weight:700;"><?= (int) ($diterimaPendaftar ?? 0) ?> diterima</span>
                &bull;
                <span style="color:var(--err); font-weight:700;"><?= (int) ($ditolakPendaftar ?? 0) ?> ditolak</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="civic-kpi" style="border-top: 3px solid var(--terracotta);">
            <div class="civic-kpi-top">
                <span class="civic-kpi-label">Antrean Verifikasi</span>
                <div class="civic-kpi-icon" style="color:var(--terracotta);"><i class="fas fa-hourglass-half"></i></div>
            </div>
            <div class="civic-kpi-val"><?= number_format((int) ($pendingPendaftar ?? 0)) ?></div>
            <div class="civic-kpi-foot">
                <a href="<?= base_url('admin/validasi') ?>" style="font-weight:700;">Buka Meja Verifikasi &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 mb-3 mb-sm-0">
        <div class="civic-kpi">
            <div class="civic-kpi-top">
                <span class="civic-kpi-label">Sekolah &amp; Kuota</span>
                <div class="civic-kpi-icon"><i class="fas fa-school"></i></div>
            </div>
            <div class="civic-kpi-val"><?= number_format((int) ($totalSekolah ?? 0)) ?></div>
            <div class="civic-kpi-foot">
                Daya tampung: <strong class="font-mono"><?= number_format((int) ($totalKuota ?? 0)) ?></strong> kursi
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="civic-kpi">
            <div class="civic-kpi-top">
                <span class="civic-kpi-label">Edaran &amp; Evaluasi</span>
                <div class="civic-kpi-icon"><i class="fas fa-bullhorn"></i></div>
            </div>
            <div class="civic-kpi-val"><?= (int) ($aktifPengumuman ?? 0) ?> <span style="font-size:0.95rem; font-weight:500; color:var(--ink-muted);">/ <?= (int) ($totalPengumuman ?? 0) ?></span></div>
            <div class="civic-kpi-foot">
                Masukan masyarakat: <strong class="font-mono"><?= (int) ($totalFeedback ?? 0) ?></strong> laporan
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- PENDAFTAR TERBARU -->
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="civic-sheet h-100">
            <div class="civic-sheet-head">
                <h2 class="civic-sheet-title">
                    <i class="fas fa-user-check" style="color:var(--indigo);"></i>
                    <span>Berkas Pendaftar Terbaru</span>
                </h2>
                <a href="<?= base_url('admin/validasi') ?>" class="btn-civic btn-civic-primary btn-civic-sm">
                    <span>Kelola Semua Berkas</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="p-0">
                <div class="civic-table-wrap" style="border:none; border-radius:0;">
                    <table class="civic-table">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Sekolah Tujuan 1</th>
                                <th>Jalur / Nilai</th>
                                <th>Status</th>
                                <th style="text-align:right;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pendaftarTerbaru)): ?>
                                <?php foreach ($pendaftarTerbaru as $r): ?>
                                    <?php [$bCls, $bLbl] = $statusBadge($r['status'] ?? 'submit'); ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight:700;"><?= esc($r['nama_lengkap']) ?></div>
                                            <div class="font-mono text-muted-civic" style="font-size:0.74rem;">
                                                NISN: <?= esc($r['nisn']) ?>
                                            </div>
                                        </td>
                                        <td style="font-size:0.84rem; font-weight:600;">
                                            <?= esc(trim($r['nama_sekolah'] ?? ('#' . ($r['id_sekolah'] ?? '-')))) ?>
                                        </td>
                                        <td>
                                            <span class="civic-badge"><?= esc($r['nama_jalur'] ?? '-') ?></span>
                                            <span class="font-mono ml-1" style="font-size:0.78rem; font-weight:700;">
                                                <?= esc($r['nilai_rata_rata'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="civic-badge <?= esc($bCls) ?>">
                                                <span class="civic-badge-dot"></span>
                                                <?= esc($bLbl) ?>
                                            </span>
                                        </td>
                                        <td style="text-align:right;">
                                            <a href="<?= base_url('admin/validasi?id=' . $r['id_pendaftaran']) ?>" class="btn-civic btn-civic-outline btn-civic-sm">
                                                Periksa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted-civic py-5">
                                        Belum ada berkas pendaftaran peserta yang masuk.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- AKSI CEPAT & PENGUMUMAN -->
    <div class="col-lg-4">
        <div class="civic-sheet mb-4">
            <div class="civic-sheet-head">
                <h3 class="civic-sheet-title">
                    <i class="fas fa-sliders-h" style="color:var(--terracotta);"></i>
                    <span>Navigasi Cepat Operator</span>
                </h3>
            </div>
            <div class="civic-sheet-body d-flex flex-column gap-2">
                <a href="<?= base_url('admin/validasi') ?>" class="btn-civic btn-civic-primary" style="justify-content:flex-start;">
                    <i class="fas fa-user-check" style="width:20px;"></i>
                    <span>Verifikasi Berkas Pendaftar</span>
                </a>
                <a href="<?= base_url('sekolah') ?>" class="btn-civic btn-civic-outline" style="justify-content:flex-start;">
                    <i class="fas fa-school" style="width:20px;"></i>
                    <span>Kelola Data Sekolah &amp; Kuota</span>
                </a>
                <a href="<?= base_url('admin/feedback') ?>" class="btn-civic btn-civic-outline" style="justify-content:flex-start;">
                    <i class="fas fa-inbox" style="width:20px;"></i>
                    <span>Kotak Masuk Evaluasi Publik</span>
                </a>
                <a href="<?= base_url('pengumuman') ?>" class="btn-civic btn-civic-outline" style="justify-content:flex-start;">
                    <i class="fas fa-bullhorn" style="width:20px;"></i>
                    <span>Tinjau Halaman Pengumuman</span>
                </a>
            </div>
        </div>

        <div class="civic-sheet">
            <div class="civic-sheet-head">
                <h3 class="civic-sheet-title">
                    <i class="fas fa-newspaper" style="color:var(--indigo);"></i>
                    <span>Edaran Publik Terbaru</span>
                </h3>
            </div>
            <div class="civic-sheet-body">
                <?php if (!empty($pengumumanTerbaru)): ?>
                    <?php foreach ($pengumumanTerbaru as $i => $p): ?>
                        <div style="<?= $i > 0 ? 'margin-top:12px; padding-top:12px; border-top:1px dashed var(--line-subtle);' : '' ?>">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <span class="civic-badge civic-badge-indigo"><?= esc($p['kategori'] ?? 'Umum') ?></span>
                                <span class="font-mono text-muted-civic" style="font-size:0.72rem;">
                                    <?= !empty($p['created_at']) ? date('d M Y', strtotime($p['created_at'])) : '-' ?>
                                </span>
                            </div>
                            <a href="<?= base_url('pengumuman/' . $p['slug']) ?>" style="font-weight:700; font-size:0.88rem; color:var(--ink); display:block;">
                                <?= esc($p['judul']) ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-muted-civic small">Belum ada pengumuman.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
