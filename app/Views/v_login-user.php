<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Akun | PPDB SMA Kabupaten Brebes</title>

    <link rel="stylesheet" href="<?= base_url('assets/AdminLTE/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ppdb-civic.css') ?>">

    <style>
      .auth-grid {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        background-color: var(--paper);
      }

      .auth-poster {
        background-color: var(--indigo-deep);
        color: #FFFFFF;
        padding: 48px 56px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        border-right: 3px solid var(--terracotta);
      }

      /* Subtle architectural drafting grid (clean SVG linework, zero neon blur) */
      .auth-poster::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
          linear-gradient(to right, rgba(255,255,255,0.04) 1px, transparent 1px),
          linear-gradient(to bottom, rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 40px 40px;
        pointer-events: none;
      }

      .auth-poster > * {
        position: relative;
        z-index: 1;
      }

      .poster-title {
        font-size: clamp(1.85rem, 3vw, 2.55rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.025em;
        color: #FFFFFF;
        margin: 14px 0 16px;
      }

      .poster-title em {
        font-family: var(--font-serif);
        font-style: italic;
        font-weight: 500;
        color: #F3B391;
      }

      .poster-steps {
        margin-top: 32px;
        border-top: 1px solid rgba(255,255,255,0.14);
        padding-top: 24px;
        display: grid;
        gap: 16px;
      }

      .poster-step {
        display: flex;
        gap: 14px;
        align-items: flex-start;
      }

      .poster-step-num {
        font-family: var(--font-mono);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.18);
        color: #F3B391;
      }

      .auth-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
      }

      .auth-box {
        width: 100%;
        max-width: 430px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        padding: 34px 32px;
        box-shadow: var(--shadow-sm);
      }

      .pw-wrap {
        position: relative;
      }
      .pw-wrap input {
        padding-right: 44px;
      }
      .pw-toggle {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 32px;
        height: 32px;
        border: none;
        background: transparent;
        color: var(--ink-muted);
        cursor: pointer;
        border-radius: var(--r-xs);
      }
      .pw-toggle:hover {
        background: var(--paper);
        color: var(--ink);
      }

      @media (max-width: 920px) {
        .auth-grid {
          grid-template-columns: 1fr;
        }
        .auth-poster {
          padding: 32px 24px;
          border-right: none;
          border-bottom: 3px solid var(--terracotta);
        }
        .poster-steps {
          display: none;
        }
      }
    </style>
</head>
<body>

<?php
$pesan  = session()->getFlashdata('pesan');
$error  = session()->getFlashdata('error');
$errors = session()->getFlashdata('errors');
$isLogoutOrRegSuccess = $pesan && (stripos($pesan, 'berhasil') !== false);
?>

<div class="auth-grid">
    <!-- LEFT EDITORIAL POSTER -->
    <section class="auth-poster">
        <div>
            <a href="<?= base_url() ?>" class="d-inline-flex align-items-center gap-2" style="color:rgba(255,255,255,0.82); font-size:0.84rem; font-weight:600; text-decoration:none;">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Beranda Publik</span>
            </a>
        </div>

        <div>
            <div class="font-mono" style="font-size:0.74rem; letter-spacing:0.08em; text-transform:uppercase; color:#F3B391;">
                DINAS PENDIDIKAN WILAYAH KABUPATEN BREBES
            </div>
            <h1 class="poster-title">
                Gerbang Akses Peserta &amp; Panitia <em>PPDB SMA 2025/2026</em>
            </h1>
            <p style="color:rgba(255,255,255,0.75); max-width:48ch; line-height:1.65; margin:0;">
                Gunakan satu akun terpadu untuk melengkapi biodata, mengunggah berkas persyaratan seleksi, serta memantau hasil verifikasi dokumen secara langsung.
            </p>

            <div class="poster-steps">
                <div class="poster-step">
                    <span class="poster-step-num">01</span>
                    <div>
                        <div style="font-weight:700; font-size:0.9rem;">Lengkapi Biodata &amp; Pasfoto</div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.68);">Pastikan identitas sesuai dengan Kartu Keluarga dan rapor sekolah asal.</div>
                    </div>
                </div>
                <div class="poster-step">
                    <span class="poster-step-num">02</span>
                    <div>
                        <div style="font-weight:700; font-size:0.9rem;">Pilih Jalur &amp; Unggah Dokumen</div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.68);">Pilih hingga 2 sekolah tujuan beserta berkas KK, Akta, dan Ijazah/SKL.</div>
                    </div>
                </div>
                <div class="poster-step">
                    <span class="poster-step-num">03</span>
                    <div>
                        <div style="font-weight:700; font-size:0.9rem;">Pantau Status Verifikasi</div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.68);">Cetak tanda bukti pendaftaran setelah berkas dinyatakan valid oleh panitia.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="font-mono" style="font-size:0.74rem; color:rgba(255,255,255,0.55);">
            PORTAL SELEKSI RESMI &bull; TANPA DIPUNGUT BIAYA
        </div>
    </section>

    <!-- RIGHT LOGIN FORM -->
    <section class="auth-panel">
        <div class="auth-box">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid var(--line-subtle);">
                <div class="civic-emblem">
                    <i class="fas fa-lock"></i>
                </div>
                <div>
                    <h2 style="font-size:1.2rem; margin:0;">Masuk ke Akun</h2>
                    <div class="text-muted-civic" style="font-size:0.82rem;">Peserta Didik &amp; Operator Verifikasi</div>
                </div>
            </div>

            <?php if ($pesan): ?>
                <div class="civic-alert <?= $isLogoutOrRegSuccess ? 'civic-alert-ok' : 'civic-alert-err' ?>">
                    <i class="fas <?= $isLogoutOrRegSuccess ? 'fa-check-circle' : 'fa-exclamation-circle' ?> mt-1"></i>
                    <div><?= esc($pesan) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="civic-alert civic-alert-err">
                    <i class="fas fa-exclamation-circle mt-1"></i>
                    <div><?= esc($error) ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) && is_array($errors)): ?>
                <div class="civic-alert civic-alert-err">
                    <i class="fas fa-exclamation-triangle mt-1"></i>
                    <div>
                        <?php foreach ($errors as $e): ?>
                            <div><?= esc($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/cek_login_user') ?>" method="post" id="loginForm">
                <?= csrf_field() ?>

                <div style="margin-bottom: 16px;">
                    <label class="civic-label" for="email">Alamat Pos-el (Email) <span class="req">*</span></label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="civic-input"
                        placeholder="nama@email.com"
                        required
                        autocomplete="username"
                    >
                </div>

                <div style="margin-bottom: 16px;">
                    <label class="civic-label" for="password">Kata Sandi <span class="req">*</span></label>
                    <div class="pw-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="civic-input"
                            placeholder="Masukkan kata sandi"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="pw-toggle" id="togglePw" aria-label="Tampilkan kata sandi">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:22px; font-size:0.82rem;">
                    <label style="display:inline-flex; align-items:center; gap:7px; cursor:pointer; color:var(--ink-2); margin:0;">
                        <input type="checkbox" id="rememberEmail">
                        <span>Simpan email di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="btn-civic btn-civic-primary" id="btnSubmit" style="width:100%; padding:12px;">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk Portal</span>
                </button>
            </form>

            <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line-subtle); text-align:center; font-size:0.86rem; color:var(--ink-muted);">
                Belum memiliki akun peserta?
                <a href="<?= base_url('auth/daftar') ?>" style="font-weight:700; color:var(--indigo);">Daftar Akun Baru</a>
            </div>
        </div>
    </section>
</div>

<script>
(function(){
    var pw = document.getElementById('password');
    var btn = document.getElementById('togglePw');
    var icon = document.getElementById('eyeIcon');
    if (btn && pw) {
        btn.addEventListener('click', function(){
            var isPw = pw.type === 'password';
            pw.type = isPw ? 'text' : 'password';
            icon.className = isPw ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }

    var email = document.getElementById('email');
    var rem = document.getElementById('rememberEmail');
    var saved = localStorage.getItem('ppdb_login_email');
    if (saved && email && rem) {
        email.value = saved;
        rem.checked = true;
        pw && pw.focus();
    } else if (email) {
        email.focus();
    }

    if (rem && email) {
        rem.addEventListener('change', function(){
            if (rem.checked && email.value.trim()) {
                localStorage.setItem('ppdb_login_email', email.value.trim());
            } else {
                localStorage.removeItem('ppdb_login_email');
            }
        });
        email.addEventListener('input', function(){
            if (rem.checked) {
                localStorage.setItem('ppdb_login_email', email.value.trim());
            }
        });
    }

    var form = document.getElementById('loginForm');
    var submitBtn = document.getElementById('btnSubmit');
    if (form && submitBtn) {
        form.addEventListener('submit', function(){
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Memverifikasi...</span>';
        });
    }
})();
</script>
</body>
</html>
