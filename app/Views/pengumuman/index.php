<?= $this->extend('template/template-frontend') ?>
<?= $this->section('content') ?>

<style>
  .ann-header {
    background: var(--surface);
    border-bottom: 1px solid var(--line);
    padding: 38px 0 32px;
  }

  .filter-bar {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    padding: 18px 20px;
    margin-bottom: 24px;
  }

  .cat-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid var(--line-subtle);
  }

  .cat-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: var(--r-sm);
    border: 1px solid var(--line);
    background: var(--surface-alt);
    color: var(--ink-2);
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.15s ease;
  }
  .cat-tab:hover {
    border-color: var(--indigo);
    color: var(--indigo);
  }
  .cat-tab.active {
    background: var(--indigo);
    border-color: var(--indigo);
    color: #FFFFFF;
  }

  .bulletin-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
  @media (max-width: 991px) {
    .bulletin-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 640px) {
    .bulletin-grid { grid-template-columns: 1fr; }
  }

  .bulletin-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .bulletin-card:hover {
    border-color: var(--indigo-line);
    box-shadow: var(--shadow-sm);
  }
  .bulletin-card.featured {
    border-top: 3px solid var(--terracotta);
  }

  .bulletin-body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .bulletin-title {
    font-size: 1.06rem;
    font-weight: 800;
    color: var(--ink);
    line-height: 1.35;
    margin: 12px 0 8px;
  }

  .bulletin-excerpt {
    font-size: 0.875rem;
    color: var(--ink-muted);
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 18px;
    flex: 1;
  }

  .bulletin-foot {
    padding-top: 14px;
    border-top: 1px solid var(--line-subtle);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
</style>

<section class="ann-header">
    <div class="civic-container">
        <div class="civic-kicker">Arsip &amp; Maklumat Resmi</div>
        <h1 style="font-size:2rem; margin-bottom:6px;">Pengumuman PPDB</h1>
        <p class="text-muted-civic mb-0" style="max-width:64ch;">
            Edaran resmi, perubahan jadwal, serta hasil seleksi Penerimaan Peserta Didik Baru SMA Wilayah Kabupaten Brebes Tahun Ajaran 2025/2026.
        </p>
    </div>
</section>

<section style="padding: 32px 0 16px;">
    <div class="civic-container">

        <!-- FILTER & SEARCH -->
        <div class="filter-bar">
            <form method="get" action="<?= base_url('pengumuman') ?>" class="row align-items-center">
                <div class="col-12 col-lg-6 mb-2 mb-lg-0">
                    <input
                        class="civic-input"
                        type="search"
                        name="q"
                        value="<?= esc($q ?? '') ?>"
                        placeholder="Cari judul, ringkasan, atau kata kunci pengumuman..."
                    >
                </div>

                <div class="col-7 col-lg-3 mb-2 mb-lg-0">
                    <select class="civic-select" name="sort">
                        <option value="terbaru" <?= ($sort ?? 'terbaru') === 'terbaru' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                        <option value="terlama" <?= ($sort ?? '') === 'terlama' ? 'selected' : '' ?>>Urutkan: Terlama</option>
                        <option value="aktif"   <?= ($sort ?? '') === 'aktif' ? 'selected' : '' ?>>Status Aktif Utama</option>
                    </select>
                </div>

                <div class="col-5 col-lg-3">
                    <button class="btn-civic btn-civic-primary" type="submit" style="width:100%;">
                        <i class="fas fa-search"></i>
                        <span>Terapkan</span>
                    </button>
                </div>

                <input type="hidden" name="kategori" value="<?= esc($kategori ?? 'Semua') ?>">
            </form>

            <?php $active = $kategori ?? 'Semua'; ?>
            <div class="cat-tabs">
                <?php foreach (['Semua', 'PPDB', 'Umum', 'Seleksi'] as $k): ?>
                    <a class="cat-tab <?= $active === $k ? 'active' : '' ?>"
                       href="<?= base_url('pengumuman?kategori=' . urlencode($k) . '&q=' . urlencode($q ?? '') . '&sort=' . urlencode($sort ?? 'terbaru')) ?>">
                        <span><?= esc($k) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- BULLETIN CARDS -->
        <?php if (!empty($pengumuman)): ?>
            <div class="bulletin-grid">
                <?php foreach ($pengumuman as $p): ?>
                    <article class="bulletin-card <?= (($p['is_active'] ?? 0) == 1) ? 'featured' : '' ?>">
                        <div class="bulletin-body">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="civic-badge civic-badge-indigo"><?= esc($p['kategori'] ?? 'Umum') ?></span>
                                <span class="font-mono text-muted-civic" style="font-size:0.74rem;">
                                    <?= !empty($p['created_at']) ? date('d M Y', strtotime($p['created_at'])) : '-' ?>
                                </span>
                            </div>

                            <h2 class="bulletin-title">
                                <a href="<?= base_url('pengumuman/' . $p['slug']) ?>" style="color:inherit;">
                                    <?= esc($p['judul']) ?>
                                </a>
                            </h2>

                            <div class="bulletin-excerpt">
                                <?= esc($p['ringkasan'] ?? '') ?>
                            </div>

                            <div class="bulletin-foot">
                                <?php if (($p['is_active'] ?? 0) == 1): ?>
                                    <span class="civic-badge civic-badge-ok">
                                        <span class="civic-badge-dot"></span> Berlaku
                                    </span>
                                <?php else: ?>
                                    <span class="civic-badge">Arsip</span>
                                <?php endif; ?>

                                <a href="<?= base_url('pengumuman/' . $p['slug']) ?>" style="font-weight:700; font-size:0.84rem; color:var(--indigo);">
                                    Baca Edaran &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (isset($pager)): ?>
                <div class="mt-4 d-flex justify-content-center">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="civic-sheet">
                <div class="civic-sheet-body text-center py-5">
                    <i class="fas fa-folder-open mb-3" style="font-size:2rem; color:var(--ink-faint);"></i>
                    <h4 style="font-size:1.05rem; margin-bottom:6px;">Tidak Ada Pengumuman Ditemukan</h4>
                    <p class="text-muted-civic mb-3">Belum ada edaran pada kategori atau kata kunci pencarian tersebut.</p>
                    <a href="<?= base_url('pengumuman') ?>" class="btn-civic btn-civic-outline btn-civic-sm">Tampilkan Semua Pengumuman</a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
