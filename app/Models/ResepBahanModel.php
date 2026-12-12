<?php

namespace App\Models;

use CodeIgniter\Model;

class ResepBahanModel extends Model
{
    protected $table            = 'resep_bahan';
    protected $primaryKey       = 'id_resep_bahan';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_resep', 'id_bahan', 'jumlah', 'satuan', 'kategori', 'keterangan'];
    protected $returnType       = 'array';
}
