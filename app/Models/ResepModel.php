<?php

namespace App\Models;

use CodeIgniter\Model;

class ResepModel extends Model
{
    protected $table            = 'resep';
    protected $primaryKey       = 'id_resep';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['judul', 'jumlah_suka', 'url'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'id_resep'    => 'permit_empty|is_natural_no_zero',
        'judul' => 'required|min_length[3]|max_length[255]',
        'url'  => 'permit_empty|valid_url|max_length[255]|is_unique[resep.url]',
        'jumlah_suka' => 'permit_empty|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'judul' => [
            'required'   => 'Judul resep wajib diisi.',
            'min_length' => 'Judul resep minimal 3 karakter.',
            'max_length' => 'Judul resep maksimal 255 karakter.',
        ],
        'url' => [
            'valid_url'  => 'Format tautan URL tidak valid.',
            'max_length' => 'Tautan URL maksimal 255 karakter.',
            'is_unique'  => 'Tautan URL resep sudah pernah terdaftar.',
        ],
        'jumlah_suka' => [
            'integer'               => 'Jumlah suka harus berupa angka bulat.',
            'greater_than_equal_to' => 'Jumlah suka tidak boleh bernilai negatif.',
        ],
    ];
}
