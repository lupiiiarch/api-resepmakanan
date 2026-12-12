<?php

/** @var array $resep */
/** @var string|null $keyword */
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Resep Masakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <h1 class="mb-4">Kumpulan Resep Masakan</h1>

        <!-- Form Pencarian -->
        <form action="/" method="get" class="mb-4 d-flex gap-2">
            <input type="text" name="q" class="form-control" placeholder="Cari judul resep..." value="<?= esc($keyword ?? '') ?>">
            <button type="submit" class="btn btn-primary">Cari</button>
            <?php if (!empty($keyword)): ?>
                <a href="/" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Daftar Kartu Resep -->
        <div class="row">
            <?php if (!empty($resep)): ?>
                <?php foreach ($resep as $r): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <h5 class="card-title"><?= esc($r['judul']) ?></h5>
                                <a href="/resep/<?= $r['id_resep'] ?>" class="btn btn-sm btn-outline-primary mt-3 align-self-start">Lihat Resep</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning">Resep tidak ditemukan.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>