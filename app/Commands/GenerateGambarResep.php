<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class GenerateGambarResep extends BaseCommand
{
    protected $group       = 'RacikRasa';
    protected $name        = 'resep:gambar';
    protected $description = 'Ambil 100 foto masakan unik dari Wikimedia Commons untuk tiap resep';

    private array $usedUrls = [];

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

        $total = count($resepList);
        CLI::write("Mencari {$total} foto masakan unik dari Wikimedia Commons...", 'cyan');

        foreach ($resepList as $resep) {
            $id       = (int) $resep['id_resep'];
            $judul    = trim($resep['judul']);
            $filePath = $targetDir . $id . '.jpg';

            // Buat daftar query pencarian berurutan dari paling spesifik ke umum
            $queries = $this->buildSearchQueries($judul);
            $imageData = false;
            $selectedUrl = '';

            foreach ($queries as $q) {
                $urls = $this->searchWikimediaImages($q);
                foreach ($urls as $url) {
                    if (isset($this->usedUrls[$url])) {
                        continue; // Lewati agar tidak ada gambar kembar
                    }
                    $data = $this->downloadBinary($url);
                    if ($data !== false && strlen($data) > 8192) {
                        $imageData = $data;
                        $selectedUrl = $url;
                        break 2;
                    }
                }
            }

            if ($imageData !== false) {
                $this->usedUrls[$selectedUrl] = true;
                file_put_contents($filePath, $imageData);
                CLI::write("[{$id}/{$total}] OK: {$judul}", 'green');
            } else {
                CLI::error("[{$id}/{$total}] Tidak ditemukan foto unik untuk: {$judul}");
            }

            usleep(300000); // Jeda 0.3 detik agar ramah ke API Wikimedia
        }

        CLI::write('Selesai! Ke-100 foto unik tersimpan di public/images/resep/', 'green');
    }

    private function buildSearchQueries(string $judul): array
    {
        $lower = strtolower($judul);
        $queries = [];

        // Terjemahkan kata kunci masakan Indonesia ke kata kunci kuliner Inggris yang kaya hasil di Wikimedia
        $map = [
            'goreng tepung' => 'fried tempura shrimp dish',
            'crispy'        => 'crispy fried shrimp platter',
            'asam manis'    => 'sweet and sour shrimp dish',
            'telor asin'    => 'salted egg yolk prawns dish',
            'telur asin'    => 'salted egg yolk prawns dish',
            'saus tiram'    => 'shrimp oyster sauce stir fry',
            'saos tiram'    => 'shrimp oyster sauce stir fry',
            'saus padang'   => 'chili crab shrimp spicy sauce',
            'saos padang'   => 'chili crab shrimp spicy sauce',
            'balado'        => 'sambal udang spicy shrimp',
            'sambal'        => 'sambal shrimp indonesian food',
            'sambel'        => 'sambal shrimp indonesian food',
            'mentega'       => 'garlic butter shrimp skillet',
            'lada hitam'    => 'black pepper shrimp stir fry',
            'bakar'         => 'grilled shrimp skewers',
            'siomay'        => 'shrimp shumai dim sum',
            'bakso'         => 'shrimp ball soup bowl',
            'baso'          => 'fish ball shrimp soup',
            'pepes'         => 'steamed fish banana leaf pepes',
            'martabak'      => 'savory stuffed pancake dish',
            'perkedel'      => 'shrimp fritters fried',
            'bubur'         => 'shrimp congee rice porridge',
            'kwetiaw'       => 'char kway teow shrimp noodles',
            'misoa'         => 'shrimp noodle soup bowl',
            'tom yam'       => 'tom yum goong shrimp soup',
            'nasi goreng'   => 'nasi goreng shrimp fried rice',
            'sup'           => 'clear shrimp vegetable soup',
            'sayur'         => 'shrimp coconut curry soup',
            'brokoli'       => 'shrimp broccoli stir fry',
            'kangkung'      => 'water spinach shrimp stir fry',
            'buncis'        => 'green beans shrimp stir fry',
            'kacang panjang' => 'long beans shrimp stir fry',
            'tahu'          => 'tofu shrimp stir fry dish',
            'tempe'         => 'tempeh stir fry indonesian dish',
            'pete'          => 'sambal udang petai',
            'petai'         => 'sambal udang petai',
            'cumi'          => 'squid shrimp seafood stir fry',
            'rica'          => 'spicy chili shrimp dish',
            'tauco'         => 'fermented bean sauce shrimp stir fry',
            'macaroni'      => 'shrimp pasta dish',
            'sosis'         => 'shrimp sausage dish',
            'kentang'       => 'potato shrimp spicy dish',
            'jamur'         => 'mushroom shrimp stir fry',
            'pare'          => 'bitter melon stir fry dish',
            'lempah'        => 'yellow fish shrimp soup',
            'tumis'         => 'stir fried shrimp vegetables',
            'oseng'         => 'spicy stir fried shrimp',
            'cah'           => 'chinese shrimp vegetable stir fry',
        ];

        foreach ($map as $indo => $eng) {
            if (str_contains($lower, $indo)) {
                $queries[] = $eng;
            }
        }

        // Cadangan umum agar tetap selalu dapat foto hidangan udang yang berbeda
        $queries[] = 'shrimp dish food';
        $queries[] = 'prawn dish cuisine';
        $queries[] = 'seafood dish plate';
        $queries[] = 'asian shrimp meal';

        return array_unique($queries);
    }

    private function searchWikimediaImages(string $query): array
    {
        $apiUrl = 'https://commons.wikimedia.org/w/api.php?' . http_build_query([
            'action'       => 'query',
            'generator'    => 'search',
            'gsrsearch'    => "filetype:bitmap {$query}",
            'gsrnamespace' => 6, // File namespace
            'gsrlimit'     => 25,
            'prop'         => 'imageinfo',
            'iiprop'       => 'url|mime',
            'iiurlwidth'   => 800,
            'format'       => 'json',
        ]);

        $jsonRaw = $this->downloadBinary($apiUrl);
        if ($jsonRaw === false) {
            return [];
        }

        $json = json_decode($jsonRaw, true);
        $pages = $json['query']['pages'] ?? [];
        $urls = [];

        foreach ($pages as $page) {
            $info = $page['imageinfo'][0] ?? null;
            if (!$info) continue;

            $mime = $info['mime'] ?? '';
            $thumbUrl = $info['thumburl'] ?? ($info['url'] ?? '');

            // Hanya ambil foto JPEG/PNG asli (hindari ikon SVG/PDF)
            if (in_array($mime, ['image/jpeg', 'image/png'], true) && !empty($thumbUrl)) {
                $urls[] = $thumbUrl;
            }
        }

        return $urls;
    }

    private function downloadBinary(string $url)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 25,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT      => 'RacikRasaBot/1.0 (https://racikrasa.local; contact@racikrasa.local)',
        ]);
        $data     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode === 200 && $data !== false) ? $data : false;
    }
}
