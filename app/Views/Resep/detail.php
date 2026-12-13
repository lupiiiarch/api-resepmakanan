<?php

/** @var array $resep */

$rawBahan    = $resep['bahan'] ?? [];
$listLangkah = $resep['langkah'] ?? [];

// Deduplikasi bahan yang kembar (misal: nama bahan & takaran sama)
$listBahan = [];
$seenBahan = [];
foreach ($rawBahan as $b) {
    $keyUnik = strtolower(trim((string) ($b['nama_bahan'] ?? '')))
        . '|' . strtolower(trim((string) ($b['jumlah'] ?? '')))
        . '|' . strtolower(trim((string) ($b['satuan'] ?? '')));

    if (!isset($seenBahan[$keyUnik])) {
        $seenBahan[$keyUnik] = count($listBahan);
        $listBahan[] = $b;
    } else {
        $idxAda = $seenBahan[$keyUnik];
        if (empty($listBahan[$idxAda]['keterangan']) && !empty($b['keterangan'])) {
            $listBahan[$idxAda]['keterangan'] = $b['keterangan'];
        }
        if (empty($listBahan[$idxAda]['produk_sembako']) && !empty($b['produk_sembako'])) {
            $listBahan[$idxAda]['produk_sembako'] = $b['produk_sembako'];
        }
    }
}

$langkahPerTahap = [];
foreach ($listLangkah as $step) {
    $tahap = trim((string) ($step['tahap'] ?? 'Langkah Memasak'));
    if ($tahap === '') {
        $tahap = 'Langkah Memasak';
    }
    $langkahPerTahap[$tahap][] = $step;
}

function getFotoDetailByJudul(string $judul): ?string
{
    $l = strtolower($judul);

    if (preg_match('/(nasi|bubur)/', $l)) {
        $file = '08-Nasi-Goreng-Udang.png';
    } elseif (preg_match('/(\bmie\b|\bmi\b|kwetiaw|kwetiau|misoa|bihun|soun|macaroni|spaghetti)/', $l)) {
        $file = '09-Mi-Goreng-Udang.png';
    } elseif (preg_match('/(siomay|dimsum|kukus|martabak|rolade|pepes|otak-otak)/', $l)) {
        $file = '05-Siomay-Udang.png';
    } elseif (preg_match('/(bakso|baso|sup|sop|kuah|perkedel|ball|bola)/', $l)) {
        $file = '02-Bakso-Udang.png';
    } elseif (preg_match('/(kari|gulai|santan|opor|lodeh|tom yam|tomyam|lempah)/', $l)) {
        $file = '06-Kari-Udang.png';
    } elseif (preg_match('/(balado|sambal|sambel|pedas|rica|mercon|geprek|penyet|cabe|cabai|lombok)/', $l)) {
        $file = '01-Udang-Balado-Petai.png';
    } elseif (preg_match('/(tumis|oseng|cah|sayur|kangkung|buncis|brokoli|pokcoy|sawi|kacang|pare|jamur|kol|labu|tahu|tempe|pete|petai|kentang|tauge|toge)/', $l)) {
        $file = '03-Tumis-Udang-Sayur.png';
    } elseif (preg_match('/(tepung|crispy|krispi|kremes|goreng|oatmeal|tempura|rempeyek)/', $l)) {
        $file = '04-Udang-Goreng-Tepung.png';
    } elseif (preg_match('/(bakar|panggang|saus|saos|tiram|asam manis|mentega|kecap|madu|lada hitam|teriyaki)/', $l)) {
        $file = '07-Udang-Bakar.png';
    } else {
        $pool = [
            '01-Udang-Balado-Petai.png',
            '02-Bakso-Udang.png',
            '03-Tumis-Udang-Sayur.png',
            '04-Udang-Goreng-Tepung.png',
            '05-Siomay-Udang.png',
            '06-Kari-Udang.png',
            '07-Udang-Bakar.png',
            '08-Nasi-Goreng-Udang.png',
            '09-Mi-Goreng-Udang.png',
        ];
        $file = $pool[abs(crc32($l)) % count($pool)];
    }

    if (is_file(FCPATH . 'images/resep/' . $file)) {
        return base_url('images/resep/' . $file);
    }

    return null;
}

$fotoDetailUrl = getFotoDetailByJudul($resep['judul']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($resep['judul']) ?> — RacikRasa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --rr-primary: #059669;
            --rr-primary-dark: #047857;
            --rr-primary-soft: #ecfdf5;
            --rr-bg: #fafaf9;
            --rr-text: #1c1917;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--rr-bg);
            color: var(--rr-text);
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }

        .navbar-rr {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e7e5e4;
        }

        .detail-hero-photo {
            height: 210px;
            background: linear-gradient(135deg, #f8fafc 0%, #ecfdf5 100%);
            border-bottom: 1px solid #e7e5e4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .detail-hero-photo img {
            max-height: 100%;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 1rem;
        }

        .bahan-row {
            transition: opacity 0.2s ease;
        }

        .bahan-row.sudah-punya .bahan-teks {
            text-decoration: line-through;
            color: #a8a29e;
        }

        .bahan-row.sudah-punya .select-sembako {
            opacity: 0.5;
        }

        .select-sembako {
            font-size: 0.8rem;
            border-radius: 0.6rem;
            border-color: #d1fae5;
            background-color: #f8fafc;
            color: #1c1917;
        }

        .select-sembako:focus {
            border-color: var(--rr-primary);
            box-shadow: 0 0 0 0.2rem rgba(5, 150, 105, 0.15);
        }

        .estimasi-box {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid #a7f3d0;
            border-radius: 1rem;
        }

        .step-number {
            width: 32px;
            height: 32px;
            background: var(--rr-primary-soft);
            color: var(--rr-primary);
            font-weight: 700;
            font-size: 0.88rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-rr sticky-top py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="/" class="btn btn-light border rounded-pill px-3 py-1 fw-semibold small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Koleksi
            </a>

            <a href="/" class="text-decoration-none brand-font fw-bold fs-5" style="color: #064e3b;">
                Racik<span style="color: #059669;">Rasa</span>
            </a>
        </div>
    </nav>

    <main class="container py-5" style="max-width: 1060px;">
        <!-- Header Foto, Judul & Tombol Favorit -->
        <div class="bg-white border rounded-4 overflow-hidden shadow-sm mb-4">
            <?php if ($fotoDetailUrl): ?>
                <div class="detail-hero-photo">
                    <img src="<?= esc($fotoDetailUrl) ?>" alt="<?= esc($resep['judul']) ?>">
                </div>
            <?php endif; ?>

            <div class="p-4 p-md-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="badge rounded-pill px-3 py-2 mb-2" style="background: var(--rr-primary-soft); color: var(--rr-primary);">
                            Resep #<?= esc($resep['id_resep']) ?>
                        </span>
                        <h1 class="brand-font display-6 fw-bold mb-0" style="color: #064e3b;">
                            <?= esc($resep['judul']) ?>
                        </h1>
                    </div>

                    <button type="button"
                        id="btnFavoritDetail"
                        data-id="<?= esc($resep['id_resep']) ?>"
                        class="btn btn-outline-danger rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-heart me-1"></i>
                        <span id="labelFavorit">Simpan ke Favorit</span>
                        (<span id="jumlahSukaDetail"><?= esc($resep['jumlah_suka'] ?? 0) ?></span>)
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Kolom Kiri: Bahan + Dropdown Produk Sembako + Estimasi Harga -->
            <div class="col-12 col-lg-5">
                <div class="bg-white border rounded-4 p-4 shadow-sm d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h5 fw-bold mb-0">
                            <i class="bi bi-basket2 text-success me-2"></i>Bahan-Bahan
                        </h2>
                        <span class="badge bg-light text-muted border"><?= count($listBahan) ?> item</span>
                    </div>
                    <p class="text-muted small mb-3">
                        Centang bahan yang <strong>sudah ada di rumah</strong> agar tidak ikut dihitung dalam estimasi belanja.
                    </p>

                    <?php if (!empty($listBahan)): ?>
                        <div class="list-group list-group-flush mb-4">
                            <?php foreach ($listBahan as $b): ?>
                                <?php
                                $takaranParts = array_filter([
                                    $b['jumlah'] ?? '',
                                    $b['satuan'] ?? ''
                                ], fn($v) => trim((string)$v) !== '');
                                $takaranStr = implode(' ', $takaranParts);
                                $keterangan = trim((string) ($b['keterangan'] ?? ''));
                                $produkSembako = $b['produk_sembako'] ?? [];
                                ?>
                                <div class="list-group-item px-0 py-3 border-light bahan-row">
                                    <label class="d-flex align-items-start gap-2 mb-0" style="cursor: pointer;">
                                        <input class="form-check-input mt-1 chk-bahan flex-shrink-0" type="checkbox">
                                        <div class="bahan-teks">
                                            <span class="fw-bold text-dark"><?= esc($b['nama_bahan']) ?></span>
                                            <?php if ($takaranStr !== ''): ?>
                                                <span class="text-success fw-semibold ms-1">(<?= esc($takaranStr) ?>)</span>
                                            <?php endif; ?>
                                            <?php if ($keterangan !== ''): ?>
                                                <small class="d-block text-muted"><?= esc($keterangan) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </label>

                                    <?php if (!empty($produkSembako)): ?>
                                        <div class="mt-2 ms-4">
                                            <select class="form-select form-select-sm select-sembako" aria-label="Pilih produk sembako">
                                                <?php foreach ($produkSembako as $prod): ?>
                                                    <?php
                                                    $harga = (float) ($prod['price'] ?? 0);
                                                    $namaProd = $prod['name'] ?? 'Produk Sembako';
                                                    ?>
                                                    <option value="<?= esc($harga) ?>">
                                                        <?= esc($namaProd) ?> — Rp<?= number_format($harga, 0, ',', '.') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                                <option value="0">— Tidak perlu beli produk ini —</option>
                                            </select>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Box Estimasi Total Belanja -->
                        <div class="estimasi-box p-3 mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-success-emphasis">
                                    <i class="bi bi-calculator me-1"></i>Estimasi Total Belanja
                                </span>
                                <span id="jumlahItemBeli" class="badge bg-success-subtle text-success">0 produk dipilih</span>
                            </div>
                            <div class="fs-4 fw-bold" style="color: #064e3b;" id="totalEstimasiHarga">
                                Rp0
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                                *Harga berdasarkan pilihan produk Toko Sembako yang belum dicentang.
                            </small>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">Data bahan belum tersedia untuk resep ini.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom Kanan: Cara Membuat -->
            <div class="col-12 col-lg-7">
                <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
                    <h2 class="h5 fw-bold mb-4">
                        <i class="bi bi-list-ol text-success me-2"></i>Cara Membuat
                    </h2>

                    <?php if (!empty($langkahPerTahap)): ?>
                        <?php foreach ($langkahPerTahap as $namaTahap => $steps): ?>
                            <div class="mb-4">
                                <h3 class="h6 text-uppercase fw-bold text-success mb-3 pb-2 border-bottom" style="letter-spacing: 0.5px;">
                                    <?= esc($namaTahap) ?>
                                </h3>
                                <div class="d-flex flex-column gap-3">
                                    <?php foreach ($steps as $idx => $step): ?>
                                        <?php
                                        $nomor = $step['nomor_langkah'] ?? ($idx + 1);
                                        $teks = $step['deskripsi']
                                            ?? $step['instruksi']
                                            ?? $step['langkah']
                                            ?? $step['isi_langkah']
                                            ?? $step['keterangan']
                                            ?? '';
                                        ?>
                                        <div class="d-flex gap-3 align-items-start">
                                            <span class="step-number"><?= esc($nomor) ?></span>
                                            <p class="mb-0 pt-1" style="line-height: 1.65;">
                                                <?= esc($teks) ?>
                                            </p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small mb-0">Langkah pembuatan belum tersedia untuk resep ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        function hitungEstimasiBelanja() {
            let total = 0;
            let count = 0;

            document.querySelectorAll('.bahan-row').forEach(row => {
                const chk = row.querySelector('.chk-bahan');
                const sel = row.querySelector('.select-sembako');

                if (sel && (!chk || !chk.checked)) {
                    const harga = parseFloat(sel.value) || 0;
                    if (harga > 0) {
                        total += harga;
                        count++;
                    }
                }
            });

            const totalEl = document.getElementById('totalEstimasiHarga');
            const countEl = document.getElementById('jumlahItemBeli');

            if (totalEl) {
                totalEl.textContent = 'Rp' + total.toLocaleString('id-ID');
            }
            if (countEl) {
                countEl.textContent = count + ' produk dipilih';
            }
        }

        document.querySelectorAll('.chk-bahan').forEach(chk => {
            chk.addEventListener('change', function() {
                this.closest('.bahan-row').classList.toggle('sudah-punya', this.checked);
                hitungEstimasiBelanja();
            });
        });

        document.querySelectorAll('.select-sembako').forEach(sel => {
            sel.addEventListener('change', hitungEstimasiBelanja);
        });

        hitungEstimasiBelanja();

        const btnFav = document.getElementById('btnFavoritDetail');
        const idResep = String(btnFav.dataset.id);
        let likedIds = JSON.parse(localStorage.getItem('racikrasa_liked') || '[]');

        function renderStatusFavorit() {
            const isLiked = likedIds.includes(idResep);
            const icon = btnFav.querySelector('i');
            const label = document.getElementById('labelFavorit');

            if (isLiked) {
                btnFav.classList.replace('btn-outline-danger', 'btn-danger');
                icon.classList.replace('bi-heart', 'bi-heart-fill');
                label.textContent = 'Tersimpan di Favorit';
            } else {
                btnFav.classList.replace('btn-danger', 'btn-outline-danger');
                icon.classList.replace('bi-heart-fill', 'bi-heart');
                label.textContent = 'Simpan ke Favorit';
            }
        }

        renderStatusFavorit();

        btnFav.addEventListener('click', async function() {
            const isLiked = likedIds.includes(idResep);
            const action = isLiked ? 'unlike' : 'like';
            btnFav.disabled = true;

            try {
                const formData = new URLSearchParams();
                formData.append('action', action);

                const res = await fetch(`/resep/${idResep}/suka`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData.toString()
                });
                const json = await res.json();

                if (json.status === 'success') {
                    document.getElementById('jumlahSukaDetail').textContent = json.jumlah_suka;
                    if (json.liked) {
                        if (!likedIds.includes(idResep)) likedIds.push(idResep);
                    } else {
                        likedIds = likedIds.filter(item => item !== idResep);
                    }
                    localStorage.setItem('racikrasa_liked', JSON.stringify(likedIds));
                    renderStatusFavorit();
                }
            } finally {
                btnFav.disabled = false;
            }
        });
    </script>
</body>

</html>