<?php

/** @var array $resep */

// Deteksi otomatis data bahan & langkah dari controller, atau ambil langsung jika belum ada
$listBahan = $bahan ?? $detail_bahan ?? $resep['bahan'] ?? $resep['bahan_bahan'] ?? [];
$listLangkah = $langkah ?? $cara_membuat ?? $steps ?? $resep['langkah'] ?? $resep['langkah_memasak'] ?? [];

if (empty($listBahan) && !empty($resep['id_resep'])) {
    $db = \Config\Database::connect();
    $listBahan = $db->table('resep_bahan')
        ->select('bahan.nama_bahan, resep_bahan.*')
        ->join('bahan', 'bahan.id_bahan = resep_bahan.id_bahan')
        ->where('resep_bahan.id_resep', $resep['id_resep'])
        ->get()
        ->getResultArray();
}

if (empty($listLangkah) && empty($resep['cara_membuat']) && !empty($resep['id_resep'])) {
    $db = \Config\Database::connect();
    if ($db->tableExists('langkah_memasak')) {
        $listLangkah = $db->table('langkah_memasak')
            ->where('id_resep', $resep['id_resep'])
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();
    } elseif ($db->tableExists('resep_langkah')) {
        $listLangkah = $db->table('resep_langkah')
            ->where('id_resep', $resep['id_resep'])
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();
    }
}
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

        .bahan-item {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .bahan-item.checked span {
            text-decoration: line-through;
            color: #a8a29e;
        }

        .step-number {
            width: 34px;
            height: 34px;
            background: var(--rr-primary-soft);
            color: var(--rr-primary);
            font-weight: 700;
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

            <span class="brand-font fw-bold fs-5" style="color: #064e3b;">
                Racik<span style="color: #059669;">Rasa</span>
            </span>
        </div>
    </nav>

    <main class="container py-5" style="max-width: 920px;">
        <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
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

        <div class="row g-4">
            <!-- Kolom Bahan dengan Checklist -->
            <div class="col-12 col-lg-5">
                <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h5 fw-bold mb-0">
                            <i class="bi bi-basket2 text-success me-2"></i>Bahan-Bahan
                        </h2>
                        <span class="badge bg-light text-muted border"><?= count($listBahan) ?> item</span>
                    </div>
                    <p class="text-muted small mb-3">Centang bahan yang sudah siap atau sudah dibeli.</p>

                    <div class="list-group list-group-flush">
                        <?php foreach ($listBahan as $b): ?>
                            <?php
                            $namaBahan = is_array($b) ? ($b['nama_bahan'] ?? $b['bahan'] ?? $b['nama'] ?? '') : $b;
                            $takaran = is_array($b) ? ($b['takaran'] ?? $b['jumlah'] ?? $b['keterangan'] ?? '') : '';
                            ?>
                            <label class="list-group-item px-0 py-2 border-light d-flex align-items-center gap-2 bahan-item">
                                <input class="form-check-input mt-0 chk-bahan" type="checkbox">
                                <span>
                                    <strong><?= esc($namaBahan) ?></strong>
                                    <?php if (!empty($takaran)): ?>
                                        <small class="text-muted">— <?= esc($takaran) ?></small>
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Kolom Langkah Memasak -->
            <div class="col-12 col-lg-7">
                <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
                    <h2 class="h5 fw-bold mb-4">
                        <i class="bi bi-list-ol text-success me-2"></i>Cara Membuat
                    </h2>

                    <?php if (!empty($listLangkah)): ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($listLangkah as $i => $step): ?>
                                <?php
                                $nomor = is_array($step) ? ($step['urutan'] ?? $step['step'] ?? ($i + 1)) : ($i + 1);
                                $teksLangkah = is_array($step) ? ($step['deskripsi'] ?? $step['instruksi'] ?? $step['langkah'] ?? $step['keterangan'] ?? '') : $step;
                                ?>
                                <div class="d-flex gap-3 align-items-start">
                                    <span class="step-number"><?= esc($nomor) ?></span>
                                    <p class="mb-0 pt-1" style="line-height: 1.65;">
                                        <?= esc($teksLangkah) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif (!empty($resep['cara_membuat'])): ?>
                        <div style="white-space: pre-line; line-height: 1.75;">
                            <?= esc($resep['cara_membuat']) ?>
                        </div>
                    <?php elseif (!empty($resep['langkah_text'])): ?>
                        <div style="white-space: pre-line; line-height: 1.75;">
                            <?= esc($resep['langkah_text']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Checklist bahan (coret otomatis saat dicentang)
        document.querySelectorAll('.chk-bahan').forEach(chk => {
            chk.addEventListener('change', function() {
                this.closest('.bahan-item').classList.toggle('checked', this.checked);
            });
        });

        // Tombol Favorit (terhubung dengan like/unlike di database & localStorage)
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