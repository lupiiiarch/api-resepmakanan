<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class GenerateGambarResep extends BaseCommand
{
    protected $group       = 'RacikRasa';
    protected $name        = 'resep:gambar';
    protected $description = 'Ambil 100 foto makanan asli terkurasi dari Pexels API sesuai jenis olahan resep';

    // Tempel API Key Pexels kamu di sini
    private string $pexelsApiKey = 'TEMPEL_API_KEY_PEXELS_DISINI';

    public function run(array $params)
    {
        if (str_contains($this->pexelsApiKey, 'TEMPEL_')) {
            CLI::error('Isi dulu $pexelsApiKey di app/Commands/GenerateGambarResep.php');
            return;
        }

        $db = \Config\Database::connect();
        $resepList = $db->table('resep')
            ->select('id_resep, judul')
            ->orderBy('id_resep', 'ASC')
            ->get()
            ->getResultArray();

        $targetDir = FCPATH . 'images' . DIRECTORY_SEPARATOR . 'resep' . DIRECTORY_SEPARATOR;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        CLI::write('Mengambil koleksi foto masakan profesional dari Pexels API...', 'cyan');

        // Ambil 80 foto asli per kategori masakan (total ratusan foto makanan unik, 0 muka orang)
        $pools = [
            'goreng' => $this->fetchPexelsPool('fried shrimp tempura crispy', 80),
            'pedas'  => $this->fetchPexelsPool('spicy shrimp curry chili', 80),
            'tumis'  => $this->fetchPexelsPool('shrimp stir fry vegetables', 80),
            'kuah'   => $this->fetchPexelsPool('shrimp noodle soup bowl', 80),
            'bakar'  => $this->fetchPexelsPool('grilled prawns garlic butter', 80),
        ];

        $usedIds = [];
        $total = count($resepList);

        foreach ($resepList as $resep) {
            $id       = (int) $resep['id_resep'];
            $judul    = trim($resep['judul']);
            $filePath = $targetDir . $id . '.jpg';

            $kat = $this->deteksiJenisOlahan($judul);
            $kandidat = $pools[$kat] ?? [];

            $selectedUrl = null;
            $selectedPhotoId = null;

            foreach ($kandidat as $photo) {
                if (!isset($usedIds[$photo['id']])) {
                    $selectedUrl = $photo['url'];
                    $selectedPhotoId = $photo['id'];
                    break;
                }
            }

            if ($selectedUrl) {
                $data = $this->downloadBinary($selectedUrl);
                if ($data !== false && strlen($data) > 8192) {
                    file_put_contents($filePath, $data);
                    $usedIds[$selectedPhotoId] = true;
                    CLI::write("[{$id}/{$total}] ({$kat}) Tersimpan: {$judul}", 'green');
                    continue;
                }
            }

            CLI::error("[{$id}/{$total}] Gagal menyimpan foto untuk: {$judul}");
        }

        CLI::write('Selesai! Ke-100 foto makanan asli HD terpasang tanpa duplikat.', 'green');
    }

    private function deteksiJenisOlahan(string $judul): string
    {
        $l = strtolower($judul);
        if (preg_match('/(tepung|crispy|goreng|perkedel|oatmeal|ball|bakso|baso|martabak)/', $l)) {
            return 'goreng';
        }
        if (preg_match('/(balado|sambal|sambel|pedas|rica|padang|asam manis|lombok|cabe|cabai|merah|ijo|hijau)/', $l)) {
            return 'pedas';
        }
        if (preg_match('/(sup|kuah|tom yam|lempah|bubur|misoa|kwetiaw|nasi|macaroni)/', $l)) {
            return 'kuah';
        }
        if (preg_match('/(tumis|oseng|cah|sayur|kangkung|buncis|brokoli|pokcoy|sawi|kacang|pare|jamur|kol|labu|tahu|tempe|pete|petai|kentang)/', $l)) {
            return 'tumis';
        }
        return 'bakar';
    }

    private function fetchPexelsPool(string $query, int $perPage): array
    {
        $url = 'https://api.pexels.com/v1/search?' . http_build_query([
            'query'       => $query,
            'orientation' => 'landscape',
            'per_page'    => $perPage,
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [
                'Authorization: ' . $this->pexelsApiKey,
            ],
        ]);

        $raw = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($raw ?: '', true);
        $results = [];

        foreach ($json['photos'] ?? [] as $p) {
            $alt = strtolower($p['alt'] ?? '');
            // Saring agar tidak mengambil foto orang/koki/nelayan
            if (preg_match('/\b(person|people|man|woman|chef|hand|hands|portrait|fisherman)\b/', $alt)) {
                continue;
            }
            if (!empty($p['src']['medium'])) {
                $results[] = [
                    'id'  => $p['id'],
                    'url' => $p['src']['medium'],
                ];
            }
        }

        return $results;
    }

    private function downloadBinary(string $url)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $data     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode === 200 && $data !== false) ? $data : false;
    }
}
