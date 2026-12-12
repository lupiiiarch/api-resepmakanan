<?php

namespace App\Controllers;

use App\Models\ResepModel;

class WebResepController extends BaseController
{
    public function index()
    {
        $model = new ResepModel();
        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $model->like('judul', $keyword, 'both', null, true);
        }

        $data = [
            'resep'   => $model->orderBy('id_resep', 'ASC')->findAll(),
            'keyword' => $keyword
        ];

        // Perhatikan huruf R besar pada 'Resep/index'
        return view('Resep/index', $data);
    }

    public function detail($id)
    {
        $model = new ResepModel();
        $resep = $model->find($id);

        if (!$resep) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        $resep['bahan'] = $db->table('resep_bahan')
            ->select('bahan.nama_bahan, resep_bahan.jumlah, resep_bahan.satuan, resep_bahan.keterangan')
            ->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan')
            ->where('resep_bahan.id_resep', $id)
            ->get()->getResultArray();

        $resep['langkah'] = $db->table('langkah')
            ->where('id_resep', $id)
            ->orderBy('nomor_langkah', 'ASC')
            ->get()->getResultArray();

        // Perhatikan huruf R besar pada 'Resep/detail'
        return view('Resep/detail', ['resep' => $resep]);
    }
}
