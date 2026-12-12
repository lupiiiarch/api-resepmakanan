<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanModel extends Model
{
    protected $table            = 'bahan';
    protected $primaryKey       = 'id_bahan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_resep', 'kategori', 'item'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'id_bahan'   => 'permit_empty|is_natural_no_zero',
        'id_resep' => 'required|is_natural_no_zero',
        'kategori' => 'required|min_length[2]|max_length[100]',
        'item' => 'required|min_length[2]|max_length[255]|is_unique[bahan.item,id_bahan,{id_bahan}]',
    ];

    protected $validationMessages = [
        'item' => [
            'required'   => 'Item bahan wajib diisi.',
            'min_length' => 'Item bahan minimal 2 karakter.',
            'max_length' => 'Item bahan maksimal 255 karakter.',
            'is_unique'  => 'Item bahan sudah pernah terdaftar.',
        ],
    ];

    // Method tambahan untuk mengambil detail bahan beserta daftar resep yang menggunakannya
    public function getBahanDenganResep($idBahan)
    {
        $bahan = $this->find($idBahan);
        if (!$bahan) {
            return null;
        }

        // Ambil daftar resep yang menggunakan bahan ini (Relasi Many-to-Many via detail_bahan_resep)
        $bahan['digunakan_di_resep'] = $this->db->table('detail_bahan_resep d')
            ->select('r.id_resep, r.judul, r.url, d.keterangan_takaran')
            ->join('resep r', 'r.id_resep = d.id_resep')
            ->where('d.id_bahan', $idBahan)
            ->get()->getResultArray();

        return $bahan;
    }
}
