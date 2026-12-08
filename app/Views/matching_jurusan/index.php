<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<style>
  .diag-progress {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 14px 18px;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--r-md);
    margin-bottom: 20px;
  }

  .diag-step {
    width: 32px;
    height: 32px;
    border-radius: var(--r-xs);
    border: 1px solid var(--line);
    background: var(--surface-alt);
    color: var(--ink-muted);
    font-family: var(--font-mono);
    font-size: 0.78rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
  }
  .diag-step.done {
    background: var(--indigo-soft);
    border-color: var(--indigo-line);
    color: var(--indigo);
  }
  .diag-step.active {
    background: var(--indigo);
    border-color: var(--indigo);
    color: #FFFFFF;
  }

  .diag-track {
    flex: 1;
    min-width: 120px;
    height: 6px;
    border-radius: 3px;
    background: var(--paper-warm);
    overflow: hidden;
    margin: 0 6px;
  }
  .diag-track-bar {
    height: 100%;
    width: 0%;
    background: var(--terracotta);
    transition: width 0.25s ease;
  }

  .opt-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  @media (max-width: 767px) {
    .opt-grid { grid-template-columns: 1fr; }
  }

  .opt-card {
    border: 1px solid var(--line-strong);
    border-radius: var(--r-sm);
    background: var(--surface);
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }
  .opt-card:hover {
    border-color: var(--indigo);
    background: var(--surface-alt);
  }
  .opt-card.selected {
    border-color: var(--indigo);
    border-width: 2px;
    padding: 13px 15px;
    background: var(--indigo-soft);
  }

  .opt-icon {
    width: 36px;
    height: 36px;
    border-radius: var(--r-xs);
    background: var(--paper);
    border: 1px solid var(--line);
    color: var(--indigo);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .opt-card.selected .opt-icon {
    background: var(--indigo);
    border-color: var(--indigo);
    color: #FFFFFF;
  }

  .score-row {
    margin-bottom: 10px;
  }
  .score-track {
    height: 7px;
    border-radius: 4px;
    background: var(--paper-warm);
    overflow: hidden;
  }
  .score-fill {
    height: 100%;
    background: var(--indigo);
    transition: width 0.35s ease;
  }
</style>

<!-- STEPPER -->
<div class="diag-progress">
    <div class="diag-step active" id="dot1">01</div>
    <div class="diag-step" id="dot2">02</div>
    <div class="diag-step" id="dot3">03</div>
    <div class="diag-step" id="dot4">04</div>
    <div class="diag-step" id="dot5">05</div>
    <div class="diag-step" id="dot6">06</div>
    <div class="diag-track"><div class="diag-track-bar" id="prog"></div></div>
    <div class="font-mono text-muted-civic" style="font-size:0.76rem;">
        PERTANYAAN <strong id="stepText" style="color:var(--ink);">1</strong> / 6
    </div>
</div>

<div class="row">
    <!-- QUESTION PANEL -->
    <div class="col-lg-7 mb-4 mb-lg-0">
        <div class="civic-sheet">
            <div class="civic-sheet-head">
                <h2 class="civic-sheet-title">
                    <i class="fas fa-compass" style="color:var(--indigo);"></i>
                    <span>Asesmen Pemetaan Minat Studi</span>
                </h2>
                <button type="button" class="btn-civic btn-civic-ghost btn-civic-sm" id="btnResetQuiz">
                    <i class="fas fa-redo"></i>
                    <span>Ulangi</span>
                </button>
            </div>

            <div class="civic-sheet-body">
                <div id="qBox"></div>

                <div id="qWarn" class="civic-alert civic-alert-warn mt-3 mb-0 d-none">
                    <i class="fas fa-info-circle mt-1"></i>
                    <div>Silakan pilih salah satu opsi jawaban terlebih dahulu sebelum melanjutkan.</div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 pt-3" style="border-top:1px solid var(--line-subtle);">
                    <button class="btn-civic btn-civic-outline" id="btnBack" type="button">
                        <i class="fas fa-arrow-left"></i>
                        <span>Sebelumnya</span>
                    </button>

                    <button class="btn-civic btn-civic-primary" id="btnNext" type="button">
                        <span>Selanjutnya</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                <input type="hidden" id="a1"><input type="hidden" id="a2"><input type="hidden" id="a3">
                <input type="hidden" id="a4"><input type="hidden" id="a5"><input type="hidden" id="a6">
            </div>
        </div>
    </div>

    <!-- RESULT PANEL -->
    <div class="col-lg-5">
        <div class="civic-sheet">
            <div class="civic-sheet-head">
                <h3 class="civic-sheet-title">
                    <i class="fas fa-chart-bar" style="color:var(--terracotta);"></i>
                    <span>Profil Rekomendasi Rumpun</span>
                </h3>
            </div>
            <div class="civic-sheet-body">
                <div id="result">
                    <div class="p-4 text-center" style="background:var(--surface-alt); border:1px dashed var(--line-strong); border-radius:var(--r-sm);">
                        <i class="fas fa-clipboard-check mb-2" style="font-size:1.6rem; color:var(--ink-faint);"></i>
                        <div style="font-weight:700; color:var(--ink); margin-bottom:4px;">Belum Ada Hasil Pemetaan</div>
                        <div class="text-muted-civic" style="font-size:0.84rem;">
                            Selesaikan keenam pertanyaan di samping untuk melihat rekomendasi rumpun keilmuan dan program studi lanjutan yang selaras dengan minat Anda.
                        </div>
                    </div>
                </div>

                <div id="bars" style="display:none; margin-top:20px; padding-top:18px; border-top:1px solid var(--line-subtle);">
                    <div class="font-mono mb-3" style="font-size:0.72rem; font-weight:700; text-transform:uppercase; color:var(--ink-muted);">
                        Distribusi Indeks Kecocokan Minat
                    </div>
                    <div id="barsInner"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function(){
    var qs = [
        {
            key: 'a1',
            title: 'Bidang keilmuan apa yang paling memicu rasa ingin tahu Anda?',
            opts: [
                {v:'tech',      ic:'fa-laptop-code',       t:'Teknologi & Komputasi',  d:'Pemrograman, rekayasa perangkat lunak, jaringan, dan sistem digital.'},
                {v:'health',    ic:'fa-heartbeat',         t:'Kesehatan & Hayati',     d:'Farmasi, keperawatan, gizi klinis, dan laboratorium medis.'},
                {v:'business',  ic:'fa-briefcase',         t:'Ekonomi & Bisnis',       d:'Manajemen organisasi, akuntansi, kewirausahaan, dan niaga.'},
                {v:'social',    ic:'fa-comments',          t:'Sosial & Kebijakan',     d:'Komunikasi publik, hubungan masyarakat, hukum, dan organisasi.'},
                {v:'creative',  ic:'fa-palette',           t:'Desain & Media Kreatif', d:'Desain komunikasi visual, arsitektur ruang, dan produksi media.'},
                {v:'education', ic:'fa-chalkboard-teacher',t:'Pendidikan & Literasi',  d:'Pengajaran, bimbingan konseling, dan pengembangan kurikulum.'}
            ]
        },
        {
            key: 'a2',
            title: 'Aktivitas praktik seperti apa yang paling Anda nikmati?',
            opts: [
                {v:'build',  ic:'fa-cogs',               t:'Merancang & Membangun Sistem', d:'Merakit prototipe, eksperimen teknis, dan membuat solusi kerja.'},
                {v:'help',   ic:'fa-hand-holding-heart', t:'Pelayanan & Pendampingan',     d:'Membantu pemulihan, ketelitian observasi, dan kepedulian langsung.'},
                {v:'sell',   ic:'fa-bullseye',           t:'Perencanaan & Strategi Target',d:'Mengelola sumber daya, negosiasi, dan pengembangan usaha.'},
                {v:'speak',  ic:'fa-microphone',         t:'Diskusi & Presentasi Publik',  d:'Menyusun argumen, memimpin forum, dan komunikasi persuasif.'},
                {v:'design', ic:'fa-pen-nib',            t:'Eksplorasi Visual & Estetika', d:'Mengolah tata letak, ilustrasi, fotografi, dan narasi visual.'},
                {v:'teach',  ic:'fa-book-open',          t:'Menjelaskan & Membimbing',     d:'Menyederhanakan materi rumit agar mudah dipahami orang lain.'}
            ]
        },
        {
            key: 'a3',
            title: 'Pendekatan kerja mana yang paling mencerminkan diri Anda?',
            opts: [
                {v:'logic',   ic:'fa-brain',         t:'Analitis & Logis',       d:'Menyukai pemecahan masalah terstruktur berbasis data.'},
                {v:'empathy', ic:'fa-seedling',      t:'Empatik & Telaten',      d:'Sabar, peduli pada kesejahteraan orang lain, dan cermat.'},
                {v:'lead',    ic:'fa-chess-king',    t:'Pengarah & Pengorganisasi', d:'Terbiasa menyusun rencana kerja dan mengoordinasi tim.'},
                {v:'network', ic:'fa-users',         t:'Kolaboratif & Komunikatif', d:'Mudah membangun jejaring dan bekerja lintas kelompok.'},
                {v:'art',     ic:'fa-magic',         t:'Imajinatif & Eksploratif',  d:'Senang mencoba pendekatan baru yang orisinal.'},
                {v:'mentor',  ic:'fa-user-graduate', t:'Edukatif & Suportif',    d:'Senang berbagi pengetahuan dan mendampingi perkembangan rekan.'}
            ]
        },
        {
            key: 'a4',
            title: 'Kelompok mata pelajaran apa yang paling Anda kuasai?',
            opts: [
                {v:'math', ic:'fa-square-root-alt', t:'Matematika & Informatika', d:'Penalaran kuantitatif, rumus, dan algoritma.'},
                {v:'bio',  ic:'fa-dna',             t:'Biologi & Kimia',          d:'Ilmu hayati, reaksi zat, dan anatomi.'},
                {v:'econ', ic:'fa-chart-line',      t:'Ekonomi & Akuntansi',      d:'Arus keuangan, pasar, dan manajemen.'},
                {v:'indo', ic:'fa-pen-fancy',       t:'Bahasa & Ilmu Sosial',     d:'Sastra, sosiologi, sejarah, dan wacana publik.'},
                {v:'art',  ic:'fa-paint-brush',     t:'Seni Budaya & Prakarya',   d:'Rupa, kriya, desain, dan pertunjukan.'},
                {v:'ped',  ic:'fa-school',          t:'Kajian Kependidikan',      d:'Literasi belajar dan psikologi perkembangan.'}
            ]
        },
        {
            key: 'a5',
            title: 'Orientasi karier jangka panjang apa yang ingin Anda tuju?',
            opts: [
                {v:'engineer',     ic:'fa-microchip',    t:'Insinyur / Spesialis TI',    d:'Pengembang perangkat lunak, analis data, atau keamanan siber.'},
                {v:'medic',        ic:'fa-user-md',      t:'Tenaga Kesehatan',           d:'Apoteker, perawat profesional, ahli gizi, atau analis medis.'},
                {v:'entrepreneur', ic:'fa-store',        t:'Wirausaha / Eksekutif Bisnis', d:'Pendiri usaha, akuntan publik, atau manajer bisnis.'},
                {v:'creator',      ic:'fa-camera-retro', t:'Desainer / Direktur Kreatif', d:'Desainer produk/visual, kreator multimedia, atau arsitek.'},
                {v:'public',       ic:'fa-bullhorn',     t:'Praktisi Komunikasi / Publik', d:'Jurnalis, analis kebijakan publik, atau hubungan masyarakat.'},
                {v:'teacher',      ic:'fa-chalkboard',   t:'Pendidik / Akademisi',       d:'Guru, dosen, konselor pendidikan, atau peneliti.'}
            ]
        },
        {
            key: 'a6',
            title: 'Suasana belajar dan bekerja seperti apa yang membuat Anda produktif?',
            opts: [
                {v:'calm',   ic:'fa-compass',    t:'Tenang & Terfokus',       d:'Lingkungan kerja teratur dengan minim gangguan.'},
                {v:'fast',   ic:'fa-bolt',       t:'Dinamis & Tanggap Cepat', d:'Siap menghadapi situasi lapangan yang bergerak cepat.'},
                {v:'people', ic:'fa-user-friends',t:'Interaktif dengan Masyarakat', d:'Banyak berdialog dan bertemu beragam orang.'},
                {v:'detail', ic:'fa-search',     t:'Presisi & Berstandar Baku', d:'Mengutamakan akurasi tinggi dan prosedur ketat.'},
                {v:'solo',   ic:'fa-user',       t:'Mandiri & Otonom',        d:'Nyaman menyelesaikan tanggung jawab secara independen.'},
                {v:'team',   ic:'fa-users-cog',  t:'Sinergi Tim Kolektif',    d:'Bersemangat dalam diskusi kelompok dan proyek bersama.'}
            ]
        }
    ];

    var step = 1;
    var warnBox = document.getElementById('qWarn');

    function updateStepper() {
        for (var i = 1; i <= 6; i++) {
            var dot = document.getElementById('dot' + i);
            var answered = !!document.getElementById(qs[i - 1].key).value;
            dot.className = 'diag-step' + (i === step ? ' active' : (answered ? ' done' : ''));
        }
        document.getElementById('stepText').textContent = step;
        document.getElementById('prog').style.width = (((step - 1) / 5) * 100) + '%';
        document.getElementById('btnBack').disabled = (step === 1);
        document.getElementById('btnNext').innerHTML = (step === 6)
            ? '<i class="fas fa-check-circle"></i> <span>Proses Rekomendasi</span>'
            : '<span>Selanjutnya</span> <i class="fas fa-arrow-right"></i>';
    }

    function renderQuestion() {
        var q = qs[step - 1];
        var chosen = document.getElementById(q.key).value;
        warnBox && warnBox.classList.add('d-none');

        var cards = q.opts.map(function(o){
            var sel = (chosen === o.v) ? 'selected' : '';
            return '<div class="opt-card ' + sel + '" data-k="' + q.key + '" data-v="' + o.v + '">' +
                '<div class="opt-icon"><i class="fas ' + o.ic + '"></i></div>' +
                '<div>' +
                    '<div style="font-weight:700; color:var(--ink); font-size:0.92rem;">' + o.t + '</div>' +
                    '<div class="text-muted-civic" style="font-size:0.8rem; line-height:1.45; margin-top:2px;">' + o.d + '</div>' +
                '</div>' +
            '</div>';
        }).join('');

        document.getElementById('qBox').innerHTML =
            '<div class="mb-3">' +
                '<div class="civic-kicker">Pertanyaan 0' + step + '</div>' +
                '<h3 style="font-size:1.12rem; margin-bottom:4px;">' + q.title + '</h3>' +
                '<div class="text-muted-civic" style="font-size:0.82rem;">Pilih satu pernyataan yang paling sesuai dengan kecenderungan Anda.</div>' +
            '</div>' +
            '<div class="opt-grid">' + cards + '</div>';

        updateStepper();
    }

    document.getElementById('qBox').addEventListener('click', function(e){
        var card = e.target.closest('.opt-card');
        if (!card) return;
        document.getElementById(card.getAttribute('data-k')).value = card.getAttribute('data-v');
        renderQuestion();
    });

    document.getElementById('btnBack').addEventListener('click', function(){
        if (step > 1) {
            step--;
            renderQuestion();
        }
    });

    document.getElementById('btnResetQuiz').addEventListener('click', function(){
        for (var i = 1; i <= 6; i++) {
            document.getElementById('a' + i).value = '';
        }
        step = 1;
        document.getElementById('bars').style.display = 'none';
        renderQuestion();
    });

    document.getElementById('btnNext').addEventListener('click', async function(){
        var curKey = qs[step - 1].key;
        if (!document.getElementById(curKey).value) {
            warnBox && warnBox.classList.remove('d-none');
            return;
        }

        if (step < 6) {
            step++;
            renderQuestion();
            return;
        }

        var payload = new URLSearchParams();
        for (var i = 1; i <= 6; i++) {
            payload.append('a' + i, document.getElementById('a' + i).value);
        }

        var btn = document.getElementById('btnNext');
        btn.disabled = true;

        try {
            var res = await fetch("<?= base_url('matching-jurusan/submit') ?>", {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: payload.toString()
            });
            var json = await res.json();
            btn.disabled = false;

            if (!json.ok) {
                document.getElementById('result').innerHTML =
                    '<div class="civic-alert civic-alert-err mb-0">' + (json.message || 'Gagal memproses hasil.') + '</div>';
                return;
            }

            var r = json.result;
            var majorsHtml = (r.majors || []).map(function(m, idx){
                return '<div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px dashed var(--line-subtle);">' +
                    '<span style="font-weight:700; color:var(--ink);">' + m + '</span>' +
                    '<span class="font-mono text-muted-civic" style="font-size:0.74rem;">PRIORITAS #' + (idx + 1) + '</span>' +
                '</div>';
            }).join('');

            var reasonsHtml = (r.reasons || []).map(function(x){
                return '<li style="margin-bottom:4px;">' + x + '</li>';
            }).join('');

            document.getElementById('result').innerHTML =
                '<div class="p-3 mb-3" style="background:var(--indigo-soft); border:1px solid var(--indigo-line); border-radius:var(--r-sm);">' +
                    '<div class="font-mono" style="font-size:0.7rem; color:var(--indigo); font-weight:700; text-transform:uppercase;">Rumpun Utama Terpilih</div>' +
                    '<div style="font-size:1.25rem; font-weight:800; color:var(--ink); margin:2px 0 4px;">Bidang ' + r.top[0].label + '</div>' +
                    '<div style="font-size:0.8rem; color:var(--ink-2);">Alternatif Kedua: <strong>Bidang ' + r.top[1].label + '</strong></div>' +
                '</div>' +
                '<div class="mb-3">' +
                    '<div class="font-mono text-muted-civic mb-1" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Rekomendasi Program Studi Lanjutan</div>' +
                    majorsHtml +
                '</div>' +
                '<div>' +
                    '<div class="font-mono text-muted-civic mb-1" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Dasar Pertimbangan</div>' +
                    '<ul class="pl-3 mb-0 text-muted-civic" style="font-size:0.84rem; line-height:1.55;">' +
                        (reasonsHtml || '<li>Pola jawaban Anda menunjukkan kecenderungan kuat pada rumpun ini.</li>') +
                    '</ul>' +
                '</div>';

            document.getElementById('bars').style.display = 'block';
            var labelMap = {
                tech: 'Teknologi', health: 'Kesehatan', business: 'Ekonomi & Bisnis',
                social: 'Sosial & Publik', creative: 'Desain & Kreatif', education: 'Pendidikan'
            };
            var barsHtml = Object.entries(r.scores || {}).map(function(entry){
                var k = entry[0];
                var v = Math.min(100, Math.round(entry[1]));
                return '<div class="score-row">' +
                    '<div class="d-flex justify-content-between mb-1" style="font-size:0.8rem;">' +
                        '<span style="font-weight:600;">' + (labelMap[k] || k) + '</span>' +
                        '<span class="font-mono">' + v + ' poin</span>' +
                    '</div>' +
                    '<div class="score-track"><div class="score-fill" style="width:' + v + '%;"></div></div>' +
                '</div>';
            }).join('');
            document.getElementById('barsInner').innerHTML = barsHtml;
        } catch (err) {
            btn.disabled = false;
        }
    });

    renderQuestion();
})();
</script>
<?= $this->endSection() ?>
