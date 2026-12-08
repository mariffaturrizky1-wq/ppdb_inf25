<?= $this->extend('template/template-frontend') ?>
<?= $this->section('content') ?>

<style>
  .contact-hero {
    background: var(--surface);
    border-bottom: 1px solid var(--line);
    padding: 38px 0 32px;
  }

  .channel-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    padding: 22px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .channel-card:hover {
    border-color: var(--indigo);
    box-shadow: var(--shadow-sm);
  }

  .channel-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--r-sm);
    background: var(--indigo-soft);
    border: 1px solid var(--indigo-line);
    color: var(--indigo);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    margin-bottom: 14px;
  }

  .faq-item {
    border-bottom: 1px solid var(--line-subtle);
    padding: 16px 0;
  }
  .faq-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }
  .faq-q {
    font-weight: 700;
    color: var(--ink);
    font-size: 0.95rem;
    margin-bottom: 5px;
  }
  .faq-a {
    color: var(--ink-muted);
    font-size: 0.875rem;
    line-height: 1.65;
    margin: 0;
  }
</style>

<section class="contact-hero">
    <div class="civic-container">
        <div class="civic-kicker">Sekretariat &amp; Layanan Informasi</div>
        <h1 style="font-size:2rem; margin-bottom:6px;">Pusat Bantuan PPDB SMA Brebes</h1>
        <p class="text-muted-civic mb-0" style="max-width:65ch;">
            Layanan konsultasi kendala pendaftaran akun, verifikasi berkas persyaratan, serta informasi daya tampung SMA Negeri &amp; Swasta se-Kabupaten Brebes.
        </p>
    </div>
</section>

<section style="padding: 36px 0 16px;">
    <div class="civic-container">

        <!-- CHANNELS -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="channel-card">
                    <div>
                        <div class="channel-icon" style="background:#E9F6F0; border-color:#AEDEC9; color:#0E6B47;">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="font-mono text-muted-civic" style="font-size:0.72rem; text-transform:uppercase;">Layanan Pesan Cepat</div>
                        <h3 style="font-size:1.1rem; margin:4px 0 8px;">WhatsApp Helpdesk</h3>
                        <p class="text-muted-civic" style="font-size:0.86rem;">
                            Konsultasi langsung dengan operator panitia terkait kendala unggah berkas atau perbaikan dokumen.
                        </p>
                    </div>
                    <a href="https://wa.me/6281234567890?text=Halo%20Panitia%20PPDB%20SMA%20Brebes,%20saya%20ingin%20bertanya"
                       target="_blank" rel="noopener"
                       class="btn-civic btn-civic-success btn-civic-sm mt-2">
                        <i class="fab fa-whatsapp"></i>
                        <span>Hubungi via WhatsApp</span>
                    </a>
                </div>
            </div>

            <div class="col-md-4 mb-3 mb-md-0">
                <div class="channel-card">
                    <div>
                        <div class="channel-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="font-mono text-muted-civic" style="font-size:0.72rem; text-transform:uppercase;">Korespondensi Resmi</div>
                        <h3 style="font-size:1.1rem; margin:4px 0 8px;">Pos-el Sekretariat</h3>
                        <p class="text-muted-civic" style="font-size:0.86rem;">
                            Sampaikan permohonan bantuan teknis dilengkapi nomor pendaftaran dan tangkapan layar kendala.
                        </p>
                    </div>
                    <a href="mailto:ppdb@brebes.go.id" class="btn-civic btn-civic-primary btn-civic-sm mt-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>ppdb@brebes.go.id</span>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="channel-card">
                    <div>
                        <div class="channel-icon" style="background:var(--terra-soft); border-color:var(--terra-line); color:var(--terracotta);">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <div class="font-mono text-muted-civic" style="font-size:0.72rem; text-transform:uppercase;">Media Informasi Publik</div>
                        <h3 style="font-size:1.1rem; margin:4px 0 8px;">Instagram @ppdbbrebes</h3>
                        <p class="text-muted-civic" style="font-size:0.86rem;">
                            Pembaruan infografis jadwal, sosialisasi jalur seleksi, serta pengumuman resmi harian.
                        </p>
                    </div>
                    <a href="https://instagram.com/ppdbbrebes" target="_blank" rel="noopener" class="btn-civic btn-civic-outline btn-civic-sm mt-2">
                        <i class="fab fa-instagram"></i>
                        <span>Kunjungi @ppdbbrebes</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- FAQ & JAM OPERASIONAL -->
        <div class="row">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="civic-sheet">
                    <div class="civic-sheet-head">
                        <h2 class="civic-sheet-title">
                            <i class="fas fa-question-circle" style="color:var(--indigo);"></i>
                            <span>Pertanyaan yang Sering Diajukan (FAQ)</span>
                        </h2>
                    </div>
                    <div class="civic-sheet-body">
                        <div class="faq-item" style="padding-top:0;">
                            <div class="faq-q">1. Apakah pendaftaran PPDB SMA Kabupaten Brebes dipungut biaya?</div>
                            <p class="faq-a">Tidak. Seluruh rangkaian pendaftaran hingga daftar ulang di SMA Negeri wilayah Kabupaten Brebes sepenuhnya gratis tanpa pungutan biaya.</p>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">2. Bagaimana jika berkas yang saya unggah berstatus Ditolak (Rejected)?</div>
                            <p class="faq-a">Masuk ke akun Anda, buka menu <strong>Status &amp; Bukti Validasi</strong>, periksa catatan alasan penolakan dari verifikator, lalu klik tombol <strong>Perbaiki Dokumen</strong> untuk mengunggah ulang berkas yang jelas.</p>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">3. Berapa sekolah pilihan yang dapat dipilih oleh calon peserta didik?</div>
                            <p class="faq-a">Setiap peserta wajib memilih 1 (satu) Sekolah Pilihan Utama dan dapat menambahkan 1 (satu) Sekolah Pilihan Kedua sebagai opsi seleksi cadangan.</p>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">4. Format dan ukuran berkas apa yang diterima sistem?</div>
                            <p class="faq-a">Dokumen Kartu Keluarga (KK), Akta Kelahiran, dan Ijazah/SKL diunggah dalam format PDF, JPG, atau PNG yang terbaca jelas dengan batas ukuran hingga 10 MB per berkas.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="civic-sheet mb-3">
                    <div class="civic-sheet-head">
                        <h3 class="civic-sheet-title">
                            <i class="fas fa-clock" style="color:var(--terracotta);"></i>
                            <span>Jam Layanan Panitia</span>
                        </h3>
                    </div>
                    <div class="civic-sheet-body">
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px dashed var(--line);">
                            <span class="text-muted-civic">Senin – Kamis</span>
                            <span class="font-mono fw-bold">08.00 – 15.30 WIB</span>
                        </div>
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px dashed var(--line);">
                            <span class="text-muted-civic">Jumat</span>
                            <span class="font-mono fw-bold">08.00 – 14.30 WIB</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted-civic">Portal Daring</span>
                            <span class="civic-badge civic-badge-ok">24 Jam</span>
                        </div>
                    </div>
                </div>

                <div class="civic-sheet">
                    <div class="civic-sheet-body">
                        <div style="font-weight:700; margin-bottom:6px;">Siap Mendaftar Sekarang?</div>
                        <p class="text-muted-civic" style="font-size:0.85rem; margin-bottom:14px;">
                            Buat akun peserta baru atau sampaikan masukan evaluasi layanan melalui formulir resmi.
                        </p>
                        <div class="d-flex flex-column gap-2">
                            <a href="<?= base_url('auth/daftar') ?>" class="btn-civic btn-civic-primary btn-civic-sm">
                                <i class="fas fa-user-plus"></i>
                                <span>Daftar Akun PPDB</span>
                            </a>
                            <a href="<?= base_url('feedback') ?>" class="btn-civic btn-civic-outline btn-civic-sm">
                                <i class="fas fa-comment-alt"></i>
                                <span>Kirim Evaluasi Layanan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
