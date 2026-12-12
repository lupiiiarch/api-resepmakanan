<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class BahanController extends ResourceController
{
    protected $modelName = 'App\Models\BahanModel';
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

    // GET /api/bahan (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');

        if ($q) {
            $this->model->like('item', $q, 'both', null, true); // ILIKE (tidak case-sensitive di PostgreSQL)
        }

        $data = $this->model->orderBy('id_bahan', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar bahan',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/bahan/{id}
    public function show($id = null)
    {
        $data = method_exists($this->model, 'getBahanDenganResep')
            ? $this->model->getBahanDenganResep($id)
            : $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Bahan dengan id {$id} tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail bahan',
            'data'    => $data,
        ]);
    }

    // POST /api/bahan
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
            'message' => 'Bahan berhasil ditambahkan.',
            'data'    => $this->model->find($insertId),
        ]);
    }

    // PUT/PATCH /api/bahan/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Bahan dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();

        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Menolak ID body yang beda dengan URL
        if (isset($input['id_bahan']) && (string) $input['id_bahan'] !== (string) $id) {
            return $this->failValidationErrors([
                'id_bahan' => 'ID bahan pada body request tidak cocok dengan ID pada URL.'
            ]);
        }

        // Set aturan khusus update agar mengabaikan ID saat ini pada pengecekan unique
        $this->model->setValidationRule(
            'item',
            "required|min_length[2]|max_length[255]|is_unique[bahan.item,id_bahan,{$id}]"
        );

        if (! $this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Bahan berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/bahan/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Bahan dengan id {$id} tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Bahan dengan id {$id} berhasil dihapus.",
        ]);
    }
}
