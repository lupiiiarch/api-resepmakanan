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

        // 1. Ambil daftar bahan (DISTINCT agar tidak duplikat)
        $resep['bahan'] = $db->table('resep_bahan')
            ->distinct()
            ->select('bahan.nama_bahan, resep_bahan.jumlah, resep_bahan.satuan, resep_bahan.keterangan')
            ->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan')
            ->where('resep_bahan.id_resep', $id)
            ->get()->getResultArray();

        // 2. Ambil langkah memasak berurutan sesuai tahap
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

        // 3. Integrasi API Toko Sembako: kirim semua nama bahan dalam 1 batch request
        $hargaMap = [];
        if (!empty($resep['bahan'])) {
            $namaBahanList = array_values(array_unique(array_column($resep['bahan'], 'nama_bahan')));
            $hargaMap = $this->ambilHargaSembako($namaBahanList);
        }

        // Pasangkan daftar pilihan produk sembako ke masing-masing bahan
        foreach ($resep['bahan'] as &$b) {
            $key = strtolower(trim($b['nama_bahan']));
            $b['produk_sembako'] = $hargaMap[$key] ?? [];
        }
        unset($b);

        return view('Resep/detail', ['resep' => $resep]);
    }

    private function ambilHargaSembako(array $names): array
    {
        $url = env('SEMBAKO_API_URL', 'http://20.2.80.27/api/products/batch-prices');
        $token = env('SEMBAKO_API_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3OTcxMzA4MjUsImV4cCI6MTgyODY2NjgyNSwiZGF0YSI6eyJ1c2VyX2lkIjoxLCJyb2xlIjoicmVzZXAifX0.g6Tp3-1Mhu-oWm0Q735-hNsMIQrO9NpUBzTb3imUGaw');

        if (empty($names) || empty($token)) {
            return [];
        }

        try {
            $client = \Config\Services::curlrequest([
                'timeout' => 5,
                'http_errors' => false,
            ]);

            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ],
                'json' => [
                    'names' => array_slice($names, 0, 50), // Sesuai batas maksimal 50 bahan
                ],
            ]);

            if ($response->getStatusCode() !== 200) {
                return [];
            }

            $body = json_decode($response->getBody(), true);
            $map = [];

            if (!empty($body['data']) && is_array($body['data'])) {
                foreach ($body['data'] as $item) {
                    $key = strtolower(trim($item['ingredient'] ?? ''));
                    if ($key !== '' && !empty($item['found']) && !empty($item['products'])) {
                        $map[$key] = $item['products'];
                    }
                }
            }

            return $map;
        } catch (\Throwable $e) {
            // Jika server toko sembako sedang offline/timeout, halaman resep tetap tampil normal tanpa error
            return [];
        }
    }
}
