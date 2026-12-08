<?php

namespace App\Controllers;

use App\Models\AlurPpdbModel;
use App\Models\JadwalPpdbModel;
use App\Models\ModelPengumuman;
use App\Models\ModelSekolah;

class Home extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $sekolahModel = new ModelSekolah();
        $pengumumanModel = new ModelPengumuman();
        $alurModel = new AlurPpdbModel();
        $jadwalModel = new JadwalPpdbModel();

        $totalSekolah = (int) $sekolahModel->countAllResults();
        $sumKuotaRow  = $sekolahModel->selectSum('kuota')->first();
        $totalKuota   = (int) ($sumKuotaRow['kuota'] ?? 0);
        $totalPendaftar = (int) $db->table('pendaftaran')->countAllResults();

        $pengumuman = $pengumumanModel
            ->where('is_active', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll(3);

        $alur = $alurModel->where('aktif', 1)->orderBy('langkah', 'ASC')->findAll();
        $jadwal = $jadwalModel->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll();
        $sekolahList = $db->table('tbl_datasekolah')
            ->orderBy('kuota', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        $data = [
            'title'          => 'PPDB Online SMA Kabupaten Brebes',
            'subtitle'       => 'Beranda',
            'totalSekolah'   => $totalSekolah,
            'totalKuota'     => $totalKuota,
            'totalPendaftar' => $totalPendaftar,
            'pengumuman'     => $pengumuman,
            'alur'           => $alur,
            'jadwal'         => $jadwal,
            'sekolahList'    => $sekolahList,
        ];

        return view('template/v_home', $data);
    }
}
