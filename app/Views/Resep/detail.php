<?php

/** @var array $resep */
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

        .recipe-header-card {
            background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
            color: #ffffff;
            border-radius: 1.5rem;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .ingredient-card,
        .step-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 1.25rem;
        }

        .ingredient-item {
            cursor: pointer;
            transition: background-color 0.15s ease;
            user-select: none;
        }

        .ingredient-item:hover {
            background-color: #f5f5f4;
        }

        .ingredient-item.checked .ingredient-name {
            text-decoration: line-through;
            color: #a8a29e;
        }

        .step-number {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 10px;
            background-color: var(--rr-primary-soft);
            color: var(--rr-primary);
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #fff;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar RacikRasa -->
    <nav class="navbar navbar-rr sticky-top py-3 no-print">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="/">
                <svg width="34" height="34" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="12" fill="#059669" />
                    <path d="M21 15C21 10.5 25.5 7.5 30 8C29.5 12.5 26.5 16 21 15Z" fill="#A7F3D0" />
                    <path d="M19.5 16C17.5 12 13.5 10 10 11C11 14.5 14.5 17 19.5 16Z" fill="#FDE68A" />
                    <path d="M8 20H32C32 26.6274 26.6274 32 20 32C13.3726 32 8 26.6274 8 20Z" fill="#FFFFFF" />
                    <rect x="14" y="33" width="12" height="2.2" rx="1.1" fill="#A7F3D0" />
                </svg>
                <span class="brand-font fs-4 fw-bold" style="color: #064e3b;">Racik<span style="color: #059669;">Rasa</span></span>
            </a>

            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-light border rounded-pill btn-sm px-3">
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
                <a href="/" class="btn btn-outline-success rounded-pill btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i> Semua Resep
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4 py-md-5">
        <!-- Header Resep -->
        <div class="recipe-header-card shadow-sm mb-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge rounded-pill bg-white text-success px-3 py-2 fw-semibold">
                    <i class="bi bi-journal-text me-1"></i> Resep #<?= esc($resep['id_resep']) ?>
                </span>
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: rgba(255,255,255,0.18);">
                    <i class="bi bi-heart-fill text-warning me-1"></i> <?= esc($resep['jumlah_suka'] ?? 0) ?> Suka
                </span>
            </div>

            <h1 class="brand-font display-6 fw-bold mb-3"><?= esc($resep['judul']) ?></h1>

            <?php if (!empty($resep['url'])): ?>
                <?php
                $fullUrl = str_starts_with($resep['url'], 'http')
                    ? $resep['url']
                    : 'https://cookpad.com' . $resep['url'];
                ?>
                <div class="small" style="color: #d1fae5;">
                    <i class="bi bi-link-45deg me-1"></i> Sumber Referensi:
                    <a href="<?= esc($fullUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-underline">
                        <?= esc($fullUrl) ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Konten Utama: Bahan & Langkah -->
        <div class="row g-4">
            <!-- Kolom Kiri: Daftar Bahan Interaktif -->
            <div class="col-lg-5">
                <div class="ingredient-card p-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0" style="color: #064e3b;">
                            <i class="bi bi-basket2-fill text-success me-2"></i>Bahan-Bahan
                        </h2>
                        <span class="badge bg-light text-muted border">Klik untuk centang</span>
                    </div>

                    <?php if (!empty($resep['bahan'])): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($resep['bahan'] as $b): ?>
                                <li class="list-group-item px-2 py-3 d-flex justify-content-between align-items-start ingredient-item" onclick="toggleBahan(this)">
                                    <div class="d-flex align-items-start gap-2 pe-2">
                                        <input class="form-check-input mt-1" type="checkbox">
                                        <div>
                                            <div class="fw-semibold ingredient-name"><?= esc($b['nama_bahan']) ?></div>
                                            <?php if (!empty($b['keterangan'])): ?>
                                                <div class="text-muted small"><?= esc($b['keterangan']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span class="badge rounded-pill px-3 py-2" style="background-color: var(--rr-primary-soft); color: var(--rr-primary-dark); font-weight: 600;">
                                        <?= esc($b['jumlah']) ?> <?= esc($b['satuan']) ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">Data bahan belum tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom Kanan: Langkah Memasak -->
            <div class="col-lg-7">
                <div class="step-card p-4 shadow-sm">
                    <h2 class="h5 fw-bold mb-4" style="color: #064e3b;">
                        <i class="bi bi-fire text-warning me-2"></i>Cara Membuat
                    </h2>

                    <?php if (!empty($resep['langkah'])): ?>
                        <?php
                        // Kelompokkan langkah berdasarkan tahap (Persiapan, Pengolahan, Penyajian)
                        $langkahPerTahap = [];
                        foreach ($resep['langkah'] as $l) {
                            $namaTahap = !empty($l['tahap']) ? $l['tahap'] : 'Langkah Memasak';
                            $langkahPerTahap[$namaTahap][] = $l;
                        }
                        ?>

                        <?php foreach ($langkahPerTahap as $tahap => $daftarLangkah): ?>
                            <div class="mb-4 last-mb-0">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <span class="badge rounded-pill px-3 py-2" style="background-color: #d1fae5; color: #065f46; font-size: 0.85rem;">
                                        <i class="bi bi-layers-fill me-1"></i> Tahap <?= esc($tahap) ?>
                                    </span>
                                    <hr class="flex-grow-1 my-0 opacity-25">
                                </div>

                                <div class="d-flex flex-column gap-3">
                                    <?php foreach ($daftarLangkah as $l): ?>
                                        <div class="p-3 rounded-4 border bg-light bg-opacity-50 d-flex gap-3">
                                            <div class="step-number">
                                                <?= esc($l['nomor_langkah']) ?>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="mb-0" style="line-height: 1.65;">
                                                    <?= esc($l['deskripsi']) ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">Langkah memasak belum tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
</body>

</html>