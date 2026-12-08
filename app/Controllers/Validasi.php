<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Validasi extends Controller
{
    public function index()
    {
        $db = db_connect();

        $idUser = session()->get('id_user');
        if (!$idUser) {
            return redirect()->to(base_url('auth/login'))
                ->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $pendaftaran = $db->table('pendaftaran p')
            ->select('p.*, s1.nama_sekolah AS sekolah_pilihan1, s2.nama_sekolah AS sekolah_pilihan2, j.nama AS nama_jalur, k.nama_kecamatan, d.nama AS nama_desa')
            ->join('tbl_datasekolah s1', 's1.id_sekolah = p.id_sekolah', 'left')
            ->join('tbl_datasekolah s2', 's2.id_sekolah = p.id_sekolah2', 'left')
            ->join('tbl_jalur j', 'j.id = p.jalur_id', 'left')
            ->join('tbl_kecamatan k', 'k.id_kecamatan = p.kecamatan_id', 'left')
            ->join('tbl_desa d', 'd.id = p.desa_id', 'left')
            ->where('p.id_user', (int) $idUser)
            ->orderBy('p.id_pendaftaran', 'DESC')
            ->get()
            ->getRowArray();

        if (!$pendaftaran && session()->get('nisn')) {
            $pendaftaran = $db->table('pendaftaran p')
                ->select('p.*, s1.nama_sekolah AS sekolah_pilihan1, s2.nama_sekolah AS sekolah_pilihan2, j.nama AS nama_jalur, k.nama_kecamatan, d.nama AS nama_desa')
                ->join('tbl_datasekolah s1', 's1.id_sekolah = p.id_sekolah', 'left')
                ->join('tbl_datasekolah s2', 's2.id_sekolah = p.id_sekolah2', 'left')
                ->join('tbl_jalur j', 'j.id = p.jalur_id', 'left')
                ->join('tbl_kecamatan k', 'k.id_kecamatan = p.kecamatan_id', 'left')
                ->join('tbl_desa d', 'd.id = p.desa_id', 'left')
                ->where('p.nisn', session()->get('nisn'))
                ->orderBy('p.id_pendaftaran', 'DESC')
                ->get()
                ->getRowArray();
        }

        if (!$pendaftaran) {
            return redirect()->to(base_url('pendaftaran'))
                ->with('error', 'Anda belum mengirim formulir pendaftaran. Silakan isi formulir terlebih dahulu.');
        }

        $reasonKeys = ['alasan_penolakan', 'alasan', 'catatan_admin', 'keterangan', 'catatan_validasi'];
        $alasan = '';
        foreach ($reasonKeys as $rk) {
            if (!empty($pendaftaran[$rk])) {
                $alasan = $pendaftaran[$rk];
                break;
            }
        }
        $pendaftaran['alasan_admin'] = $alasan;

        session()->set([
            'pendaftaran_id' => $pendaftaran['id_pendaftaran'],
            'nisn'           => $pendaftaran['nisn'],
            'no_pendaftaran' => $pendaftaran['no_pendaftaran'],
        ]);

        $dokumen = $db->table('tbl_dokumen')
            ->where('pendaftaran_id', (int) $pendaftaran['id_pendaftaran'])
            ->get()
            ->getResultArray();

        $log = $db->table('tbl_log')
            ->where('pendaftaran_id', (int) $pendaftaran['id_pendaftaran'])
            ->orderBy('waktu', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title'       => 'Status Validasi',
            'subtitle'    => 'Bukti & Status Verifikasi Pendaftaran',
            'pendaftaran' => $pendaftaran,
            'dokumen'     => $dokumen,
            'log'         => $log,
        ];

        return view('Validasi/index', $data);
    }

    public function viewDokumen($id)
    {
        $db = db_connect();

        $dok = $db->table('tbl_dokumen')
            ->where('id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$dok) {
            return $this->response->setStatusCode(404)->setBody('Dokumen tidak ditemukan.');
        }

        $relPath = ltrim((string) $dok['file_path'], '/\\');
        if (strpos($relPath, 'uploads/ppdb/') !== 0) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        $fullPath = FCPATH . $relPath;
        if (!is_file($fullPath)) {
            $fullPath = WRITEPATH . $relPath;
        }

        if (!is_file($fullPath)) {
            return $this->response->setStatusCode(404)->setBody('Berkas tidak ditemukan di server.');
        }

        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($fullPath) . '"')
            ->setBody(file_get_contents($fullPath));
    }
}
