<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Simpan di: app/Commands/GenerateGambarResep.php
 * Jalankan : php spark resep:gambar
 * Opsi     : --force  (timpa gambar yang sudah ada)
 *
 * Gambar dibuat dari judul tiap resep, disimpan ke public/images/resep/{id_resep}.jpg
 * Aman dihentikan (Ctrl+C) dan dilanjutkan: gambar yang sudah ada dilewati.
 */
class GenerateGambarResep extends BaseCommand
{
    protected $group       = 'RacikRasa';
    protected $name        = 'resep:gambar';
    protected $description = 'Generate gambar makanan per resep dari judulnya (otomatis menunggu saat kena limit)';
    protected $usage       = 'resep:gambar [--force]';

    // Jeda antar gambar (detik). Layanan gratis membatasi 1 gambar / 45 detik per IP.
    private int $jedaAntarGambar = 46;

    // Maksimal percobaan ulang per gambar saat kena limit / server penuh.
    private int $maksPercobaan = 6;

    public function run(array $params)
    {
        $force = CLI::getOption('force') !== null;

        $dir = FCPATH . 'images' . DIRECTORY_SEPARATOR . 'resep' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $db     = \Config\Database::connect();
        $daftar = $db->table('resep')
            ->select('id_resep, judul')
            ->orderBy('id_resep', 'ASC')
            ->get()
            ->getResultArray();

        $total  = count($daftar);
        $berhasil = 0;
        $gagal    = 0;
        $dilewati = 0;

        CLI::write("Total resep: {$total}. Perkiraan waktu: ~" . round($total * $this->jedaAntarGambar / 60) . " menit.", 'cyan');
        CLI::write('Tekan Ctrl+C kapan saja; jalankan ulang untuk melanjutkan.', 'cyan');
        CLI::newLine();

        foreach ($daftar as $i => $r) {
            $id    = (int) $r['id_resep'];
            $judul = trim($r['judul']);
            $path  = $dir . $id . '.jpg';
            $urut  = ($i + 1) . '/' . $total;

            if (is_file($path) && !$force) {
                CLI::write("[{$urut}] #{$id} sudah ada, dilewati");
                $dilewati++;
                continue;
            }

            $url = $this->buatUrl($judul, $id);
            $bin = $this->unduhDenganRetry($url);

            if ($bin !== false && $this->gambarValid($bin)) {
                file_put_contents($path, $bin);
                CLI::write("[{$urut}] #{$id} OK: {$judul}", 'green');
                $berhasil++;
                sleep($this->jedaAntarGambar);
            } else {
                CLI::error("[{$urut}] #{$id} GAGAL: {$judul}");
                $gagal++;
            }
        }

        CLI::newLine();
        CLI::write("Selesai. Berhasil: {$berhasil} | Gagal: {$gagal} | Dilewati: {$dilewati}", 'yellow');
        if ($gagal > 0) {
            CLI::write('Jalankan ulang perintah yang sama untuk mengulang yang gagal saja.', 'yellow');
        }
    }

    private function buatUrl(string $judul, int $seed): string
    {
        $prompt = "professional food photography of {$judul}, Indonesian home-cooked dish with shrimp, "
            . 'served on a plate, top-down view, natural window light, shallow depth of field, '
            . 'appetizing, no people, no text';

        return 'https://image.pollinations.ai/prompt/' . rawurlencode($prompt) . '?' . http_build_query([
            'width'  => 800,
            'height' => 500,
            'nologo' => 'true',
            'seed'   => $seed, // seed = id resep, jadi hasil konsisten kalau diulang
        ]);
    }

    private function gambarValid(string $bin): bool
    {
        return strlen($bin) > 8192 && @getimagesizefromstring($bin) !== false;
    }

    private function unduhDenganRetry(string $url)
    {
        for ($i = 1; $i <= $this->maksPercobaan; $i++) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT        => 120,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 Safari/537.36',
            ]);
            $data = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);

            if ($code === 200 && $data) {
                return $data;
            }

            // Kena limit / server penuh / timeout: tunggu lalu coba lagi
            if (in_array($code, [0, 402, 429, 503], true)) {
                $tunggu = preg_match('/Retry after (\d+)s/i', (string) $data, $m) ? ((int) $m[1] + 2) : 15;
                $info   = $code === 0 ? "curl: {$err}" : "HTTP {$code}";
                CLI::write("   {$info}, menunggu {$tunggu} detik (percobaan {$i}/{$this->maksPercobaan})...", 'yellow');
                sleep($tunggu);
                continue;
            }

            CLI::error("   HTTP {$code}, berhenti untuk gambar ini. " . substr((string) $data, 0, 120));
            return false;
        }

        return false;
    }
}
