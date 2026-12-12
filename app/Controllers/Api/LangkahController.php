<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class LangkahController extends ResourceController
{
    protected $modelName = 'App\Models\LangkahModel';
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

    // GET /api/langkah (opsional: ?resep_id=1 atau ?q=kata_kunci)
    public function index()
    {
        $resepId = $this->request->getGet('resep_id');
        $q       = $this->request->getGet('q');

        if ($resepId) {
            $this->model->where('id_resep', $resepId);
        }

        if ($q) {
            $this->model->like('deskripsi', $q, 'both', null, true); // ILIKE PostgreSQL
        }

        $data = $this->model->orderBy('id_resep', 'ASC')
            ->orderBy('nomor_langkah', 'ASC')
            ->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar langkah resep',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/langkah/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Langkah dengan id {$id} tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail langkah',
            'data'    => $data,
        ]);
    }

    // POST /api/langkah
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
            'message' => 'Langkah berhasil ditambahkan.',
            'data'    => $this->model->find($insertId),
        ]);
    }

    // PUT/PATCH /api/langkah/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Langkah dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();

        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Pengecekan jika ID pada body tidak cocok dengan ID URL
        if (isset($input['id_langkah']) && (string) $input['id_langkah'] !== (string) $id) {
            return $this->failValidationErrors([
                'id_langkah' => 'ID langkah pada body request tidak cocok dengan ID pada URL.'
            ]);
        }

        if (! $this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Langkah berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/langkah/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Langkah dengan id {$id} tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Langkah dengan id {$id} berhasil dihapus.",
        ]);
    }
}
