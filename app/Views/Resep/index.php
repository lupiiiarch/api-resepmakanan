<?php

/** @var array $resep */
/** @var string|null $keyword */

function getTemaResep(string $judul): array
{
    $l = strtolower($judul);

    if (preg_match('/(tepung|crispy|goreng|perkedel|oatmeal|ball|bakso|baso|martabak)/', $l)) {
        return [
            'label' => 'Goreng & Renyah',
            'bg'    => 'linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%)',
            'icon'  => 'bi-fire',
        ];
    }
    if (preg_match('/(balado|sambal|sambel|pedas|rica|padang|asam manis|lombok|cabe|cabai|merah|ijo|hijau)/', $l)) {
        return [
            'label' => 'Pedas & Bumbu Kaya',
            'bg'    => 'linear-gradient(135deg, #e11d48 0%, #fb7185 100%)',
            'icon'  => 'bi-flame',
        ];
    }
    if (preg_match('/(sup|kuah|tom yam|lempah|bubur|misoa|kwetiaw|nasi|macaroni)/', $l)) {
        return [
            'label' => 'Kuah, Mie & Nasi',
            'bg'    => 'linear-gradient(135deg, #0284c7 0%, #38bdf8 100%)',
            'icon'  => 'bi-cup-hot-fill',
        ];
    }
    if (preg_match('/(tumis|oseng|cah|sayur|kangkung|buncis|brokoli|pokcoy|sawi|kacang|pare|jamur|kol|labu|tahu|tempe|pete|petai|kentang)/', $l)) {
        return [
            'label' => 'Tumis & Sayuran',
            'bg'    => 'linear-gradient(135deg, #059669 0%, #34d399 100%)',
            'icon'  => 'bi-flower1',
        ];
    }

    return [
        'label' => 'Olahan Spesial',
        'bg'    => 'linear-gradient(135deg, #ea580c 0%, #fb923c 100%)',
        'icon'  => 'bi-stars',
    ];
}

function getFotoResepByJudul(string $judul): ?string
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
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RacikRasa — Inspirasi Resep Harian & Belanja Cerdas</title>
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
            --rr-muted: #57534e;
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

        .hero-section {
            background: radial-gradient(circle at top right, #d1fae5 0%, #ecfdf5 45%, #fafaf9 100%);
            border-bottom: 1px solid #e7e5e4;
            padding: 4rem 0 3.5rem;
            position: relative;
            z-index: 2;
        }

        .btn-rr-primary {
            background-color: var(--rr-primary);
            border-color: var(--rr-primary);
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.55rem 1.4rem;
            transition: all 0.2s ease;
        }

        .btn-rr-primary:hover {
            background-color: var(--rr-primary-dark);
            border-color: var(--rr-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-rr-outline {
            border: 1.5px solid var(--rr-primary);
            color: var(--rr-primary);
            background: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.5rem 1.2rem;
            transition: all 0.2s ease;
        }

        .btn-rr-outline:hover {
            background: var(--rr-primary-soft);
            color: var(--rr-primary-dark);
        }

        .recipe-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 1.25rem;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px -10px rgba(28, 25, 23, 0.09);
            border-color: #a7f3d0;
        }

        .card-photo-box {
            height: 165px;
            background: linear-gradient(135deg, #f8fafc 0%, #ecfdf5 100%);
            border-bottom: 1px solid #f1f5f9;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 2.3rem 0.75rem 0.65rem;
        }

        .card-photo-box img {
            max-height: 100%;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 0.75rem;
            transition: transform 0.35s ease;
        }

        .recipe-card:hover .card-photo-box img {
            transform: scale(1.05);
        }

        .card-banner {
            height: 165px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.15rem 1.25rem;
            overflow: hidden;
        }

        .card-banner-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.16;
            background-image: radial-gradient(#ffffff 1.5px, transparent 1.5px);
            background-size: 14px 14px;
        }

        .card-banner-watermark {
            position: absolute;
            right: -12px;
            bottom: -18px;
            font-size: 5.5rem;
            color: rgba(255, 255, 255, 0.18);
            transform: rotate(-12deg);
            pointer-events: none;
        }

        .badge-likes {
            background: rgba(255, 255, 255, 0.95);
            color: #1c1917;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            border: 1px solid #e7e5e4;
            transition: transform 0.15s ease;
        }

        .badge-likes:hover {
            transform: scale(1.05);
        }

        .badge-kategori {
            background: rgba(6, 78, 59, 0.82);
            backdrop-filter: blur(4px);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.72rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            letter-spacing: 0.2px;
            z-index: 1;
        }

        .footer-rr {
            background: #ffffff;
            border-top: 1px solid #e7e5e4;
            color: var(--rr-muted);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-rr sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="/">
                <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="12" fill="#059669" />
                    <path d="M21 15C21 10.5 25.5 7.5 30 8C29.5 12.5 26.5 16 21 15Z" fill="#A7F3D0" />
                    <path d="M19.5 16C17.5 12 13.5 10 10 11C11 14.5 14.5 17 19.5 16Z" fill="#FDE68A" />
                    <path d="M8 20H32C32 26.6274 26.6274 32 20 32C13.3726 32 8 26.6274 8 20Z" fill="#FFFFFF" />
                    <rect x="14" y="33" width="12" height="2.2" rx="1.1" fill="#A7F3D0" />
                </svg>
                <div class="lh-1">
                    <span class="brand-font fs-4 fw-bold" style="color: #064e3b;">Racik<span style="color: #059669;">Rasa</span></span>
                    <small class="d-block text-muted" style="font-size: 0.7rem; letter-spacing: 0.3px;">Resep &amp; Belanja Cerdas</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                <button type="button" id="btnBukaHargaSembako" class="btn btn-rr-outline btn-sm" data-bs-toggle="modal" data-bs-target="#modalHargaSembako">
                    <i class="bi bi-tags-fill me-1"></i> Daftar Harga Sembako
                </button>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container text-center">
            <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background-color: #d1fae5; color: #065f46;">
                <i class="bi bi-stars me-1"></i> Temukan Ide Masakan dari Bahan di Dapur
            </span>
            <h1 class="brand-font display-5 fw-bold mb-3" style="color: #064e3b;">
                Masak Lebih Mudah, Nikmat Setiap Hari
            </h1>
            <p class="text-muted mx-auto mb-4" style="max-width: 580px;">
                Jelajahi koleksi resep pilihan lengkap dengan takaran bahan, estimasi belanja, dan panduan langkah demi langkah yang praktis.
            </p>

            <form action="/" method="get" class="search-box mx-auto d-flex align-items-center bg-white rounded-pill p-2 shadow-sm" style="max-width: 640px; border: 1px solid #d1fae5;">
                <i class="bi bi-search text-muted ms-3 me-2 fs-5"></i>
                <input
                    type="text"
                    name="q"
                    value="<?= esc($keyword ?? '') ?>"
                    class="form-control border-0 shadow-none bg-transparent"
                    placeholder="Cari nama masakan atau bahan (misal: Balado, Pete, Saus Tiram)...">
                <?php if (!empty($keyword)): ?>
                    <a href="/" class="btn btn-link text-muted text-decoration-none px-2" title="Reset pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                    Cari
                </button>
            </form>
        </div>
    </header>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="h4 fw-bold mb-1">
                    <?php if (!empty($keyword)): ?>
                        Hasil Pencarian: "<?= esc($keyword) ?>"
                    <?php else: ?>
                        Koleksi Resep Pilihan
                    <?php endif; ?>
                </h2>
                <p class="text-muted small mb-0" id="infoJumlahResep">Menampilkan <?= count($resep) ?> resep tersedia</p>
            </div>

            <div class="btn-group" role="group">
                <button type="button" id="filterSemua" class="btn btn-success btn-sm rounded-start-pill px-3 fw-semibold">
                    Semua Resep
                </button>
                <button type="button" id="filterFavorit" class="btn btn-outline-success btn-sm rounded-end-pill px-3 fw-semibold">
                    <i class="bi bi-heart-fill text-danger me-1"></i>Favorit Saya (<span id="countFavorit">0</span>)
                </button>
            </div>
        </div>

        <?php if (!empty($resep)): ?>
            <div class="row g-4" id="gridResep">
                <?php foreach ($resep as $item): ?>
                    <?php
                    $tema = getTemaResep($item['judul']);
                    $fotoUrl = getFotoResepByJudul($item['judul']);
                    ?>
                    <div class="col-12 col-md-6 col-lg-4" data-resep-id="<?= esc($item['id_resep']) ?>">
                        <article class="recipe-card position-relative">
                            <?php if ($fotoUrl): ?>
                                <div class="card-photo-box">
                                    <div class="position-absolute top-0 start-0 end-0 px-3 pt-2 d-flex justify-content-between align-items-center" style="z-index: 2;">
                                        <span class="badge-kategori">
                                            <i class="bi <?= $tema['icon'] ?> me-1"></i><?= esc($tema['label']) ?>
                                        </span>

                                        <button type="button"
                                            class="badge-likes btn-suka shadow-sm"
                                            data-id="<?= esc($item['id_resep']) ?>"
                                            style="z-index: 3; cursor: pointer;">
                                            <i class="bi bi-heart text-danger me-1"></i>
                                            <span class="jumlah-suka"><?= esc($item['jumlah_suka'] ?? 0) ?></span> Suka
                                        </button>
                                    </div>

                                    <img src="<?= esc($fotoUrl) ?>" alt="<?= esc($item['judul']) ?>">
                                </div>
                            <?php else: ?>
                                <div class="card-banner" style="background: <?= $tema['bg'] ?>;">
                                    <div class="card-banner-pattern"></div>
                                    <i class="bi <?= $tema['icon'] ?> card-banner-watermark"></i>

                                    <div class="d-flex justify-content-between align-items-center w-100" style="z-index: 2;">
                                        <span class="badge-kategori">
                                            <i class="bi <?= $tema['icon'] ?> me-1"></i><?= esc($tema['label']) ?>
                                        </span>

                                        <button type="button"
                                            class="badge-likes btn-suka border-0 shadow-sm"
                                            data-id="<?= esc($item['id_resep']) ?>"
                                            style="z-index: 3; cursor: pointer;">
                                            <i class="bi bi-heart text-danger me-1"></i>
                                            <span class="jumlah-suka"><?= esc($item['jumlah_suka'] ?? 0) ?></span> Suka
                                        </button>
                                    </div>

                                    <div class="text-white small fw-semibold opacity-75" style="z-index: 1;">
                                        Resep #<?= esc($item['id_resep']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h3 class="h5 fw-bold mb-3" style="line-height: 1.45;">
                                    <a href="/resep/<?= esc($item['id_resep']) ?>" class="text-decoration-none text-dark stretched-link">
                                        <?= esc($item['judul']) ?>
                                    </a>
                                </h3>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <span class="small fw-semibold" style="color: var(--rr-primary);">
                                        Lihat Bahan &amp; Cara Masak
                                    </span>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background: var(--rr-primary-soft); color: var(--rr-primary);">
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="emptyFavorit" class="text-center py-5 bg-white rounded-4 border d-none">
                <i class="bi bi-heartbreak display-4 text-muted mb-3 d-block"></i>
                <h3 class="h5 fw-bold">Belum Ada Resep Favorit</h3>
                <p class="text-muted mb-3">Klik ikon hati pada kartu resep untuk menyimpannya ke daftar favoritmu.</p>
                <button type="button" id="btnKembaliSemua" class="btn btn-rr-primary">Lihat Semua Resep</button>
            </div>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded-4 border">
                <i class="bi bi-search display-4 text-muted mb-3 d-block"></i>
                <h3 class="h5 fw-bold">Resep Tidak Ditemukan</h3>
                <p class="text-muted mb-3">Tidak ada resep yang cocok dengan kata kunci "<?= esc($keyword) ?>".</p>
                <a href="/" class="btn btn-rr-primary">Tampilkan Semua Resep</a>
            </div>
        <?php endif; ?>
    </main>

    <!-- Modal Daftar Harga Sembako -->
    <div class="modal fade" id="modalHargaSembako" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            <i class="bi bi-tags-fill text-success me-2"></i>Daftar Harga Toko Sembako
                        </h5>
                        <small class="text-muted">Katalog harga bahan pangan terkini dari mitra Toko Sembako</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="filterProdukSembako" class="form-control border-start-0 shadow-none" placeholder="Filter nama barang sembako (misal: Beras, Telur, Minyak, Bawang)...">
                    </div>

                    <div id="loadingSembako" class="text-center py-4">
                        <div class="spinner-border text-success mb-2" role="status"></div>
                        <p class="text-muted small mb-0">Memuat daftar harga dari Toko Sembako...</p>
                    </div>

                    <div id="errorSembako" class="alert alert-warning d-none small mb-0"></div>

                    <div id="tabelSembakoWrapper" class="table-responsive d-none">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th class="text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyHargaSembako"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-rr py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div>
                <strong class="text-dark">RacikRasa</strong> &copy; <?= date('Y') ?> — Inspirasi Resep Harian &amp; Belanja Cerdas.
            </div>
            <div>
                Terintegrasi dengan REST API Resep Makanan &amp; Toko Sembako
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let daftarProdukSembako = [];
        let sembakoLoaded = false;

        function renderTabelSembako(keyword = '') {
            const tbody = document.getElementById('tbodyHargaSembako');
            const kw = keyword.toLowerCase().trim();

            const filtered = daftarProdukSembako.filter(item => {
                const nama = String(item.name || item.nama_produk || '').toLowerCase();
                return !kw || nama.includes(kw);
            });

            if (filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="2" class="text-center text-muted py-4 small">Produk sembako tidak ditemukan.</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map(item => {
                const nama = item.name || item.nama_produk || '-';
                const harga = Number(item.price ?? item.harga ?? 0);
                const satuan = item.unit || item.satuan ? `<small class="text-muted d-block">${item.unit || item.satuan}</small>` : '';

                return `
                    <tr>
                        <td>
                            <span class="fw-semibold text-dark">${nama}</span>
                            ${satuan}
                        </td>
                        <td class="text-end fw-bold text-success text-nowrap">
                            Rp${harga.toLocaleString('id-ID')}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        document.getElementById('btnBukaHargaSembako')?.addEventListener('click', async function() {
            if (sembakoLoaded) return;

            const loading = document.getElementById('loadingSembako');
            const errBox = document.getElementById('errorSembako');
            const wrapper = document.getElementById('tabelSembakoWrapper');

            loading.classList.remove('d-none');
            errBox.classList.add('d-none');
            wrapper.classList.add('d-none');

            try {
                const res = await fetch('/sembako/harga');
                const json = await res.json();

                if (json.status === 'success' && Array.isArray(json.data)) {
                    daftarProdukSembako = json.data;
                    sembakoLoaded = true;
                    renderTabelSembako();
                    wrapper.classList.remove('d-none');
                } else {
                    errBox.textContent = json.message || 'Data harga sembako sedang tidak tersedia.';
                    errBox.classList.remove('d-none');
                }
            } catch (err) {
                errBox.textContent = 'Gagal terhubung ke layanan Toko Sembako.';
                errBox.classList.remove('d-none');
            } finally {
                loading.classList.add('d-none');
            }
        });

        document.getElementById('filterProdukSembako')?.addEventListener('input', function() {
            renderTabelSembako(this.value);
        });

        let likedIds = JSON.parse(localStorage.getItem('racikrasa_liked') || '[]');
        let modeFavorit = false;

        function updateCounterFavorit() {
            const counter = document.getElementById('countFavorit');
            if (counter) counter.textContent = likedIds.length;
        }

        function terapkanFilter() {
            const cards = document.querySelectorAll('[data-resep-id]');
            const emptyFav = document.getElementById('emptyFavorit');
            let tampil = 0;

            cards.forEach(card => {
                const id = String(card.dataset.resepId);
                const cocok = !modeFavorit || likedIds.includes(id);
                card.classList.toggle('d-none', !cocok);
                if (cocok) tampil++;
            });

            if (emptyFav) {
                emptyFav.classList.toggle('d-none', !(modeFavorit && tampil === 0));
            }
        }

        updateCounterFavorit();

        document.querySelectorAll('.btn-suka').forEach(btn => {
            const id = String(btn.dataset.id);
            const icon = btn.querySelector('i');

            if (likedIds.includes(id)) {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
            }

            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isLiked = likedIds.includes(id);
                const action = isLiked ? 'unlike' : 'like';

                btn.disabled = true;
                try {
                    const formData = new URLSearchParams();
                    formData.append('action', action);

                    const res = await fetch(`/resep/${id}/suka`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData.toString()
                    });
                    const json = await res.json();

                    if (json.status === 'success') {
                        btn.querySelector('.jumlah-suka').textContent = json.jumlah_suka;

                        if (json.liked) {
                            icon.classList.replace('bi-heart', 'bi-heart-fill');
                            if (!likedIds.includes(id)) likedIds.push(id);
                        } else {
                            icon.classList.replace('bi-heart-fill', 'bi-heart');
                            likedIds = likedIds.filter(item => item !== id);
                        }
                        localStorage.setItem('racikrasa_liked', JSON.stringify(likedIds));
                        updateCounterFavorit();
                        if (modeFavorit) terapkanFilter();
                    }
                } catch (err) {
                    console.error('Gagal mengubah status suka:', err);
                } finally {
                    btn.disabled = false;
                }
            });
        });

        const btnSemua = document.getElementById('filterSemua');
        const btnFavTab = document.getElementById('filterFavorit');

        btnSemua?.addEventListener('click', function() {
            modeFavorit = false;
            btnSemua.classList.replace('btn-outline-success', 'btn-success');
            btnFavTab.classList.replace('btn-success', 'btn-outline-success');
            terapkanFilter();
        });

        btnFavTab?.addEventListener('click', function() {
            modeFavorit = true;
            btnFavTab.classList.replace('btn-outline-success', 'btn-success');
            btnSemua.classList.replace('btn-success', 'btn-outline-success');
            terapkanFilter();
        });

        document.getElementById('btnKembaliSemua')?.addEventListener('click', function() {
            btnSemua?.click();
        });
    </script>
</body>

</html>