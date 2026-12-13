<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class ResepController extends ResourceController
{
    protected $modelName = 'App\Models\ResepModel';
    protected $format    = 'json';

    // Membaca body JSON; mengembalikan null jika kosong / format JSON salah
    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON(true);
        } catch (HTTPException $e) {
            return null;
        }

        return empty($input) ? null : $input;
    }

    // GET /api/resep (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');

        if ($q) {
            $this->model->groupStart()
                ->like('judul', $q, 'both', null, true) // ILIKE (tidak case-sensitive di PostgreSQL)
                ->orLike('url', $q)
                ->groupEnd();
        }

        $data = $this->model->orderBy('id_resep', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar resep',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/resep/{id}
    public function show($id = null)
    {
        $resep = $this->model->find($id);

        if (! $resep) {
            return $this->failNotFound("Resep dengan id {$id} tidak ditemukan.");
        }

        $db = \Config\Database::connect();

        // 1. Ambil list bahan terpisah dari junction table (kode asli kamu)
        $builderBahan = $db->table('resep_bahan');
        $builderBahan->select('resep_bahan.id_resep_bahan, bahan.nama_bahan, resep_bahan.jumlah, resep_bahan.satuan, resep_bahan.kategori, resep_bahan.keterangan');
        $builderBahan->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan');
        $builderBahan->where('resep_bahan.id_resep', $id);
        $resep['bahan'] = $builderBahan->get()->getResultArray();

        // 2. TAMBAHAN: Ambil list langkah memasak & urutkan
        $builderLangkah = $db->table('langkah');
        $builderLangkah->select('id_langkah, nomor_langkah, tahap, deskripsi');
        $builderLangkah->where('id_resep', $id);
        $builderLangkah->orderBy('nomor_langkah', 'ASC');
        $resep['langkah'] = $builderLangkah->get()->getResultArray();

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail resep',
            'data'    => $resep,
        ]);
    }

    // POST /api/resep
    public function create()
    {
        $input = $this->getInput();

        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        $insertId = $this->model->insert($input);

        if (! $insertId) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Resep berhasil ditambahkan.',
            'data'    => $this->model->find($insertId),
        ]);
    }

    // PUT/PATCH /api/resep/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Resep dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();

        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Tambahkan pengecekan ini agar menolak ID body yang beda dengan URL
        if (isset($input['id_resep']) && (string) $input['id_resep'] !== (string) $id) {
            return $this->failValidationErrors([
                'id_resep' => 'ID resep pada body request tidak cocok dengan ID pada URL.'
            ]);
        }

        // Set aturan khusus update agar mengabaikan ID saat ini
        $this->model->setValidationRule('url', "permit_empty|max_length[255]|is_unique[resep.url,id_resep,{$id}]");

        if (! $this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Resep berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/resep/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Resep dengan id {$id} tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Resep dengan id {$id} berhasil dihapus.",
        ]);
    }

    // GET /api/resep/cari-bahan?item=udang (Khusus integrasi toko sembako)
    public function cariByBahan()
    {
        $item = $this->request->getGet('item');

        if (! $item) {
            return $this->failValidationErrors('Parameter ?item= harus diisi. Contoh: /api/resep/cari-bahan?item=udang');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('resep');
        $builder->select('DISTINCT(resep.id_resep), resep.*');
        $builder->join('resep_bahan', 'resep_bahan.id_resep = resep.id_resep');
        $builder->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan');
        $builder->like('bahan.nama_bahan', $item, 'both', null, true); // ILIKE di PostgreSQL
        $builder->orderBy('resep.id_resep', 'ASC');

        $data = $builder->get()->getResultArray();

        return $this->respond([
            'status'  => 200,
            'message' => "Daftar resep yang menggunakan bahan: {$item}",
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    public function rekomendasiKeranjang()
    {
        // Ambil array 'items' dari JSON body yang dikirim temanmu
        $json = $this->request->getJSON(true);
        $rawItems = $json['items'] ?? [];

        if (empty($rawItems) || !is_array($rawItems)) {
            return $this->failValidationErrors('Kirimkan array "items" berisi daftar belanja.');
        }

        // 1. Ekstrak kata kunci inti bahan (buang angka & satuan seperti kg, gr, bungkus, pcx, dll)
        $keywords = [];
        foreach ($rawItems as $item) {
            // Ubah ke huruf kecil, hapus angka & satuan umum
            $clean = strtolower($item);
            $clean = preg_replace('/\b\d+(\.\d+)?\s*(kg|gr|gram|ons|liter|ml|bungkus|bks|pcs|pcx|buah|butir|ikat|siung|batang|sdm|sdt)?\b/', '', $clean);
            $clean = trim(preg_replace('/\s+/', ' ', $clean));

            if ($clean !== '') {
                $keywords[] = $clean;
            }
        }

        if (empty($keywords)) {
            return $this->respond(['status' => 200, 'data' => []]);
        }

        // 2. Query ke PostgreSQL: cari resep yang mengandung bahan-bahan tersebut & urutkan dari kecocokan terbanyak
        $db = \Config\Database::connect();
        $builder = $db->table('resep r');
        $builder->select('r.id_resep, r.judul, r.jumlah_suka, r.url, COUNT(DISTINCT b.id_bahan) AS jumlah_bahan_cocok');
        $builder->join('resep_bahan rb', 'rb.id_resep = r.id_resep');
        $builder->join('bahan b', 'b.id_bahan = rb.id_bahan');

        $builder->groupStart();
        foreach ($keywords as $kw) {
            $builder->orLike('LOWER(b.nama_bahan)', $kw);
        }
        $builder->groupEnd();

        $builder->groupBy('r.id_resep');
        // Urutkan resep yang paling banyak mencocokkan bahan di atas
        $builder->having('COUNT(DISTINCT b.id_bahan) >=', count($keywords));
        $builder->orderBy('jumlah_bahan_cocok', 'DESC');
        $builder->orderBy('r.jumlah_suka', 'DESC');
        $builder->limit(10);

        $hasil = $builder->get()->getResultArray();

        return $this->respond([
            'status'          => 200,
            'bahan_terdeteksi' => $keywords,
            'total_resep'     => count($hasil),
            'data'            => $hasil
        ]);
    }
}
