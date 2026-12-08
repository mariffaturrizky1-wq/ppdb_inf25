<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<style>
  .step-timeline {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .step-row {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px 16px;
    border: 1px solid var(--line);
    border-radius: var(--r-sm);
    background: var(--surface-alt);
  }

  .step-num {
    width: 34px;
    height: 34px;
    border-radius: var(--r-xs);
    background: var(--indigo);
    color: #FFFFFF;
    font-family: var(--font-mono);
    font-weight: 700;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .edaran-item {
    border: 1px solid var(--line);
    border-left: 4px solid var(--indigo);
    border-radius: var(--r-sm);
    background: var(--surface);
    padding: 18px 20px;
    margin-bottom: 14px;
  }
  .edaran-item:last-child {
    margin-bottom: 0;
  }

  .edaran-prose {
    font-size: 0.9rem;
    color: var(--ink-2);
    line-height: 1.7;
  }
  .edaran-prose h1, .edaran-prose h2, .edaran-prose h3, .edaran-prose h4 {
    font-size: 1rem;
    font-weight: 800;
    margin: 12px 0 6px;
    color: var(--ink);
  }
  .edaran-prose ul, .edaran-prose ol {
    padding-left: 1.25rem;
    margin-bottom: 10px;
  }
  .edaran-prose blockquote {
    border-left: 3px solid var(--terracotta);
    background: var(--ochre-soft);
    padding: 10px 14px;
    margin: 10px 0;
    border-radius: 0 4px 4px 0;
  }
</style>

<div class="civic-alert civic-alert-info">
    <i class="fas fa-info-circle mt-1"></i>
    <div>
        <strong>Panduan Peserta:</strong> Pelajari urutan tahapan dan jadwal resmi di bawah ini sebelum mengirim berkas pada menu <a href="<?= base_url('pendaftaran') ?>" style="font-weight:700; text-decoration:underline;">Formulir Pendaftaran</a>.
    </div>
</div>

<div class="row mb-4">
    <!-- ALUR PENDAFTARAN -->
    <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="civic-sheet h-100">
            <div class="civic-sheet-head">
                <h2 class="civic-sheet-title">
                    <i class="fas fa-list-ol" style="color:var(--indigo);"></i>
                    <span>Alur Pendaftaran Resmi</span>
                </h2>
                <span class="civic-badge"><?= count($alur ?? []) ?> Tahap</span>
            </div>
            <div class="civic-sheet-body">
                <?php if (!empty($alur)): ?>
                    <div class="step-timeline">
                        <?php foreach ($alur as $a): ?>
                            <div class="step-row">
                                <div class="step-num"><?= str_pad((string) $a['langkah'], 2, '0', STR_PAD_LEFT) ?></div>
                                <div>
                                    <div style="font-weight:700; color:var(--ink); margin-bottom:2px;"><?= esc($a['judul']) ?></div>
                                    <div class="text-muted-civic" style="font-size:0.84rem;"><?= esc($a['deskripsi']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted-civic mb-0">Data alur pendaftaran belum tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JADWAL PPDB -->
    <div class="col-lg-6">
        <div class="civic-sheet h-100">
            <div class="civic-sheet-head">
                <h2 class="civic-sheet-title">
                    <i class="fas fa-calendar-alt" style="color:var(--terracotta);"></i>
                    <span>Jadwal Pelaksanaan PPDB</span>
                </h2>
                <span class="civic-badge civic-badge-ok">TA 2025/2026</span>
            </div>
            <div class="civic-sheet-body">
                <?php if (!empty($jadwal)): ?>
                    <div class="civic-table-wrap">
                        <table class="civic-table">
                            <thead>
                                <tr>
                                    <th>Tahapan Kegiatan</th>
                                    <th>Rentang Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jadwal as $j): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight:700;"><?= esc($j['kegiatan']) ?></div>
                                            <?php if (!empty($j['keterangan'])): ?>
                                                <div class="text-muted-civic" style="font-size:0.78rem;"><?= esc($j['keterangan']) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-mono" style="font-size:0.8rem; white-space:nowrap;">
                                            <?= date('d M Y', strtotime($j['tanggal_mulai'])) ?>
                                            <?php if (!empty($j['tanggal_selesai']) && $j['tanggal_mulai'] !== $j['tanggal_selesai']): ?>
                                                <br><span class="text-muted-civic">s.d. <?= date('d M Y', strtotime($j['tanggal_selesai'])) ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted-civic mb-0">Jadwal pelaksanaan belum tersedia.</p>
                <?php endif; ?>

                <div class="mt-3 p-3" style="background:var(--ochre-soft); border:1px solid var(--ochre-line); border-radius:var(--r-sm); font-size:0.83rem; color:#6E470B;">
                    <strong>Perhatian:</strong> Pastikan seluruh dokumen yang diunggah tidak buram atau terpotong agar proses verifikasi berjalan lancar pada jadwal verifikasi berkas.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PENGUMUMAN RESMI -->
<div class="civic-sheet">
    <div class="civic-sheet-head">
        <h2 class="civic-sheet-title">
            <i class="fas fa-bullhorn" style="color:var(--indigo);"></i>
            <span>Edaran &amp; Pengumuman Terbaru</span>
        </h2>
    </div>
    <div class="civic-sheet-body">
        <?php if (!empty($pengumuman)): ?>
            <?php foreach ($pengumuman as $p): ?>
                <article class="edaran-item">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <h3 style="font-size:1.05rem; margin:0;"><?= esc($p['judul'] ?? 'Pengumuman') ?></h3>
                        <div class="d-flex align-items-center gap-2">
                            <span class="civic-badge civic-badge-indigo"><?= esc($p['kategori'] ?? 'Resmi') ?></span>
                            <?php if (!empty($p['created_at'])): ?>
                                <span class="font-mono text-muted-civic" style="font-size:0.75rem;">
                                    <?= date('d M Y', strtotime($p['created_at'])) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="edaran-prose">
                        <?php
                        $allowed = '<p><br><b><strong><i><em><u><ul><ol><li><h1><h2><h3><h4><blockquote><a>';
                        echo strip_tags($p['isi'] ?? '', $allowed);
                        ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted-civic mb-0">Belum ada pengumuman resmi.</p>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
