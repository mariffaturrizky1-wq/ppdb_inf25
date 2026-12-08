<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FeedbackModel;

class FeedbackController extends BaseController
{
    public function index()
    {
        $model = new FeedbackModel();

        $feedbacks = $model->orderBy('id', 'DESC')->findAll();

        return view('admin/index', [
            'title'     => 'Kotak Masuk Feedback',
            'subtitle'  => 'Masukan & Evaluasi Layanan Masyarakat',
            'feedbacks' => $feedbacks,
        ]);
    }

    public function photo($filename)
    {
        $safe = basename((string) $filename);
        $fullPath = FCPATH . 'uploads/feedback/' . $safe;
        if (!is_file($fullPath)) {
            $fullPath = WRITEPATH . 'uploads/feedback/' . $safe;
        }
        if (!is_file($fullPath)) {
            return $this->response->setStatusCode(404)->setBody('Foto tidak ditemukan.');
        }
        $mime = mime_content_type($fullPath) ?: 'image/jpeg';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setBody(file_get_contents($fullPath));
    }
}
