<?php
$seg1     = service('uri')->getSegment(1);
$isLogged = (bool) session()->get('login');
$level    = session()->get('level');
$namaUser = session()->get('nama_user') ?? 'Pengguna';
$dashUrl  = ($level === 'admin') ? base_url('admin') : base_url('profile');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= esc($title ?? 'PPDB Online SMA Kabupaten Brebes') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4.6 Grid & Utilities (Local) -->
    <link rel="stylesheet" href="<?= base_url('assets/AdminLTE/dist/css/adminlte.min.css') ?>">
    <!-- Font Awesome 5 (Local) + Font Awesome 6.5 (CDN for full icon coverage) -->
    <link rel="stylesheet" href="<?= base_url('assets/AdminLTE/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- PPDB Brebes Civic Editorial Design System -->
    <link rel="stylesheet" href="<?= base_url('assets/css/ppdb-civic.css') ?>">
</head>
<body>

    <!-- OFFICIAL CIVIC BAR -->
    <div class="civic-govbar">
        <div class="civic-container">
            <div class="civic-govbar-inner">
                <div class="civic-govbar-tag">
                    <span class="civic-status-dot"></span>
                    <span>Portal Resmi Penerimaan Peserta Didik Baru • Kabupaten Brebes</span>
                </div>
                <div class="font-mono" style="font-size:0.72rem; opacity:0.85;">
                    TAHUN AJARAN 2025/2026 • JENJANG SMA / MA
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <header class="civic-navbar">
        <div class="civic-container">
            <div class="civic-navbar-inner">
                <a href="<?= base_url() ?>" class="civic-brand">
                    <div class="civic-emblem">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <div>
                        <span class="civic-brand-title">PPDB SMA BREBES</span>
                        <span class="civic-brand-sub">Dinas Pendidikan Wilayah Kabupaten Brebes</span>
                    </div>
                </a>

                <button type="button" class="civic-mobile-toggle" id="civicNavBtn" aria-label="Buka navigasi">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="civic-nav-collapse" id="civicNavMenu">
                    <ul class="civic-nav-links">
                        <li>
                            <a href="<?= base_url() ?>" class="civic-nav-link <?= ($seg1 === '') ? 'active' : '' ?>">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('pengumuman') ?>" class="civic-nav-link <?= ($seg1 === 'pengumuman') ? 'active' : '' ?>">
                                Pengumuman
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('contact') ?>" class="civic-nav-link <?= ($seg1 === 'contact') ? 'active' : '' ?>">
                                Pusat Bantuan
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('feedback') ?>" class="civic-nav-link <?= ($seg1 === 'feedback') ? 'active' : '' ?>">
                                Evaluasi Layanan
                            </a>
                        </li>
                    </ul>

                    <div class="civic-nav-actions">
                        <?php if ($isLogged): ?>
                            <a href="<?= $dashUrl ?>" class="btn-civic btn-civic-primary btn-civic-sm">
                                <i class="fas fa-columns"></i>
                                <span><?= ($level === 'admin') ? 'Panel Admin' : 'Ruang Peserta' ?></span>
                            </a>
                            <a href="<?= base_url('auth/logout') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('auth/login') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
                                Masuk
                            </a>
                            <a href="<?= base_url('auth/daftar') ?>" class="btn-civic btn-civic-primary btn-civic-sm">
                                Daftar Akun
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- STATIC EDITORIAL NOTICE STRIP (Replaces dated marquee) -->
    <div class="civic-notice-strip">
        <div class="civic-container">
            <div class="civic-notice-inner">
                <div>
                    <span class="civic-notice-badge">Maklumat</span>
                    <span>Seluruh layanan PPDB SMA Negeri Kabupaten Brebes <strong>tidak dipungut biaya (gratis)</strong> dan dilaksanakan secara daring berdasarkan regulasi resmi.</span>
                </div>
                <a href="<?= base_url('pengumuman') ?>" class="font-mono" style="font-size:0.75rem; font-weight:700; color:#6E470B;">
                    LIHAT JADWAL &amp; REGULASI &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER -->
    <footer class="civic-footer">
        <div class="civic-container">
            <div class="row">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="civic-emblem" style="background:rgba(255,255,255,0.1); border-color:rgba(255,255,255,0.2);">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <div>
                            <div style="font-weight:800; color:#FFFFFF; font-size:1rem;">PPDB SMA KABUPATEN BREBES</div>
                            <div style="font-size:0.78rem; color:rgba(255,255,255,0.65);">Sistem Penerimaan Peserta Didik Baru Terpadu</div>
                        </div>
                    </div>
                    <p style="max-width:420px; color:rgba(255,255,255,0.72); line-height:1.65; margin-bottom:0;">
                        Platform seleksi penerimaan peserta didik baru jenjang SMA/MA wilayah Kabupaten Brebes yang mengedepankan keterbukaan data daya tampung, verifikasi dokumen berjenjang, dan akuntabilitas publik.
                    </p>
                </div>

                <div class="col-6 col-lg-3 mb-4 mb-lg-0">
                    <h6>Navigasi Portal</h6>
                    <ul class="list-unstyled mb-0" style="line-height:2;">
                        <li><a href="<?= base_url() ?>">Beranda Utama</a></li>
                        <li><a href="<?= base_url('pengumuman') ?>">Pengumuman Resmi</a></li>
                        <li><a href="<?= base_url('contact') ?>">Pusat Bantuan &amp; Kontak</a></li>
                        <li><a href="<?= base_url('feedback') ?>">Formulir Evaluasi Layanan</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h6>Sekretariat Panitia</h6>
                    <div style="line-height:1.85; color:rgba(255,255,255,0.75);">
                        <div>Kabupaten Brebes, Provinsi Jawa Tengah</div>
                        <div>Pos-el: <span class="font-mono">ppdb@brebes.go.id</span></div>
                        <div>Jam Layanan: Senin – Jumat, 08.00 – 15.30 WIB</div>
                    </div>
                </div>
            </div>

            <div class="civic-footer-bottom">
                <div>&copy; <?= date('Y') ?> Panitia PPDB SMA Wilayah Kabupaten Brebes. Hak cipta dilindungi.</div>
                <div class="font-mono">TA 2025/2026 • SISTEM SELEKSI DARING</div>
            </div>
        </div>
    </footer>

    <script src="<?= base_url('assets/AdminLTE/plugins/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        (function(){
            var btn = document.getElementById('civicNavBtn');
            var menu = document.getElementById('civicNavMenu');
            if (btn && menu) {
                btn.addEventListener('click', function(){
                    menu.classList.toggle('open');
                });
            }
        })();
    </script>
    <?= $this->renderSection('script') ?>
</body>
</html>
