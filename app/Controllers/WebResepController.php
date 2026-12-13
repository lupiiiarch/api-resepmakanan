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

        // Gunakan DISTINCT agar bahan yang terinput ganda di database tidak tampil dua kali
        $resep['bahan'] = $db->table('resep_bahan')
            ->distinct()
            ->select('bahan.nama_bahan, resep_bahan.jumlah, resep_bahan.satuan, resep_bahan.keterangan')
            ->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan')
            ->where('resep_bahan.id_resep', $id)
            ->get()->getResultArray();

        // Urutkan berdasarkan urutan tahap memasak (Persiapan -> Pengolahan -> Penyajian), lalu nomor_langkah
        $resep['langkah'] = $db->table('langkah')
            ->where('id_resep', $id)
            ->orderBy("CASE 
                WHEN LOWER(tahap) = 'persiapan' THEN 1
                WHEN LOWER(tahap) = 'pengolahan' THEN 2
                WHEN LOWER(tahap) = 'penyajian' THEN 3
                ELSE 4 
            END", 'ASC', false)
            ->orderBy('nomor_langkah', 'ASC')
            ->orderBy('id_langkah', 'ASC')
            ->get()->getResultArray();

        return view('Resep/detail', ['resep' => $resep]);
    }
}
