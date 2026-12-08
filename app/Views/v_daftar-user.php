<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun Peserta | PPDB SMA Kabupaten Brebes</title>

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
        font-size: clamp(1.85rem, 3vw, 2.5rem);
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

      .auth-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
      }

      .auth-box {
        width: 100%;
        max-width: 450px;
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

      .pw-meter {
        height: 5px;
        border-radius: 3px;
        background: var(--paper-warm);
        overflow: hidden;
        margin-top: 8px;
      }
      .pw-meter-bar {
        height: 100%;
        width: 0%;
        background-color: var(--indigo);
        transition: width 0.2s ease, background-color 0.2s ease;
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
      }
    </style>
</head>
<body>

<div class="auth-grid">
    <!-- LEFT POSTER -->
    <section class="auth-poster">
        <div>
            <a href="<?= base_url() ?>" class="d-inline-flex align-items-center gap-2" style="color:rgba(255,255,255,0.82); font-size:0.84rem; font-weight:600; text-decoration:none;">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Beranda Publik</span>
            </a>
        </div>

        <div>
            <div class="font-mono" style="font-size:0.74rem; letter-spacing:0.08em; text-transform:uppercase; color:#F3B391;">
                REGISTRASI CALON PESERTA DIDIK BARU
            </div>
            <h1 class="poster-title">
                Buat Akun Seleksi <em>PPDB SMA Brebes</em>
            </h1>
            <p style="color:rgba(255,255,255,0.76); max-width:48ch; line-height:1.65; margin-bottom:24px;">
                Satu akun digunakan untuk seluruh tahapan seleksi. Gunakan nama lengkap sesuai ijazah SMP/MTs dan alamat email aktif yang mudah diakses.
            </p>

            <div style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.14); border-radius:8px; padding:16px 18px; max-width:460px;">
                <div class="font-mono" style="font-size:0.72rem; color:#F3B391; margin-bottom:6px; font-weight:700;">PERSIAPAN BERKAS DIGITAL</div>
                <div style="font-size:0.83rem; color:rgba(255,255,255,0.8); line-height:1.6;">
                    Siapkan hasil pindai atau foto jelas Kartu Keluarga (KK), Akta Kelahiran, serta Ijazah/Surat Keterangan Lulus dalam format PDF, JPG, atau PNG.
                </div>
            </div>
        </div>

        <div class="font-mono" style="font-size:0.74rem; color:rgba(255,255,255,0.55);">
            TAHUN AJARAN 2025/2026 &bull; KABUPATEN BREBES
        </div>
    </section>

    <!-- RIGHT REGISTRATION FORM -->
    <section class="auth-panel">
        <div class="auth-box">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid var(--line-subtle);">
                <div class="civic-emblem">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <h2 style="font-size:1.2rem; margin:0;">Pendaftaran Akun</h2>
                    <div class="text-muted-civic" style="font-size:0.82rem;">Isi data akun calon peserta didik</div>
                </div>
            </div>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="civic-alert civic-alert-err">
                    <i class="fas fa-exclamation-triangle mt-1"></i>
                    <div>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <div><?= esc($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('pesan')): ?>
                <div class="civic-alert civic-alert-ok">
                    <i class="fas fa-check-circle mt-1"></i>
                    <div><?= esc(session()->getFlashdata('pesan')) ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/simpan_daftar') ?>" method="post" id="regForm">
                <?= csrf_field() ?>

                <div style="margin-bottom: 15px;">
                    <label class="civic-label" for="nama_user">Nama Lengkap Calon Peserta <span class="req">*</span></label>
                    <input
                        id="nama_user"
                        type="text"
                        name="nama_user"
                        class="civic-input"
                        placeholder="Sesuai Ijazah / Akta Kelahiran"
                        value="<?= esc(old('nama_user')) ?>"
                        required
                    >
                </div>

                <div style="margin-bottom: 15px;">
                    <label class="civic-label" for="email">Alamat Pos-el (Email) Aktif <span class="req">*</span></label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="civic-input"
                        placeholder="contoh@email.com"
                        value="<?= esc(old('email')) ?>"
                        required
                    >
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="civic-label" for="password">Kata Sandi <span class="req">*</span></label>
                    <div class="pw-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="civic-input"
                            placeholder="Minimal 6 karakter"
                            minlength="6"
                            required
                        >
                        <button type="button" class="pw-toggle" id="togglePw" aria-label="Tampilkan kata sandi">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    <div class="pw-meter"><div class="pw-meter-bar" id="pwBar"></div></div>
                    <div class="civic-hint" id="pwHint">Gunakan minimal 6 karakter kombinasi huruf dan angka.</div>
                </div>

                <button type="submit" class="btn-civic btn-civic-primary" id="btnDaftar" style="width:100%; padding:12px;">
                    <i class="fas fa-check"></i>
                    <span>Buat Akun Peserta</span>
                </button>
            </form>

            <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line-subtle); text-align:center; font-size:0.86rem; color:var(--ink-muted);">
                Sudah memiliki akun?
                <a href="<?= base_url('auth/login') ?>" style="font-weight:700; color:var(--indigo);">Masuk di sini</a>
            </div>
        </div>
    </section>
</div>

<script>
(function(){
    var pw = document.getElementById('password');
    var btn = document.getElementById('togglePw');
    var icon = document.getElementById('eyeIcon');
    var bar = document.getElementById('pwBar');

    if (btn && pw) {
        btn.addEventListener('click', function(){
            var isPw = pw.type === 'password';
            pw.type = isPw ? 'text' : 'password';
            icon.className = isPw ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }

    if (pw && bar) {
        pw.addEventListener('input', function(){
            var v = pw.value || '';
            var s = 0;
            if (v.length >= 6) s += 35;
            if (v.length >= 9) s += 20;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s += 20;
            if (/[0-9]/.test(v)) s += 25;
            s = Math.min(100, s);
            bar.style.width = s + '%';
            bar.style.backgroundColor = s < 40 ? '#B42318' : (s < 75 ? '#B87D12' : '#0E6B47');
        });
    }

    var form = document.getElementById('regForm');
    var submitBtn = document.getElementById('btnDaftar');
    if (form && submitBtn) {
        form.addEventListener('submit', function(){
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Memproses Pendaftaran...</span>';
        });
    }
})();
</script>
</body>
</html>
