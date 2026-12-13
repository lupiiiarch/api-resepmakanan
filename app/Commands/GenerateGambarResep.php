<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class GenerateGambarResep extends BaseCommand
{
    protected $group       = 'RacikRasa';
    protected $name        = 'resep:gambar';
    protected $description = 'Generate gambar makanan per resep dari judulnya';
    protected $usage       = 'resep:gambar [--force]';

    public function run(array $params)
    {
        $force = CLI::getOption('force') !== null;
        $dir = FCPATH . 'images' . DIRECTORY_SEPARATOR . 'resep' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $db = \Config\Database::connect();
        $daftar = $db->table('resep')->select('id_resep, judul')->orderBy('id_resep')->get()->getResultArray();

        foreach ($daftar as $r) {
            $id = (int) $r['id_resep'];
            $path = $dir . $id . '.jpg';
            if (is_file($path) && !$force) {
                CLI::write("[$id] sudah ada, dilewati");
                continue;
            }

            $prompt = "professional food photography of {$r['judul']}, Indonesian home-cooked dish with shrimp, "
                . "served on a plate, top-down view, natural window light, shallow depth of field, appetizing, no people, no text";
            $url = 'https://image.pollinations.ai/prompt/' . rawurlencode($prompt)
                . '?' . http_build_query(['width' => 800, 'height' => 500, 'nologo' => 'true', 'seed' => $id]);

            $bin = $this->unduh($url);
            if ($bin && @getimagesizefromstring($bin) !== false) {
                file_put_contents($path, $bin);
                CLI::write("[$id] OK: {$r['judul']}", 'green');
            } else {
                CLI::error("[$id] gagal: {$r['judul']}");
            }
            sleep(3); // layanan gratis, jangan terlalu cepat
        }
    }

    private function unduh(string $url)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 120]);
        $d = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code === 200 && $d) ? $d : false;
    }
}
