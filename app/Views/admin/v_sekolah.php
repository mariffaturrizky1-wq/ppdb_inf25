<?= $this->extend('template/template-backend-admin') ?>
<?= $this->section('content') ?>

<?php
$totalSekolahCount = count($sekolah ?? []);
$totalKuotaSum = 0;
foreach (($sekolah ?? []) as $s) {
    $totalKuotaSum += (int) ($s['kuota'] ?? 0);
}
?>

<style>
  .modal-content {
    border: 1px solid var(--line-strong);
    border-radius: var(--r-md);
    box-shadow: var(--shadow-md);
    background: var(--surface);
  }
  .modal-header {
    background: var(--surface-alt);
    border-bottom: 1px solid var(--line);
    padding: 16px 20px;
  }
  .modal-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--ink);
  }
  .modal-footer {
    border-top: 1px solid var(--line-subtle);
    padding: 14px 20px;
  }
</style>

<?php if (session()->getFlashdata('success')): ?>
    <div class="civic-alert civic-alert-ok">
        <i class="fas fa-check-circle mt-1"></i>
        <div><?= esc(session()->getFlashdata('success')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="civic-alert civic-alert-err">
        <i class="fas fa-exclamation-triangle mt-1"></i>
        <div><?= esc(session()->getFlashdata('error')) ?></div>
    </div>
<?php endif; ?>

<!-- SUMMARY STRIP -->
<div class="row mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="civic-kpi">
            <div class="civic-kpi-top">
                <span class="civic-kpi-label">Satuan Pendidikan Ditampilkan</span>
                <div class="civic-kpi-icon"><i class="fas fa-school"></i></div>
            </div>
            <div class="civic-kpi-val"><?= number_format($totalSekolahCount) ?> <span style="font-size:0.9rem; font-weight:500; color:var(--ink-muted);">Sekolah</span></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="civic-kpi">
            <div class="civic-kpi-top">
                <span class="civic-kpi-label">Akumulasi Daya Tampung</span>
                <div class="civic-kpi-icon"><i class="fas fa-chair"></i></div>
            </div>
            <div class="civic-kpi-val"><?= number_format($totalKuotaSum) ?> <span style="font-size:0.9rem; font-weight:500; color:var(--ink-muted);">Kursi</span></div>
        </div>
    </div>
</div>

<!-- DATA TABLE SHEET -->
<div class="civic-sheet">
    <div class="civic-sheet-head">
        <form method="get" action="<?= base_url('sekolah') ?>" class="d-flex flex-wrap align-items-center gap-2">
            <input type="text"
                   name="keyword"
                   class="civic-input"
                   style="width: 280px; max-width: 100%;"
                   placeholder="Cari nama atau alamat sekolah..."
                   value="<?= esc($keyword ?? '') ?>">
            <button type="submit" class="btn-civic btn-civic-outline btn-civic-sm">
                <i class="fas fa-search"></i>
                <span>Cari</span>
            </button>
            <?php if (!empty($keyword)): ?>
                <a href="<?= base_url('sekolah') ?>" class="btn-civic btn-civic-ghost btn-civic-sm">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        <button type="button" class="btn-civic btn-civic-primary btn-civic-sm" data-toggle="modal" data-target="#add">
            <i class="fas fa-plus"></i>
            <span>Tambah Sekolah</span>
        </button>
    </div>

    <div class="p-0">
        <div class="civic-table-wrap" style="border:none; border-radius:0;">
            <table class="civic-table">
                <thead>
                    <tr>
                        <th style="width:56px;">No</th>
                        <th style="width:90px;">Kode</th>
                        <th>Nama Satuan Pendidikan</th>
                        <th>Alamat Sekolah</th>
                        <th style="width:130px; text-align:right;">Daya Tampung</th>
                        <th style="width:130px; text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sekolah)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($sekolah as $row): ?>
                            <?php
                            $kuota = (int) $row['kuota'];
                            $qBadge = 'civic-badge-ok';
                            if ($kuota < 300) {
                                $qBadge = 'civic-badge-warn';
                            } elseif ($kuota < 350) {
                                $qBadge = 'civic-badge-indigo';
                            }
                            ?>
                            <tr>
                                <td class="font-mono text-muted-civic"><?= $no++ ?></td>
                                <td class="font-mono">#<?= esc($row['id_sekolah']) ?></td>
                                <td style="font-weight:700;"><?= esc(trim($row['nama_sekolah'])) ?></td>
                                <td class="text-muted-civic" style="font-size:0.84rem;" title="<?= esc($row['alamat']) ?>">
                                    <?= esc(mb_strimwidth(trim($row['alamat']), 0, 72, '...')) ?>
                                </td>
                                <td style="text-align:right;">
                                    <span class="civic-badge <?= $qBadge ?>"><?= number_format($kuota) ?> kursi</span>
                                </td>
                                <td style="text-align:right;">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                class="btn-civic btn-civic-outline btn-civic-sm btn-edit"
                                                data-id="<?= esc($row['id_sekolah']) ?>"
                                                data-nama="<?= esc(trim($row['nama_sekolah'])) ?>"
                                                data-alamat="<?= esc(trim($row['alamat'])) ?>"
                                                data-kuota="<?= esc($row['kuota']) ?>"
                                                data-toggle="modal"
                                                data-target="#modalEdit"
                                                title="Ubah Data">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button type="button"
                                                class="btn-civic btn-civic-danger btn-civic-sm btn-delete"
                                                data-id="<?= esc($row['id_sekolah']) ?>"
                                                data-nama="<?= esc(trim($row['nama_sekolah'])) ?>"
                                                data-toggle="modal"
                                                data-target="#modalDelete"
                                                title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted-civic py-5">Tidak ada data sekolah yang sesuai pencarian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH SEKOLAH -->
<div class="modal fade" id="add" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Satuan Pendidikan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span>&times;</span>
                </button>
            </div>

            <form action="<?= base_url('sekolah/insertData') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="civic-label">Nama Sekolah <span class="req">*</span></label>
                        <input type="text" name="nama_sekolah" class="civic-input" placeholder="Contoh: SMAN 1 Brebes" required>
                    </div>
                    <div class="mb-3">
                        <label class="civic-label">Alamat Lengkap <span class="req">*</span></label>
                        <textarea name="alamat" class="civic-textarea" rows="3" placeholder="Jalan, Kecamatan, Kabupaten Brebes" required></textarea>
                    </div>
                    <div>
                        <label class="civic-label">Kuota Daya Tampung <span class="req">*</span></label>
                        <input type="number" name="kuota" class="civic-input font-mono" min="1" placeholder="360" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-civic btn-civic-primary btn-civic-sm">Simpan Sekolah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL UBAH SEKOLAH -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= base_url('sekolah/update') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_sekolah" id="edit_id">

                <div class="modal-header">
                    <h4 class="modal-title">Perbarui Data Sekolah</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="civic-label">Nama Sekolah <span class="req">*</span></label>
                        <input type="text" id="edit_nama" name="nama_sekolah" class="civic-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="civic-label">Alamat Lengkap <span class="req">*</span></label>
                        <textarea id="edit_alamat" name="alamat" class="civic-textarea" rows="3" required></textarea>
                    </div>
                    <div>
                        <label class="civic-label">Kuota Daya Tampung <span class="req">*</span></label>
                        <input type="number" id="edit_kuota" name="kuota" class="civic-input font-mono" min="1" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-civic btn-civic-primary btn-civic-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS SEKOLAH -->
<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= base_url('sekolah/delete') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_sekolah" id="delete_id">

                <div class="modal-header">
                    <h4 class="modal-title">Konfirmasi Penghapusan</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="civic-alert civic-alert-err mb-0">
                        <i class="fas fa-exclamation-triangle mt-1"></i>
                        <div>
                            Apakah Anda yakin ingin menghapus data <strong id="delete_nama">sekolah ini</strong>? Tindakan ini tidak dapat dibatalkan.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-civic btn-civic-outline btn-civic-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-civic btn-civic-terra btn-civic-sm">Ya, Hapus Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).on('click', '.btn-edit', function () {
    $('#edit_id').val($(this).data('id'));
    $('#edit_nama').val($(this).data('nama'));
    $('#edit_alamat').val($(this).data('alamat'));
    $('#edit_kuota').val($(this).data('kuota'));
});

$(document).on('click', '.btn-delete', function () {
    $('#delete_id').val($(this).data('id'));
    $('#delete_nama').text($(this).data('nama') || 'sekolah ini');
});
</script>
<?= $this->endSection() ?>
