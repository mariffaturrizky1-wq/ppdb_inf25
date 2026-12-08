<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$feedbacks = $feedbacks ?? [];

$formatKeluhan = function ($raw): array {
    if (empty($raw)) {
        return [];
    }
    if (is_array($raw)) {
        return $raw;
    }
    $decoded = json_decode((string) $raw, true);
    if (is_array($decoded)) {
        return array_values(array_filter($decoded));
    }
    return [trim((string) $raw)];
};
?>

<style>
  .modal-content {
    border: 1px solid var(--line-strong);
    border-radius: var(--r-md);
    background: var(--surface);
  }
  .modal-header {
    background: var(--surface-alt);
    border-bottom: 1px solid var(--line);
  }
</style>

<div class="civic-sheet">
    <div class="civic-sheet-head">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <input id="fbSearch" type="search" class="civic-input" style="width:260px;" placeholder="Cari nama, keluhan, atau kecamatan...">
            <select id="fbGender" class="civic-select" style="width:170px;">
                <option value="">Semua Gender</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="civic-badge">Total: <span id="fbTotalCount" class="ml-1"><?= count($feedbacks) ?></span></span>
            <button type="button" id="btnExportCsv" class="btn-civic btn-civic-outline btn-civic-sm">
                <i class="fas fa-download"></i>
                <span>Unduh CSV</span>
            </button>
        </div>
    </div>

    <div class="p-0">
        <div class="civic-table-wrap" style="border:none; border-radius:0;">
            <table class="civic-table" id="fbTable">
                <thead>
                    <tr>
                        <th style="width:70px;">ID</th>
                        <th>Pengirim &amp; Domisili</th>
                        <th>Gender</th>
                        <th>Kategori Evaluasi</th>
                        <th>Waktu Masuk</th>
                        <th style="text-align:right;">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedbacks)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted-civic py-5">
                                Belum ada masukan evaluasi layanan yang tercatat.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($feedbacks as $row): ?>
                            <?php
                            $id      = $row['id'] ?? '';
                            $nama    = $row['nama'] ?? '-';
                            $jk      = $row['jenis_kelamin'] ?? '-';
                            $tags    = $formatKeluhan($row['keluhan'] ?? '');
                            $tagsStr = implode(', ', $tags);
                            $loc     = trim(implode(', ', array_filter([$row['desa'] ?? '', $row['kecamatan'] ?? '', $row['kabupaten'] ?? ''])));
                            $ket     = $row['keterangan'] ?? '';
                            $foto    = $row['foto'] ?? '';
                            $fotoUrl = '';
                            if (!empty($foto)) {
                                $fotoUrl = (strpos($foto, 'http') === 0) ? $foto : base_url('uploads/feedback/' . $foto);
                            }
                            $created = $row['created_at'] ?? '';
                            $searchBlob = strtolower($nama . ' ' . $loc . ' ' . $tagsStr . ' ' . $ket);
                            ?>
                            <tr class="fb-row"
                                data-search="<?= esc($searchBlob) ?>"
                                data-jk="<?= esc($jk) ?>"
                                data-id="<?= esc($id) ?>"
                                data-nama="<?= esc($nama) ?>"
                                data-loc="<?= esc($loc ?: '-') ?>"
                                data-tags="<?= esc($tagsStr ?: '-') ?>"
                                data-ket="<?= esc($ket ?: 'Tidak ada keterangan tambahan.') ?>"
                                data-foto="<?= esc($fotoUrl) ?>"
                                data-created="<?= esc($created ?: '-') ?>">
                                <td class="font-mono text-muted-civic">#<?= esc($id) ?></td>
                                <td>
                                    <div style="font-weight:700;"><?= esc($nama) ?></div>
                                    <div class="text-muted-civic" style="font-size:0.78rem;"><?= esc($loc ?: 'Wilayah tidak dicantumkan') ?></div>
                                </td>
                                <td>
                                    <span class="civic-badge"><?= esc($jk) ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($tags)): ?>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ($tags as $t): ?>
                                                <span class="civic-badge civic-badge-warn" style="text-transform:none;"><?= esc($t) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted-civic">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-mono text-muted-civic" style="font-size:0.78rem;">
                                    <?= !empty($created) ? date('d M Y, H:i', strtotime($created)) : '-' ?>
                                </td>
                                <td style="text-align:right;">
                                    <button type="button" class="btn-civic btn-civic-outline btn-civic-sm btn-fb-detail">
                                        Lihat Rincian
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DETAIL MODAL -->
<div class="modal fade" id="fbModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="font-weight:800; font-size:1.05rem;">Rincian Evaluasi Masyarakat</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7 mb-3 mb-md-0">
                        <div class="mb-2">
                            <span class="font-mono text-muted-civic" style="font-size:0.72rem;">PENGIRIM</span>
                            <div style="font-weight:800; font-size:1.05rem;" id="mNama">-</div>
                            <div class="text-muted-civic" style="font-size:0.84rem;" id="mMeta">-</div>
                        </div>

                        <div class="mb-3 pt-2" style="border-top:1px dashed var(--line-subtle);">
                            <span class="font-mono text-muted-civic" style="font-size:0.72rem;">KATEGORI KELUHAN / EVALUASI</span>
                            <div style="font-weight:700; margin-top:2px;" id="mTags">-</div>
                        </div>

                        <div class="pt-2" style="border-top:1px dashed var(--line-subtle);">
                            <span class="font-mono text-muted-civic" style="font-size:0.72rem;">URAIAN LENGKAP</span>
                            <p class="mt-1 mb-0" id="mKet" style="white-space:pre-line; font-size:0.9rem; color:var(--ink-2);"></p>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <span class="font-mono text-muted-civic d-block mb-2" style="font-size:0.72rem;">LAMPIRAN FOTO</span>
                        <div id="mFotoEmpty" class="p-4 text-center text-muted-civic" style="background:var(--surface-alt); border:1px dashed var(--line); border-radius:var(--r-sm); font-size:0.84rem;">
                            Tidak ada lampiran foto.
                        </div>
                        <a id="mFotoLink" href="#" target="_blank" rel="noopener" class="d-none">
                            <img id="mFotoImg" src="" alt="Lampiran" class="img-fluid" style="border-radius:var(--r-sm); border:1px solid var(--line);">
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function(){
    var q = document.getElementById('fbSearch');
    var g = document.getElementById('fbGender');
    var rows = Array.prototype.slice.call(document.querySelectorAll('.fb-row'));

    function filterRows() {
        var term = (q ? q.value : '').toLowerCase().trim();
        var gender = g ? g.value : '';
        rows.forEach(function(r){
            var okSearch = r.getAttribute('data-search').indexOf(term) !== -1;
            var okGender = !gender || r.getAttribute('data-jk') === gender;
            r.style.display = (okSearch && okGender) ? '' : 'none';
        });
    }

    q && q.addEventListener('input', filterRows);
    g && g.addEventListener('change', filterRows);

    $(document).on('click', '.btn-fb-detail', function(){
        var tr = $(this).closest('tr');
        $('#mNama').text(tr.data('nama'));
        $('#mMeta').text(tr.data('jk') + ' • ' + tr.data('loc') + ' • ' + tr.data('created'));
        $('#mTags').text(tr.data('tags'));
        $('#mKet').text(tr.data('ket'));

        var foto = tr.data('foto');
        if (foto) {
            $('#mFotoEmpty').addClass('d-none');
            $('#mFotoImg').attr('src', foto);
            $('#mFotoLink').attr('href', foto).removeClass('d-none');
        } else {
            $('#mFotoLink').addClass('d-none');
            $('#mFotoEmpty').removeClass('d-none');
        }
        $('#fbModal').modal('show');
    });

    var exportBtn = document.getElementById('btnExportCsv');
    if (exportBtn) {
        exportBtn.addEventListener('click', function(){
            var csv = ['"ID","Nama","Gender","Domisili","Kategori","Keterangan","Waktu"'];
            rows.forEach(function(r){
                if (r.style.display === 'none') return;
                var cols = [
                    r.getAttribute('data-id'),
                    r.getAttribute('data-nama'),
                    r.getAttribute('data-jk'),
                    r.getAttribute('data-loc'),
                    r.getAttribute('data-tags'),
                    r.getAttribute('data-ket'),
                    r.getAttribute('data-created')
                ].map(function(v){ return '"' + String(v || '').replace(/"/g, '""') + '"'; });
                csv.push(cols.join(','));
            });
            var blob = new Blob([csv.join('\n')], {type: 'text/csv;charset=utf-8;'});
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'evaluasi-ppdb-brebes.csv';
            a.click();
        });
    }
})();
</script>
<?= $this->endSection() ?>
