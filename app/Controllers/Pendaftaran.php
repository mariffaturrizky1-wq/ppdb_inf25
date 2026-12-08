<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Pendaftaran extends Controller
{
    public function index()
    {
        $idUser = session()->get('id_user');
        if (!$idUser) {
            return redirect()->to(base_url('auth/login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $db = db_connect();

        $profile = $db->table('tbl_user_profile')
            ->where('id_user', (int) $idUser)
            ->get()
            ->getRowArray();

        $existing = $db->table('pendaftaran')
            ->where('id_user', (int) $idUser)
            ->orderBy('id_pendaftaran', 'DESC')
            ->get()
            ->getRowArray();

        $data = [
            'title'     => 'Pendaftaran PPDB',
            'subtitle'  => 'Formulir Pendaftaran Peserta Didik Baru',
            'sekolah'   => $db->table('tbl_datasekolah')->orderBy('nama_sekolah', 'ASC')->get()->getResultArray(),
            'jalur'     => $db->table('tbl_jalur')->where('aktif', 1)->get()->getResultArray(),
            'profile'   => $profile,
            'existing'  => $existing,
            'kecamatan' => $db->query("
                SELECT
                    id_kecamatan AS id,
                    nama_kecamatan AS nama
                FROM tbl_kecamatan
                ORDER BY nama_kecamatan ASC
            ")->getResultArray(),
        ];

        return view('pendaftaran/index', $data);
    }

    public function desa($kecamatanId)
    {
        $db = db_connect();

        $desa = $db->query("
            SELECT
                id,
                nama
            FROM tbl_desa
            WHERE id_kecamatan = ?
            ORDER BY nama ASC
        ", [(int) $kecamatanId])->getResultArray();

        return $this->response->setJSON($desa);
    }

    public function simpan()
    {
        $db = db_connect();

        $idUser = session()->get('id_user');
        if (!$idUser) {
            return redirect()->to(base_url('auth/login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $existing = $db->table('pendaftaran')
            ->where('id_user', (int) $idUser)
            ->orderBy('id_pendaftaran', 'DESC')
            ->get()
            ->getRowArray();

        if ($existing) {
            session()->set([
                'pendaftaran_id' => $existing['id_pendaftaran'],
                'nisn'           => $existing['nisn'],
                'no_pendaftaran' => $existing['no_pendaftaran'],
            ]);

            return redirect()->to(base_url('validasi'))
                ->with('error', 'Akun ini sudah memiliki data pendaftaran aktif. Silakan pantau status verifikasi di sini.');
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'nisn'         => 'required|numeric|exact_length[10]',
            'asal_sekolah' => 'required',
            'jalur_id'     => 'required|integer',
            'nilai'        => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            'alamat'       => 'required',
            'kecamatan_id' => 'required|integer',
            'desa_id'      => 'required|integer',
            'id_sekolah'   => 'required|integer',
            'pernyataan'   => 'required',
            'dok_kk'       => 'uploaded[dok_kk]|max_size[dok_kk,10240]|ext_in[dok_kk,pdf,jpg,jpeg,png]',
            'dok_akta'     => 'uploaded[dok_akta]|max_size[dok_akta,10240]|ext_in[dok_akta,pdf,jpg,jpeg,png]',
            'dok_ijazah'   => 'uploaded[dok_ijazah]|max_size[dok_ijazah,10240]|ext_in[dok_ijazah,pdf,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $tahun = date('Y');
        $rand  = str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        $noPendaftaran = "PPDB-BREBES-{$tahun}-{$rand}";

        $uploadDir = FCPATH . 'uploads/ppdb';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $fileKK     = $this->request->getFile('dok_kk');
        $fileAkta   = $this->request->getFile('dok_akta');
        $fileIjazah = $this->request->getFile('dok_ijazah');

        if (!$fileKK->isValid() || !$fileAkta->isValid() || !$fileIjazah->isValid()) {
            return redirect()->back()->withInput()->with('error', 'Unggahan berkas tidak valid.');
        }

        $kkName     = $fileKK->getRandomName();
        $aktaName   = $fileAkta->getRandomName();
        $ijazahName = $fileIjazah->getRandomName();

        $kkPath     = "uploads/ppdb/{$kkName}";
        $aktaPath   = "uploads/ppdb/{$aktaName}";
        $ijazahPath = "uploads/ppdb/{$ijazahName}";

        $nilaiRata = str_replace(',', '.', (string) $this->request->getPost('nilai'));

        $db->transBegin();

        try {
            $pendaftaranData = [
                'id_user'         => (int) $idUser,
                'nama_lengkap'    => $this->request->getPost('nama_lengkap'),
                'nisn'            => $this->request->getPost('nisn'),
                'asal_sekolah'    => $this->request->getPost('asal_sekolah'),
                'id_sekolah'      => (int) $this->request->getPost('id_sekolah'),
                'id_sekolah2'     => $this->request->getPost('id_sekolah2') ? (int) $this->request->getPost('id_sekolah2') : null,
                'nilai_rata_rata' => $nilaiRata,
                'tanggal_daftar'  => date('Y-m-d'),
                'jalur_id'        => (int) $this->request->getPost('jalur_id'),
                'alamat'          => $this->request->getPost('alamat'),
                'kecamatan_id'    => (int) $this->request->getPost('kecamatan_id'),
                'desa_id'         => (int) $this->request->getPost('desa_id'),
                'no_pendaftaran'  => $noPendaftaran,
                'status'          => 'submit',
            ];

            $ok = $db->table('pendaftaran')->insert($pendaftaranData);
            if (!$ok) {
                $err = $db->error();
                throw new \Exception('Insert pendaftaran gagal: ' . ($err['message'] ?? 'unknown error'));
            }

            $pendaftaranId = $db->insertID();

            if (!$fileKK->move($uploadDir, $kkName)) {
                throw new \Exception('Gagal memindahkan berkas KK.');
            }
            if (!$fileAkta->move($uploadDir, $aktaName)) {
                throw new \Exception('Gagal memindahkan berkas Akta.');
            }
            if (!$fileIjazah->move($uploadDir, $ijazahName)) {
                throw new \Exception('Gagal memindahkan berkas Ijazah.');
            }

            $okDok = $db->table('tbl_dokumen')->insertBatch([
                [
                    'pendaftaran_id' => $pendaftaranId,
                    'jenis'          => 'KK',
                    'file_path'      => $kkPath,
                    'status'         => 'pending',
                ],
                [
                    'pendaftaran_id' => $pendaftaranId,
                    'jenis'          => 'AKTA',
                    'file_path'      => $aktaPath,
                    'status'         => 'pending',
                ],
                [
                    'pendaftaran_id' => $pendaftaranId,
                    'jenis'          => 'IJAZAH',
                    'file_path'      => $ijazahPath,
                    'status'         => 'pending',
                ],
            ]);

            if (!$okDok) {
                $err = $db->error();
                throw new \Exception('Insert dokumen gagal: ' . ($err['message'] ?? 'unknown error'));
            }

            $okLog = $db->table('tbl_log')->insert([
                'pendaftaran_id' => $pendaftaranId,
                'user_id'        => (int) $idUser,
                'aksi'           => 'SUBMIT PENDAFTARAN',
                'waktu'          => date('Y-m-d H:i:s'),
            ]);

            if (!$okLog) {
                $err = $db->error();
                throw new \Exception('Insert log gagal: ' . ($err['message'] ?? 'unknown error'));
            }

            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi database gagal.');
            }

            $db->transCommit();

            session()->set([
                'nisn'           => $this->request->getPost('nisn'),
                'no_pendaftaran' => $noPendaftaran,
                'pendaftaran_id' => $pendaftaranId,
            ]);

            return redirect()->to(base_url('validasi'))
                ->with('success', "Pendaftaran berhasil dikirim dengan nomor {$noPendaftaran}.");
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan pendaftaran: ' . $e->getMessage());
        }
    }
}
