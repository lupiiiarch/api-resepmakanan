<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;
use App\Models\BahanModel;
use App\Models\ResepBahanModel;

class ResepBahanController extends ResourceController
{
    protected $modelName = 'App\Models\ResepBahanModel';
    protected $format    = 'json';

    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON(true);
        } catch (HTTPException $e) {
            return null;
        }

        return empty($input) ? null : $input;
    }

    // GET /api/resep-bahan (opsional: ?id_resep=1)
    public function index()
    {
        $idResep = $this->request->getGet('id_resep');

        $builder = $this->model->builder();
        $builder->select('resep_bahan.*, bahan.nama_bahan');
        $builder->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan');

        if ($idResep) {
            $builder->where('resep_bahan.id_resep', $idResep);
        }

        $data = $builder->get()->getResultArray();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar takaran bahan resep',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // POST /api/resep-bahan
    public function create()
    {
        $input = $this->getInput();

        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        $bahanModel = new BahanModel();

        // 1. Cek atau Buat Master Bahan (Murni nama_bahan saja)
        $namaBahan = trim($input['nama_bahan'] ?? '');
        if (empty($namaBahan)) {
            return $this->failValidationErrors(['nama_bahan' => 'Nama bahan tidak boleh kosong.']);
        }

        $existingBahan = $bahanModel->where('nama_bahan', $namaBahan)->first();

        if ($existingBahan) {
            $idBahan = $existingBahan['id_bahan'];
        } else {
            $idBahan = $bahanModel->insert([
                'nama_bahan' => $namaBahan
            ]);
        }

        // 2. Simpan Relasi & Takaran ke resep_bahan
        $dataInsert = [
            'id_resep'   => $input['id_resep'],
            'id_bahan'   => $idBahan,
            'jumlah'     => $input['jumlah'] ?? 0,
            'satuan'     => $input['satuan'] ?? '-',
            'kategori'   => $input['kategori'] ?? 'Bahan Utama',
            'keterangan' => $input['keterangan'] ?? '-'
        ];

        $insertId = $this->model->insert($dataInsert);

        if (! $insertId) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Bahan berhasil ditambahkan ke resep.',
            'data'    => $this->model->find($insertId),
        ]);
    }

    // DELETE /api/resep-bahan/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data resep_bahan dengan id {$id} tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Bahan resep dengan id {$id} berhasil dihapus dari resep.",
        ]);
    }
}
