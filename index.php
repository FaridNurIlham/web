<?php
require_once __DIR__ . '/config/functions.php';
$categories = getCategories();
$recent = getRecentForums(6);
$popular = getPopularForums(6);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semarang Explore - Wisata & Kuliner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main class="pb-5">
        <section class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-success mb-3">Forum Wisata & Kuliner</span>
                    <h1 class="display-5 fw-bold">Temukan Destinasi & Kuliner Favoritmu di Satu Tempat</h1>
                    <p class="lead text-secondary">Semarang Explor hadir untuk menghubungkan komunitas travel dan kuliner dengan rekomendasi, ulasan, serta cerita inspiratif.</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= BASE_URL ?>/forum.php" class="btn btn-primary btn-lg">Jelajahi Forum</a>
                        <a href="<?= BASE_URL ?>/submit.php" class="btn btn-outline-light btn-lg">Buat Topik Baru</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <div class="hero-figure rounded-4 shadow-lg position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=1080&q=80" class="w-100 h-100 img-cover" alt="Forum Wisata">
                    </div>
                </div>
            </div>
        </section>

        <section class="container py-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="h4 section-title">Kategori Populer</h2>
                    <p class="text-secondary">Pilih topik perjalanan dan kuliner yang ingin kamu jelajahi.</p>
                </div>
                <a href="<?= BASE_URL ?>/forum.php" class="text-decoration-none text-secondary">Lihat Semua <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                <?php foreach ($categories as $category) : ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-glass p-3 h-100 border-0">
                            <div class="mb-3">
                                <span class="badge bg-white text-dark">#<?= escape($category['nama_kategori']) ?></span>
                            </div>
                            <p class="mb-0 text-secondary">Forum terbaru dan rekomendasi di kategori ini.</p>
                            <a href="<?= BASE_URL ?>/forum.php?category=<?= $category['id'] ?>" class="stretched-link"></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="container py-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="h4 section-title">Forum Populer</h2>
                    <p class="text-secondary">Topik yang paling banyak disukai komunitas.</p>
                </div>
                <a href="<?= BASE_URL ?>/forum.php" class="text-decoration-none text-secondary">Selengkapnya <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <?php if (empty($popular)) : ?>
                    <div class="col-12">
                        <div class="card card-glass p-4 text-center">Belum ada forum populer. Ayo buat topik baru!</div>
                    </div>
                <?php endif; ?>
                <?php foreach ($popular as $forum) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-glass overflow-hidden h-100">
                            <img src="<?= !empty($forum['thumbnail']) ? BASE_URL . '/gambar/thumbnail/' . escape($forum['thumbnail']) : 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=800&q=80' ?>" class="img-cover" alt="<?= escape($forum['title']) ?>">
                            <div class="card-body">
                                <span class="badge bg-success mb-2"><?= escape($forum['nama_kategori']) ?></span>
                                <h5 class="card-title"><a class="text-white text-decoration-none" href="<?= BASE_URL ?>/detail.php?id=<?= $forum['id'] ?>"><?= escape($forum['title']) ?></a></h5>
                                <p class="text-secondary small mb-2">Oleh <?= escape($forum['username'] ?: 'Admin') ?> · <?= formatDate($forum['created_at']) ?></p>
                                <div class="d-flex justify-content-between align-items-center text-secondary small">
                                    <span><i class="fas fa-heart text-danger me-1"></i> <?= escape($forum['likes']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="container py-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="h4 section-title">Forum Terbaru</h2>
                    <p class="text-secondary">Update diskusi wisata dan kuliner terbaru.</p>
                </div>
                <a href="<?= BASE_URL ?>/forum.php" class="text-decoration-none text-secondary">Lihat Semua <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <?php if (empty($recent)) : ?>
                    <div class="col-12">
                        <div class="card card-glass p-4 text-center">Belum ada forum terbaru.</div>
                    </div>
                <?php endif; ?>
                <?php foreach ($recent as $forum) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-glass h-100 border-0">
                            <div class="ratio ratio-16x9 overflow-hidden rounded-top">
                                <img src="<?= !empty($forum['thumbnail']) ? BASE_URL . '/gambar/thumbnail/' . escape($forum['thumbnail']) : 'https://images.unsplash.com/photo-1516637090014-cb1ab78511f5?auto=format&fit=crop&w=800&q=80' ?>" class="img-cover w-100" alt="<?= escape($forum['title']) ?>">
                            </div>
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?= escape($forum['nama_kategori']) ?></span>
                                <h5 class="card-title"><a class="text-white text-decoration-none" href="<?= BASE_URL ?>/detail.php?id=<?= $forum['id'] ?>"><?= escape($forum['title']) ?></a></h5>
                                <p class="text-secondary small mb-3">Oleh <?= escape($forum['username'] ?: 'Admin') ?></p>
                                <a href="<?= BASE_URL ?>/detail.php?id=<?= $forum['id'] ?>" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= BASE_URL ?>/assets/script.js"></script>
</body>

</html>