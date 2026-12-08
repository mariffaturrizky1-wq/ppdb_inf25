<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AdminValidasi extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $rows = $db->table('pendaftaran p')
            ->select('p.*, s1.nama_sekolah AS sekolah_pilihan1, j.nama AS nama_jalur')
            ->join('tbl_datasekolah s1', 's1.id_sekolah = p.id_sekolah', 'left')
            ->join('tbl_jalur j', 'j.id = p.jalur_id', 'left')
            ->orderBy('p.id_pendaftaran', 'DESC')
            ->get()
            ->getResultArray();

        $id = (int) ($this->request->getGet('id') ?? 0);
        if ($id === 0 && !empty($rows)) {
            $id = (int) $rows[0]['id_pendaftaran'];
        }

        $detail = null;
        $dok = [];

        if ($id > 0) {
            $detail = $db->table('pendaftaran p')
                ->select('p.*, s1.nama_sekolah AS sekolah_pilihan1, s2.nama_sekolah AS sekolah_pilihan2, j.nama AS nama_jalur, k.nama_kecamatan, d.nama AS nama_desa')
                ->join('tbl_datasekolah s1', 's1.id_sekolah = p.id_sekolah', 'left')
                ->join('tbl_datasekolah s2', 's2.id_sekolah = p.id_sekolah2', 'left')
                ->join('tbl_jalur j', 'j.id = p.jalur_id', 'left')
                ->join('tbl_kecamatan k', 'k.id_kecamatan = p.kecamatan_id', 'left')
                ->join('tbl_desa d', 'd.id = p.desa_id', 'left')
                ->where('p.id_pendaftaran', $id)
                ->get()
                ->getRowArray();

            if ($detail) {
                $dok = $db->table('tbl_dokumen')
                    ->where('pendaftaran_id', $id)
                    ->get()
                    ->getResultArray();
            }
        }

        return view('admin/validasi_gabung', [
            'title'    => 'Validasi Pendaftar',
            'subtitle' => 'Meja Verifikasi Berkas & Keputusan',
            'rows'     => $rows,
            'detail'   => $detail,
            'dok'      => $dok,
            'activeId' => $id,
        ]);
    }

    public function setStatus()
    {
        $db = db_connect();

        $id     = (int) $this->request->getPost('id_pendaftaran');
        $status = $this->request->getPost('status');
        $ket    = $this->request->getPost('keterangan');

        if ($id <= 0) {
            return redirect()->to(base_url('admin/validasi'))->with('pesan', 'ID pendaftaran tidak valid.');
        }

        if (!in_array($status, ['diterima', 'ditolak', 'submit'], true)) {
            return redirect()->to(base_url('admin/validasi?id=' . $id))->with('pesan', 'Status keputusan tidak valid.');
        }

        $ok = $db->table('pendaftaran')
            ->where('id_pendaftaran', $id)
            ->update([
                'status'     => $status,
                'keterangan' => $ket ?: null,
            ]);

        if (!$ok) {
            $err = $db->error();
            return redirect()->to(base_url('admin/validasi?id=' . $id))->with('pesan', 'Gagal memperbarui status: ' . ($err['message'] ?? 'error'));
        }

        $db->table('tbl_log')->insert([
            'pendaftaran_id' => $id,
            'user_id'        => session()->get('id_user') ?? null,
            'aksi'           => 'KEPUTUSAN ADMIN: ' . strtoupper($status),
            'waktu'          => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('admin/validasi?id=' . $id))->with('pesan', 'Keputusan pendaftaran berhasil disimpan.');
    }

    public function viewDokumen($idDok)
    {
        $db = db_connect();

        $dok = $db->table('tbl_dokumen')
            ->where('id', (int) $idDok)
            ->get()
            ->getRowArray();

        if (!$dok) {
            return $this->response->setStatusCode(404)->setBody('Dokumen tidak ditemukan.');
        }

        $relPath = ltrim((string) $dok['file_path'], '/\\');
        $fullPath = FCPATH . $relPath;
        if (!is_file($fullPath)) {
            $fullPath = WRITEPATH . $relPath;
        }

        if (!is_file($fullPath)) {
            return $this->response->setStatusCode(404)->setBody('Berkas fisik tidak ditemukan di server.');
        }

        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($fullPath) . '"')
            ->setBody(file_get_contents($fullPath));
    }

    public function setDokumenStatus()
    {
        $db = db_connect();

        $idDok         = (int) $this->request->getPost('id_dokumen');
        $idPendaftaran = (int) $this->request->getPost('id_pendaftaran');
        $status        = $this->request->getPost('status');

        if ($idDok <= 0 || $idPendaftaran <= 0) {
            return redirect()->back()->with('pesan', 'Data dokumen tidak valid.');
        }

        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return redirect()->back()->with('pesan', 'Status dokumen tidak valid.');
        }

        $ok = $db->table('tbl_dokumen')
            ->where('id', $idDok)
            ->where('pendaftaran_id', $idPendaftaran)
            ->update(['status' => $status]);

        if (!$ok) {
            $err = $db->error();
            return redirect()->to(base_url('admin/validasi?id=' . $idPendaftaran))
                ->with('pesan', 'Gagal memperbarui dokumen: ' . ($err['message'] ?? 'error'));
        }

        $docs = $db->table('tbl_dokumen')
            ->select('status')
            ->where('pendaftaran_id', $idPendaftaran)
            ->get()
            ->getResultArray();

        $hasRejected = false;
        $allApproved = !empty($docs);

        foreach ($docs as $d) {
            $s = $d['status'] ?? 'pending';
            if (in_array($s, ['rejected', 'invalid'], true)) {
                $hasRejected = true;
            }
            if (!in_array($s, ['approved', 'valid'], true)) {
                $allApproved = false;
            }
        }

        if ($hasRejected) {
            $db->table('pendaftaran')->where('id_pendaftaran', $idPendaftaran)->update(['status' => 'ditolak']);
        } elseif ($allApproved) {
            $db->table('pendaftaran')->where('id_pendaftaran', $idPendaftaran)->update(['status' => 'diterima']);
        } else {
            $db->table('pendaftaran')->where('id_pendaftaran', $idPendaftaran)->update(['status' => 'submit']);
        }

        $db->table('tbl_log')->insert([
            'pendaftaran_id' => $idPendaftaran,
            'user_id'        => session()->get('id_user') ?? null,
            'aksi'           => 'VERIFIKASI DOKUMEN #' . $idDok . ': ' . strtoupper($status),
            'waktu'          => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('admin/validasi?id=' . $idPendaftaran))
            ->with('pesan', 'Status dokumen berhasil diperbarui.');
    }
}
