<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Perbaikan extends BaseController
{
    private function findUserPendaftaran($db): ?array
    {
        $idUser = (int) session()->get('id_user');
        if ($idUser > 0) {
            $row = $db->table('pendaftaran')
                ->where('id_user', $idUser)
                ->orderBy('id_pendaftaran', 'DESC')
                ->get()
                ->getRowArray();
            if ($row) {
                return $row;
            }
        }

        $nisn = session()->get('nisn');
        if (!empty($nisn)) {
            return $db->table('pendaftaran')
                ->where('nisn', $nisn)
                ->orderBy('id_pendaftaran', 'DESC')
                ->get()
                ->getRowArray();
        }

        return null;
    }

    public function index()
    {
        if (!session()->get('login')) {
            session()->setFlashdata('pesan', 'Anda belum login.');
            return redirect()->to(base_url('auth/login'));
        }

        $db = db_connect();
        $pendaftaran = $this->findUserPendaftaran($db);

        if (!$pendaftaran) {
            session()->setFlashdata('error', 'Data pendaftaran tidak ditemukan.');
            return redirect()->to(base_url('pendaftaran'));
        }

        $dokumen = $db->table('tbl_dokumen')
            ->where('pendaftaran_id', $pendaftaran['id_pendaftaran'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title'       => 'Perbaikan Dokumen',
            'subtitle'    => 'Unggah Ulang Berkas Persyaratan',
            'pendaftaran' => $pendaftaran,
            'dokumen'     => $dokumen,
        ];

        return view('Perbaikan/index', $data);
    }

    public function upload()
    {
        if (!session()->get('login')) {
            session()->setFlashdata('pesan', 'Anda belum login.');
            return redirect()->to(base_url('auth/login'));
        }

        $db = db_connect();
        $pendaftaran = $this->findUserPendaftaran($db);

        if (!$pendaftaran) {
            session()->setFlashdata('error', 'Data pendaftaran tidak ditemukan.');
            return redirect()->to(base_url('pendaftaran'));
        }

        $idDok = (int) $this->request->getPost('id_dokumen');
        if (!$idDok) {
            session()->setFlashdata('pesan', 'Dokumen tidak valid.');
            return redirect()->back();
        }

        $dok = $db->table('tbl_dokumen')
            ->where('id', $idDok)
            ->where('pendaftaran_id', $pendaftaran['id_pendaftaran'])
            ->get()
            ->getRowArray();

        if (!$dok) {
            session()->setFlashdata('pesan', 'Dokumen tidak ditemukan.');
            return redirect()->back();
        }

        $file = $this->request->getFile('file_dokumen');
        if (!$file || !$file->isValid()) {
            session()->setFlashdata('pesan', 'Berkas unggahan tidak valid.');
            return redirect()->back();
        }

        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, $allowed, true)) {
            session()->setFlashdata('pesan', 'Format berkas wajib PDF, JPG, JPEG, atau PNG.');
            return redirect()->back();
        }

        $uploadDir = FCPATH . 'uploads/ppdb';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newName = $file->getRandomName();
        if (!$file->move($uploadDir, $newName)) {
            session()->setFlashdata('pesan', 'Gagal memindahkan berkas ke server.');
            return redirect()->back();
        }

        $newPath = "uploads/ppdb/{$newName}";

        $db->transBegin();
        try {
            $db->table('tbl_dokumen')
                ->where('id', $idDok)
                ->update([
                    'file_path' => $newPath,
                    'status'    => 'pending',
                ]);

            $db->table('pendaftaran')
                ->where('id_pendaftaran', $pendaftaran['id_pendaftaran'])
                ->update([
                    'status' => 'submit',
                ]);

            $db->table('tbl_log')->insert([
                'pendaftaran_id' => $pendaftaran['id_pendaftaran'],
                'user_id'        => session()->get('id_user') ?? null,
                'aksi'           => 'UPLOAD ULANG DOKUMEN: ' . ($dok['jenis'] ?? '-'),
                'waktu'          => date('Y-m-d H:i:s'),
            ]);

            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi database gagal.');
            }

            $db->transCommit();
            session()->setFlashdata('success', 'Berkas ' . ($dok['jenis'] ?? '') . ' berhasil diunggah ulang dan kembali menunggu verifikasi panitia.');
            return redirect()->to(base_url('validasi'));
        } catch (\Throwable $e) {
            $db->transRollback();
            session()->setFlashdata('pesan', 'Gagal mengunggah ulang berkas: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
