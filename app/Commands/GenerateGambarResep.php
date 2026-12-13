<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class GenerateGambarResep extends BaseCommand
{
    protected $group       = 'RacikRasa';
    protected $name        = 'resep:gambar';
    protected $description = 'Isi otomatis foto makanan asli HD untuk seluruh resep ke public/images/resep/';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        $resepList = $db->table('resep')
            ->select('id_resep, judul')
            ->orderBy('id_resep', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($resepList)) {
            CLI::error('Tabel resep kosong atau gagal terhubung ke database.');
            return;
        }

        $targetDir = FCPATH . 'images' . DIRECTORY_SEPARATOR . 'resep' . DIRECTORY_SEPARATOR;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Koleksi foto makanan asli berkualitas tinggi (Unsplash CDN) per kategori masakan
        $katalogFoto = [
            'udang' => [
                'https://images.unsplash.com/photo-1559742811-822873691df8?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1625943553852-781c6dd46faa?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1551248429-40975aa4de74?auto=format&fit=crop&w=800&q=85',
            ],
            'ayam' => [
                'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=800&q=85',
            ],
            'ikan' => [
                'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1580476262798-bddd9f4b7369?auto=format&fit=crop&w=800&q=85',
            ],
            'telur' => [
                'https://images.unsplash.com/photo-1525351484163-7529414342d8?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=800&q=85',
            ],
            'soto_sup' => [
                'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=800&q=85',
            ],
            'nasi_mie' => [
                'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=800&q=85',
            ],
            'sayur_tahu' => [
                'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=800&q=85',
            ],
            'default' => [
                'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=85',
                'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=800&q=85',
            ],
        ];

        // Unduh cache tiap foto kategori sekali saja agar proses 100 resep selesai dalam hitungan detik
        $cacheBinary = [];
        CLI::write('Menyiapkan foto makanan asli HD...', 'cyan');

        foreach ($resepList as $resep) {
            $id       = (int) $resep['id_resep'];
            $judul    = strtolower(trim($resep['judul']));
            $filePath = $targetDir . $id . '.jpg';

            $kategori = $this->deteksiKategori($judul);
            $daftarUrl = $katalogFoto[$kategori];
            $urlTerpilih = $daftarUrl[$id % count($daftarUrl)];

            if (!isset($cacheBinary[$urlTerpilih])) {
                $cacheBinary[$urlTerpilih] = $this->downloadImage($urlTerpilih);
            }

            $data = $cacheBinary[$urlTerpilih];
            if ($data !== false && strlen($data) > 5120) {
                file_put_contents($filePath, $data);
                CLI::write("[{$id}/100] Tersimpan ({$kategori}): {$resep['judul']}", 'green');
            } else {
                CLI::error("[{$id}/100] Gagal mengunduh foto untuk: {$resep['judul']}");
            }
        }

        CLI::write('Selesai! Seluruh foto makanan asli HD sudah terpasang di public/images/resep/', 'green');
    }

    private function deteksiKategori(string $judul): string
    {
        if (str_contains($judul, 'udang') || str_contains($judul, 'urang') || str_contains($judul, 'cumi')) return 'udang';
        if (str_contains($judul, 'ayam') || str_contains($judul, 'bebek')) return 'ayam';
        if (str_contains($judul, 'ikan') || str_contains($judul, 'lele') || str_contains($judul, 'tongkol') || str_contains($judul, 'patin')) return 'ikan';
        if (str_contains($judul, 'telur') || str_contains($judul, 'telor')) return 'telur';
        if (str_contains($judul, 'soto') || str_contains($judul, 'sup') || str_contains($judul, 'sayur asem') || str_contains($judul, 'kuah') || str_contains($judul, 'bakso')) return 'soto_sup';
        if (str_contains($judul, 'nasi') || str_contains($judul, 'mie') || str_contains($judul, 'bihun') || str_contains($judul, 'kwetiau')) return 'nasi_mie';
        if (str_contains($judul, 'tahu') || str_contains($judul, 'tempe') || str_contains($judul, 'tumis') || str_contains($judul, 'sayur') || str_contains($judul, 'brokoli') || str_contains($judul, 'kangkung')) return 'sayur_tahu';
        return 'default';
    }

    private function downloadImage(string $url)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT      => 'RacikRasa/1.0',
        ]);
        $data     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode === 200 && $data !== false) ? $data : false;
    }
}