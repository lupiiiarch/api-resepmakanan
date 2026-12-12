<?php

namespace App\Models;

use CodeIgniter\Model;

class LangkahModel extends Model
{
    protected $table            = 'langkah';
    protected $primaryKey       = 'id_langkah';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_resep', 'nomor_langkah', 'tahap', 'deskripsi'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'id_langkah'   => 'permit_empty|is_natural_no_zero',
        'id_resep'     => 'required|is_natural_no_zero|is_not_unique[resep.id_resep]',
        'nomor_langkah' => 'required|integer|greater_than_equal_to[1]',
        'tahap'    => 'required|min_length[2]|max_length[100]',
        'deskripsi' => 'required|min_length[3]',
    ];

    protected $validationMessages = [
        'id_resep' => [
            'required'           => 'ID resep wajib diisi.',
            'is_natural_no_zero' => 'ID resep harus berupa angka positif.',
            'is_not_unique'      => 'ID resep tidak ditemukan di database.',
        ],
        'nomor_langkah' => [
            'required'              => 'Nomor langkah wajib diisi.',
            'integer'               => 'Nomor langkah harus berupa angka bulat.',
            'greater_than_equal_to' => 'Nomor langkah minimal bernilai 1.',
        ],
        'tahap' => [
            'required'   => 'Tahap langkah wajib diisi.',
            'min_length' => 'Tahap langkah minimal 2 karakter.',
            'max_length' => 'Tahap langkah maksimal 100 karakter.',
        ],
        'deskripsi' => [
            'required'   => 'Deskripsi langkah wajib diisi.',
            'min_length' => 'Deskripsi langkah minimal 3 karakter.',
        ],
    ];
}
