<?php

namespace App\Controllers;

use App\Models\ResepModel;

class WebResepController extends BaseController
{
    public function index()
    {
        $model = new ResepModel();
        $keyword = trim((string) $this->request->getGet('q'));

        if ($keyword !== '') {
            $kwLower = strtolower($keyword);
            $model->distinct()
                ->select('resep.*')
                ->join('resep_bahan', 'resep_bahan.id_resep = resep.id_resep', 'left')
                ->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan', 'left')
                ->groupStart()
                ->where("LOWER(resep.judul) LIKE '%" . $model->db->escapeLikeString($kwLower) . "%'", null, false)
                ->orWhere("LOWER(bahan.nama_bahan) LIKE '%" . $model->db->escapeLikeString($kwLower) . "%'", null, false)
                ->groupEnd();
        }

        $data = [
            'resep'   => $model->orderBy('resep.id_resep', 'ASC')->findAll(),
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
        $hargaMap = [];
        if (!empty($resep['bahan'])) {
            $namaBahanList = array_values(array_unique(array_column($resep['bahan'], 'nama_bahan')));
            $hargaMap = $this->ambilHargaSembako($namaBahanList);
        }

        // Pasangkan daftar pilihan produk sembako yang sudah difilter ke masing-masing bahan
        foreach ($resep['bahan'] as &$b) {
            $key = strtolower(trim($b['nama_bahan']));
            $b['produk_sembako'] = $hargaMap[$key] ?? [];
        }
        unset($b);

        return view('Resep/detail', [
            'resep' => $resep,
        ]);
    }

    private function ambilHargaSembako(array $names): array
    {
        $url = env('SEMBAKO_API_URL', 'https://20.2.80.27/api/products/batch-prices');
        $token = env('SEMBAKO_API_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3OTcxMzA4MjUsImV4cCI6MTgyODY2NjgyNSwiZGF0YSI6eyJ1c2VyX2lkIjoxLCJyb2xlIjoicmVzZXAifX0.g6Tp3-1Mhu-oWm0Q735-hNsMIQrO9NpUBzTb3imUGaw');

        if (empty($names) || empty($token)) {
            return [];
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

            if ($response->getStatusCode() !== 200) {
                return [];
            }

            $body = json_decode($response->getBody(), true);
            $map = [];

            if (!empty($body['data']) && is_array($body['data'])) {
                foreach ($body['data'] as $item) {
                    $key = strtolower(trim($item['ingredient'] ?? ''));
                    if ($key !== '' && !empty($item['found']) && !empty($item['products'])) {
                        $produkBersih = $this->filterProdukPangan($key, $item['products']);
                        if (!empty($produkBersih)) {
                            $map[$key] = $produkBersih;
                        }
                    }
                }
            }

            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function filterProdukPangan(string $namaBahan, array $products): array
    {
        // Daftar kata kunci produk rumah tangga non-makanan
        $blacklist = [
            'sabun',
            'cuci piring',
            'detergen',
            'deterjen',
            'pewangi',
            'pembersih',
            'pel',
            'karbol',
            'shampo',
            'sampo',
            'pasta gigi',
            'odol',
            'sikat',
            'tisu',
            'tissue',
            'lilin',
            'obat nyamuk'
        ];

        $filtered = array_filter($products, function ($p) use ($blacklist) {
            $namaProduk = strtolower($p['name'] ?? '');
            foreach ($blacklist as $kataTerlarang) {
                if (str_contains($namaProduk, $kataTerlarang)) {
                    return false;
                }
            }
            return true;
        });

        $filtered = array_values($filtered);
        $keyword = strtolower(trim($namaBahan));

        // Urutkan agar produk yang diawali nama bahan (misal "Jeruk Nipis Segar") muncul paling atas
        usort($filtered, function ($a, $b) use ($keyword) {
            $aStarts = str_starts_with(strtolower($a['name'] ?? ''), $keyword) ? 0 : 1;
            $bStarts = str_starts_with(strtolower($b['name'] ?? ''), $keyword) ? 0 : 1;
            return $aStarts <=> $bStarts;
        });

        return $filtered;
    }

    public function suka($id)
    {
        $resepModel = new \App\Models\ResepModel();
        $resep = $resepModel->find($id);

        if (!$resep) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error']);
        }

        $action = $this->request->getPost('action') ?? 'like';
        $currentLikes = (int) ($resep['jumlah_suka'] ?? 0);

        if ($action === 'unlike') {
            $jumlahBaru = max(0, $currentLikes - 1);
        } else {
            $jumlahBaru = $currentLikes + 1;
        }

        $resepModel->update($id, ['jumlah_suka' => $jumlahBaru]);

        return $this->response->setJSON([
            'status'      => 'success',
            'jumlah_suka' => $jumlahBaru,
            'liked'       => ($action !== 'unlike')
        ]);
    }
    public function daftarSembako()
    {
        $url = env('SEMBAKO_API_URL', 'https://20.2.80.27/api/products/batch-prices');
        $token = env('SEMBAKO_API_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3OTcxMzA4MjUsImV4cCI6MTgyODY2NjgyNSwiZGF0YSI6eyJ1c2VyX2lkIjoxLCJyb2xlIjoicmVzZXAifX0.g6Tp3-1Mhu-oWm0Q735-hNsMIQrO9NpUBzTb3imUGaw');

        $bahanPokok = [
            'beras',
            'telur',
            'minyak',
            'gula',
            'garam',
            'bawang merah',
            'bawang putih',
            'cabai',
            'tomat',
            'ayam',
            'udang',
            'ikan',
            'tahu',
            'tempe',
            'tepung',
            'kecap',
            'saus',
            'santan',
            'mie',
            'mentega'
        ];

        try {
            $client = \Config\Services::curlrequest([
                'timeout'     => 10,
                'http_errors' => false,
                'verify'      => false,
            ]);

            // Coba kirim payload sesuai standar batch-prices
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'bahan'       => $bahanPokok,
                    'ingredients' => $bahanPokok,
                    'names'       => $bahanPokok,
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $rawBody = $response->getBody();
            $body = json_decode($rawBody, true);

            // Ekstrak semua item produk (yang punya key 'name' atau 'nama_produk' dan 'price' atau 'harga') secara rekursif
            $produkUnik = [];
            $ekstrakProduk = function ($node) use (&$ekstrakProduk, &$produkUnik) {
                if (!is_array($node)) {
                    return;
                }
                if ((isset($node['name']) || isset($node['nama_produk'])) && (isset($node['price']) || isset($node['harga']))) {
                    $nama = $node['name'] ?? $node['nama_produk'];
                    $produkUnik[$nama] = [
                        'name'  => $nama,
                        'price' => $node['price'] ?? $node['harga'],
                        'unit'  => $node['unit'] ?? $node['satuan'] ?? '',
                    ];
                    return;
                }
                foreach ($node as $child) {
                    $ekstrakProduk($child);
                }
            };

            $ekstrakProduk($body);
            $items = array_values($produkUnik);

            if (empty($items)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "API Sembako merespons (HTTP {$statusCode}), namun tidak ada daftar produk yang terbaca. Cek key JSON di method detail().",
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $items,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Error koneksi: ' . $e->getMessage(),
            ]);
        }
    }
}
