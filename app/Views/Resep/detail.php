<?php

/** @var array $resep */ ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($resep['judul']) ?> - Detail Resep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <!-- Tombol Kembali -->
        <a href="/" class="btn btn-outline-secondary mb-4">&larr; Kembali ke Daftar Resep</a>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <!-- Judul Resep -->
                <h1 class="card-title mb-2"><?= esc($resep['judul']) ?></h1>
                <?php if (!empty($resep['url'])): ?>
                    <?php
                    $fullUrl = str_starts_with($resep['url'], 'http')
                        ? $resep['url']
                        : 'https://cookpad.com' . $resep['url'];
                    ?>
                    <p class="text-muted small mb-4">
                        Sumber: <a href="<?= esc($fullUrl) ?>" target="_blank" rel="noopener noreferrer"><?= esc($fullUrl) ?></a>
                    </p>
                <?php endif; ?>

                <hr>

                <div class="row mt-4">
                    <!-- Kolom Kiri: Daftar Bahan -->
                    <div class="col-md-5 mb-4">
                        <h4 class="mb-3 text-primary">Bahan-Bahan</h4>
                        <?php if (!empty($resep['bahan'])): ?>
                            <ul class="list-group list-group-flush border rounded">
                                <?php foreach ($resep['bahan'] as $b): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?= esc($b['nama_bahan']) ?></strong>
                                            <?php if (!empty($b['keterangan'])): ?>
                                                <div class="text-muted small"><?= esc($b['keterangan']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">
                                            <?= esc($b['jumlah']) ?> <?= esc($b['satuan']) ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted">Data bahan belum tersedia.</p>
                        <?php endif; ?>
                    </div>

                    <!-- Kolom Kanan: Langkah Memasak -->
                    <div class="col-md-7">
                        <h4 class="mb-3 text-success">Cara Membuat</h4>
                        <?php if (!empty($resep['langkah'])): ?>
                            <div class="list-group">
                                <?php foreach ($resep['langkah'] as $l): ?>
                                    <div class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1 fw-bold">
                                                Langkah <?= esc($l['nomor_langkah']) ?>
                                                <?php if (!empty($l['tahap'])): ?>
                                                    <span class="badge bg-secondary ms-1"><?= esc($l['tahap']) ?></span>
                                                <?php endif; ?>
                                            </h6>
                                        </div>
                                        <p class="mb-1 mt-1"><?= esc($l['deskripsi']) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Langkah memasak belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>