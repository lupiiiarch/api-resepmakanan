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

        // 3. Integrasi API Toko Sembako
        $hasilApi = ['map' => [], 'debug' => 'Tidak ada daftar bahan pada resep ini.'];
        if (!empty($resep['bahan'])) {
            $namaBahanList = array_values(array_unique(array_column($resep['bahan'], 'nama_bahan')));
            $hasilApi = $this->ambilHargaSembako($namaBahanList);
        }

        // Pasangkan daftar pilihan produk sembako ke masing-masing bahan
        foreach ($resep['bahan'] as &$b) {
            $key = strtolower(trim($b['nama_bahan']));
            $b['produk_sembako'] = $hasilApi['map'][$key] ?? [];
        }
        unset($b);

        return view('Resep/detail', [
            'resep'     => $resep,
            'api_debug' => $hasilApi['debug'],
        ]);
    }

    private function ambilHargaSembako(array $names): array
    {
        $url = env('SEMBAKO_API_URL', 'https://20.2.80.27/api/products/batch-prices');
        $token = env('SEMBAKO_API_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3OTcxMzA4MjUsImV4cCI6MTgyODY2NjgyNSwiZGF0YSI6eyJ1c2VyX2lkIjoxLCJyb2xlIjoicmVzZXAifX0.g6Tp3-1Mhu-oWm0Q735-hNsMIQrO9NpUBzTb3imUGaw');

        if (empty($names) || empty($token)) {
            return ['map' => [], 'debug' => 'Daftar bahan atau token API kosong.'];
        }

        try {
            $client = \Config\Services::curlrequest([
                'timeout'     => 8,
                'http_errors' => false,
                'verify'      => false,
            ]);

            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ],
                'json' => [
                    'names' => array_slice($names, 0, 50),
                ],
            ]);

            $status = $response->getStatusCode();
            $rawBody = $response->getBody();

            if ($status !== 200) {
                return [
                    'map'   => [],
                    'debug' => "HTTP $status dari $url — Respons: " . substr(strip_tags($rawBody), 0, 150)
                ];
            }

            $body = json_decode($rawBody, true);
            $map = [];

            if (!empty($body['data']) && is_array($body['data'])) {
                foreach ($body['data'] as $item) {
                    $key = strtolower(trim($item['ingredient'] ?? ''));
                    if ($key !== '' && !empty($item['found']) && !empty($item['products'])) {
                        $map[$key] = $item['products'];
                    }
                }
            }

            $foundCount = $body['total_found'] ?? count($map);
            return [
                'map'   => $map,
                'debug' => "Terhubung (HTTP 200) ke $url — Ditemukan $foundCount dari " . count($names) . " bahan."
            ];
        } catch (\Throwable $e) {
            return [
                'map'   => [],
                'debug' => "Koneksi gagal ke $url — Error: " . $e->getMessage()
            ];
        }
    }
}
