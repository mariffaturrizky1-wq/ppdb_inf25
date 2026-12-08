<?= $this->extend('template/template-frontend') ?>
<?= $this->section('content') ?>

<style>
  .home-masthead {
    background-color: var(--surface);
    border-bottom: 1px solid var(--line);
    padding: 48px 0 52px;
  }

  .masthead-headline {
    font-size: clamp(2rem, 3.6vw, 2.95rem);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.03em;
    color: var(--ink);
    margin-bottom: 18px;
  }

  .masthead-headline em {
    font-family: var(--font-serif);
    font-style: italic;
    font-weight: 500;
    color: var(--indigo);
  }

  .masthead-lead {
    font-size: 1.04rem;
    color: var(--ink-muted);
    max-width: 58ch;
    line-height: 1.7;
    margin-bottom: 28px;
  }

  .ledger-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    background: var(--surface-alt);
    overflow: hidden;
    margin-top: 34px;
  }

  .ledger-cell {
    padding: 16px 18px;
    border-right: 1px solid var(--line);
  }
  .ledger-cell:last-child {
    border-right: none;
  }

  .ledger-num {
    font-family: var(--font-mono);
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.15;
  }

  .ledger-lbl {
    font-size: 0.76rem;
    color: var(--ink-muted);
    font-weight: 600;
    margin-top: 4px;
  }

  @media (max-width: 767px) {
    .ledger-strip {
      grid-template-columns: repeat(2, 1fr);
    }
    .ledger-cell:nth-child(2) {
      border-right: none;
    }
    .ledger-cell:nth-child(1),
    .ledger-cell:nth-child(2) {
      border-bottom: 1px solid var(--line);
    }
  }

  /* Right editorial dossier card */
  .dossier-frame {
    background: var(--paper);
    border: 1px solid var(--line-strong);
    border-radius: var(--r-md);
    overflow: hidden;
  }

  .dossier-photo {
    position: relative;
    height: 190px;
    overflow: hidden;
    border-bottom: 1px solid var(--line);
    background: var(--indigo-deep);
  }

  .dossier-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.88;
  }

  .dossier-photo-caption {
    position: absolute;
    left: 14px;
    bottom: 12px;
    background: rgba(11, 33, 66, 0.88);
    color: #FFFFFF;
    padding: 4px 10px;
    border-radius: var(--r-xs);
    font-family: var(--font-mono);
    font-size: 0.7rem;
    letter-spacing: 0.05em;
  }

  .schedule-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px dashed var(--line);
    font-size: 0.85rem;
  }
  .schedule-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  /* Pathway Architectural Matrix */
  .pathway-matrix {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    background: var(--surface);
    overflow: hidden;
  }

  .pathway-col {
    padding: 26px 22px;
    border-right: 1px solid var(--line);
    display: flex;
    flex-direction: column;
    transition: background-color 0.15s ease;
  }
  .pathway-col:last-child {
    border-right: none;
  }
  .pathway-col:hover {
    background-color: var(--surface-alt);
  }

  .pathway-index {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--terracotta);
    letter-spacing: 0.06em;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .pathway-title {
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--ink);
    margin-bottom: 8px;
  }

  .pathway-desc {
    font-size: 0.86rem;
    color: var(--ink-muted);
    line-height: 1.6;
    margin-bottom: 16px;
    flex: 1;
  }

  .pathway-req {
    font-family: var(--font-mono);
    font-size: 0.72rem;
    color: var(--ink-2);
    padding-top: 12px;
    border-top: 1px solid var(--line-subtle);
  }

  @media (max-width: 991px) {
    .pathway-matrix {
      grid-template-columns: repeat(2, 1fr);
    }
    .pathway-col:nth-child(2) {
      border-right: none;
    }
    .pathway-col:nth-child(1),
    .pathway-col:nth-child(2) {
      border-bottom: 1px solid var(--line);
    }
  }
  @media (max-width: 575px) {
    .pathway-matrix {
      grid-template-columns: 1fr;
    }
    .pathway-col {
      border-right: none !important;
      border-bottom: 1px solid var(--line);
    }
    .pathway-col:last-child {
      border-bottom: none;
    }
  }

  /* Process Steps */
  .alur-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }
  @media (max-width: 991px) {
    .alur-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 575px) {
    .alur-grid { grid-template-columns: 1fr; }
  }

  .alur-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    padding: 20px;
    display: flex;
    gap: 14px;
    align-items: flex-start;
  }

  .alur-step-no {
    font-family: var(--font-serif);
    font-size: 1.65rem;
    font-weight: 600;
    line-height: 1;
    color: var(--indigo);
    min-width: 32px;
    padding-top: 2px;
  }
</style>

<!-- MASTHEAD -->
<section class="home-masthead">
    <div class="civic-container">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0 pr-lg-5">
                <div class="civic-kicker">Penerimaan Peserta Didik Baru 2025/2026</div>
                <h1 class="masthead-headline">
                    Seleksi Terpadu SMA &amp; MA Wilayah <em>Kabupaten Brebes</em>
                </h1>
                <p class="masthead-lead">
                    Portal pendaftaran daring resmi bagi calon peserta didik baru jenjang Sekolah Menengah Atas. Seluruh tahapan registrasi, unggah dokumen persyaratan, hingga pemantauan hasil verifikasi tercatat secara transparan dan terukur.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <?php if (session()->get('login')): ?>
                        <a href="<?= (session()->get('level') === 'admin') ? base_url('admin') : base_url('pendaftaran') ?>" class="btn-civic btn-civic-primary btn-civic-lg">
                            <i class="fas fa-arrow-right"></i>
                            <span><?= (session()->get('level') === 'admin') ? 'Buka Panel Admin' : 'Lanjutkan Pendaftaran' ?></span>
                        </a>
                        <a href="<?= (session()->get('level') === 'admin') ? base_url('admin/validasi') : base_url('validasi') ?>" class="btn-civic btn-civic-outline btn-civic-lg">
                            <span>Cek Status Validasi</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('auth/daftar') ?>" class="btn-civic btn-civic-primary btn-civic-lg">
                            <i class="fas fa-user-plus"></i>
                            <span>Buat Akun Peserta</span>
                        </a>
                        <a href="<?= base_url('auth/login') ?>" class="btn-civic btn-civic-outline btn-civic-lg">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Masuk Akun</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- LIVE LEDGER METRICS -->
                <div class="ledger-strip">
                    <div class="ledger-cell">
                        <div class="ledger-num"><?= number_format((int) ($totalSekolah ?? 0)) ?></div>
                        <div class="ledger-lbl">Sekolah Terdaftar</div>
                    </div>
                    <div class="ledger-cell">
                        <div class="ledger-num"><?= number_format((int) ($totalKuota ?? 0)) ?></div>
                        <div class="ledger-lbl">Total Daya Tampung</div>
                    </div>
                    <div class="ledger-cell">
                        <div class="ledger-num"><?= number_format((int) ($totalPendaftar ?? 0)) ?></div>
                        <div class="ledger-lbl">Pendaftar Masuk</div>
                    </div>
                    <div class="ledger-cell">
                        <div class="ledger-num" style="color:var(--ok);">GRATIS</div>
                        <div class="ledger-lbl">Tanpa Biaya Seleksi</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: OFFICIAL SCHEDULE LEDGER -->
            <div class="col-lg-5">
                <div class="dossier-frame">
                    <div class="dossier-photo">
                        <img src="<?= base_url('ppdb/ppdb1.jpg') ?>" alt="Kegiatan Akademik SMA Kabupaten Brebes">
                        <span class="dossier-photo-caption">WILAYAH KABUPATEN BREBES • JAWA TENGAH</span>
                    </div>
                    <div style="padding: 20px 22px; background: var(--surface);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="font-mono" style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--indigo);">
                                Agenda &amp; Jadwal Pelaksanaan
                            </span>
                            <span class="civic-badge civic-badge-ok">
                                <span class="civic-badge-dot"></span> Aktif
                            </span>
                        </div>

                        <?php if (!empty($jadwal)): ?>
                            <?php foreach ($jadwal as $j): ?>
                                <div class="schedule-row">
                                    <div>
                                        <div style="font-weight:700; color:var(--ink);"><?= esc($j['kegiatan']) ?></div>
                                        <?php if (!empty($j['keterangan'])): ?>
                                            <div style="font-size:0.78rem; color:var(--ink-muted);"><?= esc($j['keterangan']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="font-mono text-right" style="font-size:0.76rem; color:var(--ink-2); white-space:nowrap;">
                                        <?= date('d M Y', strtotime($j['tanggal_mulai'])) ?>
                                        <?php if (!empty($j['tanggal_selesai']) && $j['tanggal_selesai'] !== $j['tanggal_mulai']): ?>
                                            <br><span style="color:var(--ink-muted);">s.d. <?= date('d M Y', strtotime($j['tanggal_selesai'])) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted-civic small py-2">Jadwal resmi mengacu pada pengumuman Dinas Pendidikan.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: 4 JALUR SELEKSI -->
<section style="padding: 56px 0 28px;">
    <div class="civic-container">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4">
            <div>
                <div class="civic-kicker">Skema Penerimaan</div>
                <h2 style="font-size:1.65rem; margin-bottom:4px;">Empat Jalur Seleksi Resmi</h2>
                <p class="text-muted-civic mb-0">Pilih jalur pendaftaran yang paling sesuai dengan domisili dan kualifikasi dokumen Anda.</p>
            </div>
        </div>

        <div class="pathway-matrix">
            <div class="pathway-col">
                <div class="pathway-index">
                    <span>JALUR 01</span>
                    <i class="fas fa-map-marked-alt" style="color:var(--indigo);"></i>
                </div>
                <div class="pathway-title">Zonasi Domisili</div>
                <div class="pathway-desc">
                    Diperuntukkan bagi calon peserta didik yang berdomisili di dalam wilayah zonasi yang ditetapkan Pemerintah Daerah berdasarkan alamat Kartu Keluarga.
                </div>
                <div class="pathway-req">DOKUMEN UTAMA: KK &bull; AKTA &bull; SKL/IJAZAH</div>
            </div>

            <div class="pathway-col">
                <div class="pathway-index">
                    <span>JALUR 02</span>
                    <i class="fas fa-hands-helping" style="color:var(--indigo);"></i>
                </div>
                <div class="pathway-title">Afirmasi</div>
                <div class="pathway-desc">
                    Dikhususkan bagi peserta didik dari keluarga ekonomi tidak mampu serta penyandang disabilitas yang terdaftar dalam basis data terpadu pemerintah.
                </div>
                <div class="pathway-req">DOKUMEN UTAMA: KIP/PKH/DTKS &bull; KK</div>
            </div>

            <div class="pathway-col">
                <div class="pathway-index">
                    <span>JALUR 03</span>
                    <i class="fas fa-award" style="color:var(--indigo);"></i>
                </div>
                <div class="pathway-title">Prestasi</div>
                <div class="pathway-desc">
                    Seleksi berdasarkan nilai rata-rata rapor semester berjalan serta pencapaian prestasi akademik maupun non-akademik berjenjang.
                </div>
                <div class="pathway-req">DOKUMEN UTAMA: RAPOR &bull; PIAGAM PRESTASI</div>
            </div>

            <div class="pathway-col">
                <div class="pathway-index">
                    <span>JALUR 04</span>
                    <i class="fas fa-briefcase" style="color:var(--indigo);"></i>
                </div>
                <div class="pathway-title">Perpindahan Tugas</div>
                <div class="pathway-desc">
                    Memfasilitasi peserta didik yang mengikuti perpindahan tempat penugasan resmi orang tua atau wali dari instansi/lembaga terkait.
                </div>
                <div class="pathway-req">DOKUMEN UTAMA: SK MUTASI ORANG TUA</div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: ALUR PENDAFTARAN -->
<?php if (!empty($alur)): ?>
<section style="padding: 28px 0;">
    <div class="civic-container">
        <div class="mb-4">
            <div class="civic-kicker">Prosedur Baku</div>
            <h2 style="font-size:1.65rem; margin-bottom:4px;">Tahapan Pendaftaran Daring</h2>
            <p class="text-muted-civic mb-0">Ikuti enam langkah berurutan dari pembuatan akun hingga pengumuman seleksi.</p>
        </div>

        <div class="alur-grid">
            <?php foreach ($alur as $a): ?>
                <div class="alur-card">
                    <div class="alur-step-no"><?= str_pad((string) $a['langkah'], 2, '0', STR_PAD_LEFT) ?></div>
                    <div>
                        <div style="font-weight:700; font-size:0.98rem; color:var(--ink); margin-bottom:3px;">
                            <?= esc($a['judul']) ?>
                        </div>
                        <div style="font-size:0.86rem; color:var(--ink-muted); line-height:1.55;">
                            <?= esc($a['deskripsi']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SECTION: DAYA TAMPUNG SEKOLAH & PENGUMUMAN TERBARU -->
<section style="padding: 28px 0 16px;">
    <div class="civic-container">
        <div class="row">
            <!-- SAMPLE KUOTA SEKOLAH -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="civic-sheet h-100">
                    <div class="civic-sheet-head">
                        <h3 class="civic-sheet-title">
                            <i class="fas fa-school" style="color:var(--indigo);"></i>
                            <span>Daya Tampung Sekolah Wilayah Brebes</span>
                        </h3>
                        <span class="civic-badge">Top <?= count($sekolahList ?? []) ?> Kuota</span>
                    </div>
                    <div class="p-0">
                        <div class="civic-table-wrap" style="border:none; border-radius:0;">
                            <table class="civic-table">
                                <thead>
                                    <tr>
                                        <th>Satuan Pendidikan</th>
                                        <th>Lokasi / Kecamatan</th>
                                        <th style="text-align:right;">Kuota</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($sekolahList)): ?>
                                        <?php foreach ($sekolahList as $s): ?>
                                            <tr>
                                                <td style="font-weight:700;"><?= esc(trim($s['nama_sekolah'])) ?></td>
                                                <td class="text-muted-civic" style="font-size:0.82rem;">
                                                    <?= esc(mb_strimwidth(trim($s['alamat']), 0, 48, '...')) ?>
                                                </td>
                                                <td class="font-mono" style="text-align:right; font-weight:700; color:var(--indigo);">
                                                    <?= number_format((int) $s['kuota']) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center text-muted-civic py-4">Belum ada data sekolah.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PENGUMUMAN TERBARU -->
            <div class="col-lg-5">
                <div class="civic-sheet h-100">
                    <div class="civic-sheet-head">
                        <h3 class="civic-sheet-title">
                            <i class="fas fa-bullhorn" style="color:var(--terracotta);"></i>
                            <span>Pengumuman Resmi</span>
                        </h3>
                        <a href="<?= base_url('pengumuman') ?>" class="font-mono" style="font-size:0.75rem; font-weight:700;">
                            SEMUA &rarr;
                        </a>
                    </div>
                    <div class="civic-sheet-body">
                        <?php if (!empty($pengumuman)): ?>
                            <?php foreach ($pengumuman as $idx => $p): ?>
                                <div style="<?= $idx > 0 ? 'padding-top:16px; margin-top:16px; border-top:1px solid var(--line-subtle);' : '' ?>">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="civic-badge civic-badge-indigo"><?= esc($p['kategori'] ?? 'Umum') ?></span>
                                        <span class="font-mono text-muted-civic" style="font-size:0.74rem;">
                                            <?= !empty($p['created_at']) ? date('d M Y', strtotime($p['created_at'])) : '-' ?>
                                        </span>
                                    </div>
                                    <a href="<?= base_url('pengumuman/' . $p['slug']) ?>" style="display:block; font-weight:700; font-size:0.96rem; color:var(--ink); margin: 6px 0 4px;">
                                        <?= esc($p['judul']) ?>
                                    </a>
                                    <p class="text-muted-civic mb-0" style="font-size:0.84rem; line-height:1.55;">
                                        <?= esc(mb_strimwidth((string) ($p['ringkasan'] ?? ''), 0, 120, '...')) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted-civic py-4 text-center">Belum ada pengumuman aktif.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
