<?= $this->extend('template/template-frontend') ?>
<?= $this->section('content') ?>

<style>
  .article-wrap {
    max-width: 880px;
    margin: 0 auto;
    padding: 36px 24px 20px;
  }
  @media (max-width: 640px) {
    .article-wrap { padding: 24px 16px 16px; }
  }

  .circular-sheet {
    background: var(--surface);
    border: 1px solid var(--line);
    border-top: 4px solid var(--indigo);
    border-radius: var(--r-md);
    box-shadow: var(--shadow-xs);
    overflow: hidden;
  }

  .circular-head {
    padding: 28px 32px 24px;
    border-bottom: 1px solid var(--line);
    background: var(--surface-alt);
  }

  .circular-body {
    padding: 30px 32px;
  }

  @media (max-width: 640px) {
    .circular-head, .circular-body {
      padding: 20px 18px;
    }
  }

  .circular-prose {
    color: var(--ink-2);
    font-size: 0.98rem;
    line-height: 1.8;
  }
  .circular-prose h2,
  .circular-prose h3,
  .circular-prose h4 {
    color: var(--ink);
    font-weight: 800;
    margin-top: 1.5rem;
    margin-bottom: 0.65rem;
    font-size: 1.15rem;
  }
  .circular-prose p {
    margin-bottom: 1rem;
  }
  .circular-prose ul,
  .circular-prose ol {
    padding-left: 1.35rem;
    margin-bottom: 1.1rem;
  }
  .circular-prose li {
    margin-bottom: 0.4rem;
  }
  .circular-prose blockquote {
    border-left: 3px solid var(--terracotta);
    background: var(--ochre-soft);
    color: #5C3D08;
    padding: 14px 18px;
    border-radius: 0 var(--r-sm) var(--r-sm) 0;
    margin: 1.25rem 0;
    font-size: 0.92rem;
  }
</style>

<div class="article-wrap">
    <div class="mb-3 no-print">
        <a href="<?= base_url('pengumuman') ?>" class="d-inline-flex align-items-center gap-2" style="font-weight:600; font-size:0.86rem; color:var(--indigo);">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Daftar Pengumuman</span>
        </a>
    </div>

    <article class="circular-sheet">
        <header class="circular-head">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="civic-badge civic-badge-indigo"><?= esc($p['kategori'] ?? 'Umum') ?></span>
                    <?php if (($p['is_active'] ?? 0) == 1): ?>
                        <span class="civic-badge civic-badge-ok">
                            <span class="civic-badge-dot"></span> Berlaku
                        </span>
                    <?php endif; ?>
                    <span class="font-mono text-muted-civic" style="font-size:0.76rem;">
                        Diterbitkan: <?= !empty($p['created_at']) ? date('d M Y', strtotime($p['created_at'])) : '-' ?>
                    </span>
                </div>

                <div class="d-flex gap-2 no-print">
                    <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" onclick="window.print()">
                        <i class="fas fa-print"></i>
                        <span>Cetak</span>
                    </button>
                    <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" id="btnCopyUrl">
                        <i class="fas fa-link"></i>
                        <span id="copyText">Salin Tautan</span>
                    </button>
                </div>
            </div>

            <h1 style="font-size:clamp(1.4rem, 2.6vw, 1.85rem); margin-bottom:8px;">
                <?= esc($p['judul'] ?? '-') ?>
            </h1>

            <?php if (!empty($p['ringkasan'])): ?>
                <p class="text-muted-civic mb-0" style="font-size:0.94rem; line-height:1.6;">
                    <?= esc($p['ringkasan']) ?>
                </p>
            <?php endif; ?>
        </header>

        <div class="circular-body">
            <div class="circular-prose">
                <?= !empty($p['isi']) ? $p['isi'] : '<p class="text-muted-civic">Isi pengumuman belum tersedia.</p>' ?>
            </div>

            <div class="mt-4 pt-4 no-print" style="border-top:1px solid var(--line-subtle); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
                <div>
                    <div style="font-weight:700; color:var(--ink); font-size:0.92rem;">Membutuhkan klarifikasi lebih lanjut?</div>
                    <div class="text-muted-civic" style="font-size:0.83rem;">Hubungi Sekretariat Panitia PPDB SMA Kabupaten Brebes pada jam layanan kerja.</div>
                </div>
                <a href="<?= base_url('contact') ?>" class="btn-civic btn-civic-primary btn-civic-sm">
                    <i class="fas fa-headset"></i>
                    <span>Hubungi Panitia</span>
                </a>
            </div>
        </div>
    </article>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function(){
    var btn = document.getElementById('btnCopyUrl');
    var txt = document.getElementById('copyText');
    if (btn && txt) {
        btn.addEventListener('click', function(){
            navigator.clipboard.writeText(window.location.href).then(function(){
                txt.textContent = 'Tautan Tersalin';
                setTimeout(function(){ txt.textContent = 'Salin Tautan'; }, 2200);
            });
        });
    }
})();
</script>
<?= $this->endSection() ?>
