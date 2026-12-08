<?php
$seg1  = service('uri')->getSegment(1);
$seg2  = service('uri')->getSegment(2);
$level = session()->get('level');
$nama  = session()->get('nama_user') ?? 'Pengguna';
$email = session()->get('email') ?? '';
$foto  = session()->get('foto');

// Resolve profile photo cleanly whether stored as full path or filename
$fotoUrl = null;
if (!empty($foto)) {
    if (strpos($foto, 'http') === 0) {
        $fotoUrl = $foto;
    } elseif (strpos($foto, 'uploads/') === 0) {
        $fotoUrl = base_url($foto);
    } else {
        $fotoUrl = base_url('uploads/profile/' . $foto);
    }
}
$initial = mb_strtoupper(mb_substr(trim((string) $nama) ?: 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'PPDB SMA Brebes') ?><?= !empty($subtitle) ? ' — ' . esc($subtitle) : '' ?></title>

    <!-- Bootstrap 4.6 & DataTables CSS (Local) -->
    <link rel="stylesheet" href="<?= base_url('assets/AdminLTE/dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/AdminLTE/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
    <!-- Font Awesome 5 (Local) + Font Awesome 6.5 (CDN) -->
    <link rel="stylesheet" href="<?= base_url('assets/AdminLTE/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- PPDB Brebes Civic Editorial Design System -->
    <link rel="stylesheet" href="<?= base_url('assets/css/ppdb-civic.css') ?>">
</head>
<body>

<div class="ws-layout">
    <div class="ws-backdrop" id="wsBackdrop"></div>

    <!-- SIDEBAR RAIL -->
    <aside class="ws-sidebar" id="wsSidebar">
        <a href="<?= ($level === 'admin') ? base_url('admin') : base_url('profile') ?>" class="ws-brand">
            <div class="ws-brand-mark">
                <i class="fas fa-landmark"></i>
            </div>
            <div class="ws-brand-text">
                <strong>PPDB SMA BREBES</strong>
                <span><?= ($level === 'admin') ? 'Panel Operator & Verifikator' : 'Ruang Peserta Didik' ?></span>
            </div>
        </a>

        <div class="ws-user-card">
            <?php if ($fotoUrl): ?>
                <img src="<?= esc($fotoUrl) ?>" alt="Foto" class="ws-avatar">
            <?php else: ?>
                <div class="ws-avatar"><?= esc($initial) ?></div>
            <?php endif; ?>
            <div class="ws-user-meta">
                <div class="ws-user-name" title="<?= esc($nama) ?>"><?= esc($nama) ?></div>
                <div class="ws-user-role"><?= ($level === 'admin') ? 'Administrator' : 'Calon Peserta' ?></div>
            </div>
        </div>

        <nav class="ws-nav">
            <?php if ($level === 'user'): ?>
                <div class="ws-nav-section">Tahapan Peserta</div>

                <a href="<?= base_url('profile') ?>" class="ws-nav-item <?= ($seg1 === 'profile') ? 'active' : '' ?>">
                    <i class="fas fa-id-badge"></i>
                    <span>Biodata &amp; Kartu Peserta</span>
                </a>

                <a href="<?= base_url('informasi-ppdb') ?>" class="ws-nav-item <?= ($seg1 === 'informasi-ppdb') ? 'active' : '' ?>">
                    <i class="fas fa-book-open"></i>
                    <span>Panduan &amp; Jadwal PPDB</span>
                </a>

                <a href="<?= base_url('pendaftaran') ?>" class="ws-nav-item <?= ($seg1 === 'pendaftaran') ? 'active' : '' ?>">
                    <i class="fas fa-file-signature"></i>
                    <span>Formulir Pendaftaran</span>
                </a>

                <a href="<?= base_url('validasi') ?>" class="ws-nav-item <?= (in_array(strtolower($seg1), ['validasi', 'perbaikan'], true)) ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Status &amp; Bukti Validasi</span>
                </a>

                <div class="ws-nav-section">Asesmen Minat</div>

                <a href="<?= base_url('matching-jurusan') ?>" class="ws-nav-item <?= ($seg1 === 'matching-jurusan') ? 'active' : '' ?>">
                    <i class="fas fa-compass"></i>
                    <span>Rekomendasi Jurusan</span>
                    <span class="ws-nav-tag">FITUR</span>
                </a>

            <?php elseif ($level === 'admin'): ?>
                <div class="ws-nav-section">Manajemen PPDB</div>

                <a href="<?= base_url('admin') ?>" class="ws-nav-item <?= ($seg1 === 'admin' && empty($seg2)) ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span>Ringkasan Operasional</span>
                </a>

                <a href="<?= base_url('admin/validasi') ?>" class="ws-nav-item <?= ($seg1 === 'admin' && $seg2 === 'validasi') ? 'active' : '' ?>">
                    <i class="fas fa-user-check"></i>
                    <span>Validasi Pendaftar</span>
                </a>

                <a href="<?= base_url('sekolah') ?>" class="ws-nav-item <?= ($seg1 === 'sekolah') ? 'active' : '' ?>">
                    <i class="fas fa-school"></i>
                    <span>Data Sekolah &amp; Kuota</span>
                </a>

                <a href="<?= base_url('admin/feedback') ?>" class="ws-nav-item <?= ($seg1 === 'admin' && $seg2 === 'feedback') ? 'active' : '' ?>">
                    <i class="fas fa-inbox"></i>
                    <span>Kotak Masuk Evaluasi</span>
                </a>
            <?php else: ?>
                <a href="<?= base_url('auth/login') ?>" class="ws-nav-item">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk Akun</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="ws-sidebar-foot">
            <a href="<?= base_url() ?>" class="ws-nav-item" style="margin-bottom:0;">
                <i class="fas fa-globe"></i>
                <span>Lihat Portal Publik</span>
            </a>
            <a href="<?= base_url('auth/logout') ?>" class="ws-nav-item" style="margin-bottom:0; color:#FCA5A5 !important;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar Sesi</span>
            </a>
        </div>
    </aside>

    <!-- WORKSPACE MAIN AREA -->
    <div class="ws-main">
        <header class="ws-topbar">
            <div class="ws-topbar-left">
                <button type="button" class="ws-burger" id="wsBurger" aria-label="Toggle Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <div class="ws-breadcrumb">
                        PPDB SMA BREBES / <?= esc(strtoupper($level ?? 'PORTAL')) ?>
                    </div>
                    <h1 class="ws-page-heading"><?= esc($subtitle ?? $title ?? 'Ruang Kerja') ?></h1>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="civic-badge civic-badge-indigo d-none d-sm-inline-flex">
                    <span class="civic-badge-dot"></span>
                    TA 2025/2026
                </span>
                <a href="<?= base_url('auth/logout') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="d-none d-md-inline">Keluar</span>
                </a>
            </div>
        </header>

        <main class="ws-content">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="ws-footer">
            <div>Sistem Penerimaan Peserta Didik Baru SMA Wilayah Kabupaten Brebes</div>
            <div class="font-mono">SESI AKTIF: <?= esc($email ?: $nama) ?></div>
        </footer>
    </div>
</div>

<script src="<?= base_url('assets/AdminLTE/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/AdminLTE/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/AdminLTE/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
    (function(){
        var burger = document.getElementById('wsBurger');
        var sidebar = document.getElementById('wsSidebar');
        var backdrop = document.getElementById('wsBackdrop');
        function closeMenu(){
            sidebar && sidebar.classList.remove('open');
            backdrop && backdrop.classList.remove('open');
        }
        if (burger && sidebar) {
            burger.addEventListener('click', function(){
                sidebar.classList.toggle('open');
                backdrop && backdrop.classList.toggle('open');
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', closeMenu);
        }
    })();
</script>
<?= $this->renderSection('script') ?>
</body>
</html>
