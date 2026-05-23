<?php
require_once __DIR__ . '/config/functions.php';
$search = trim($_GET['search'] ?? '');
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$categories = getCategories();
$where = 'f.status = ?';
$params = ['approved'];
if ($categoryId) {
    $where .= ' AND f.category_id = ?';
    $params[] = $categoryId;
}
if ($search) {
    $where .= ' AND (f.title LIKE ? OR f.content LIKE ?)';
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}
$forums = fetchAll("SELECT f.*, u.username, c.nama_kategori, COALESCE(likes.count, 0) AS likes FROM forums f LEFT JOIN users u ON f.user_id = u.id LEFT JOIN categories c ON f.category_id = c.id LEFT JOIN (SELECT forum_id, COUNT(*) count FROM forum_likes GROUP BY forum_id) likes ON likes.forum_id = f.id WHERE $where ORDER BY f.created_at DESC", $params);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forum - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-8">
                <div class="card card-glass p-4 mb-4">
                    <h2 class="h4">Forum</h2>
                    <p class="text-secondary">Temukan diskusi wisata dan kuliner teranyar.</p>
                </div>
                <?php if (empty($forums)) : ?>
                    <div class="card card-glass p-4 text-center">Forum tidak ditemukan. Coba kata kunci lain atau pilih kategori.</div>
                <?php endif; ?>
                <div class="row g-4">
                    <?php foreach ($forums as $forum) : ?>
                        <div class="col-12">
                            <div class="card card-glass border-0 overflow-hidden">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="<?= !empty($forum['thumbnail']) ? BASE_URL . '/gambar/thumbnail/' . escape($forum['thumbnail']) : 'https://images.unsplash.com/photo-1526481280691-3bfa7568baf0?auto=format&fit=crop&w=800&q=80' ?>" class="img-cover w-100 h-100" alt="<?= escape($forum['title']) ?>">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <span class="badge bg-primary mb-2"><?= escape($forum['nama_kategori']) ?></span>
                                            <h5 class="card-title"><a class="text-white text-decoration-none" href="<?= BASE_URL ?>/detail.php?id=<?= $forum['id'] ?>"><?= escape($forum['title']) ?></a></h5>
                                            <p class="text-secondary small mb-2">Oleh <?= escape($forum['username'] ?: 'Admin') ?> · <?= formatDate($forum['created_at']) ?></p>
                                            <p class="text-secondary mb-3 text-truncate" style="max-width: 100%;"><?= escape(substr($forum['content'], 0, 140)) ?>...</p>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-secondary small"><i class="fas fa-heart text-danger me-1"></i><?= escape($forum['likes']) ?> suka</div>
                                                <a href="<?= BASE_URL ?>/detail.php?id=<?= $forum['id'] ?>" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-glass p-4 mb-4">
                    <h5>Kategori</h5>
                    <ul class="list-group list-group-flush mt-3">
                        <li class="list-group-item bg-transparent border-top-0 border-secondary"><a class="text-white text-decoration-none" href="<?= BASE_URL ?>/forum.php">Semua Kategori</a></li>
                        <?php foreach ($categories as $category) : ?>
                            <li class="list-group-item bg-transparent border-secondary"><a class="text-white text-decoration-none" href="<?= BASE_URL ?>/forum.php?category=<?= $category['id'] ?>"><?= escape($category['nama_kategori']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="card card-glass p-4">
                    <h5>Tips Membuat Forum</h5>
                    <p class="text-secondary small mb-0">Buat judul yang jelas, tambahkan kategori yang sesuai, dan lengkapi dengan thumbnail menarik.</p>
                </div>
            </div>
        </div>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= BASE_URL ?>/assets/script.js"></script>
</body>

</html>