<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelPengumuman;
use App\Models\ModelSekolah;

class Admin extends BaseController
{
    public function index()
    {
        if (!session()->get('login')) {
            return redirect()->to(base_url('auth/login'));
        }

        $db              = db_connect();
        $pengumumanModel = new ModelPengumuman();
        $sekolahModel    = new ModelSekolah();

        $totalSekolah = (int) $sekolahModel->countAllResults();
        $sumKuotaRow  = $sekolahModel->selectSum('kuota')->first();
        $totalKuota   = (int) ($sumKuotaRow['kuota'] ?? 0);

        $totalPengumuman = (int) $pengumumanModel->countAllResults();
        $aktifPengumuman = (int) $pengumumanModel->where('is_active', 1)->countAllResults();

        $totalPendaftar    = (int) $db->table('pendaftaran')->countAllResults();
        $pendingPendaftar  = (int) $db->table('pendaftaran')->whereIn('status', ['submit', 'draft', 'verifikasi'])->countAllResults();
        $diterimaPendaftar = (int) $db->table('pendaftaran')->where('status', 'diterima')->countAllResults();
        $ditolakPendaftar  = (int) $db->table('pendaftaran')->where('status', 'ditolak')->countAllResults();

        $totalFeedback = 0;
        try {
            $totalFeedback = (int) $db->table('feedback')->countAllResults();
        } catch (\Throwable $e) {
            $totalFeedback = 0;
        }

        $pendaftarTerbaru = $db->table('pendaftaran p')
            ->select('p.*, s.nama_sekolah, j.nama AS nama_jalur')
            ->join('tbl_datasekolah s', 's.id_sekolah = p.id_sekolah', 'left')
            ->join('tbl_jalur j', 'j.id = p.jalur_id', 'left')
            ->orderBy('p.id_pendaftaran', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $pengumumanTerbaru = $pengumumanModel
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        $data = [
            'title'             => 'Dashboard Admin',
            'subtitle'          => 'Ringkasan Operasional PPDB',
            'totalSekolah'      => $totalSekolah,
            'totalKuota'        => $totalKuota,
            'totalPengumuman'   => $totalPengumuman,
            'aktifPengumuman'   => $aktifPengumuman,
            'totalPendaftar'    => $totalPendaftar,
            'pendingPendaftar'  => $pendingPendaftar,
            'diterimaPendaftar' => $diterimaPendaftar,
            'ditolakPendaftar'  => $ditolakPendaftar,
            'totalFeedback'     => $totalFeedback,
            'pendaftarTerbaru'  => $pendaftarTerbaru,
            'pengumumanTerbaru' => $pengumumanTerbaru,
        ];

        return view('admin/v_dashboard', $data);
    }
}
