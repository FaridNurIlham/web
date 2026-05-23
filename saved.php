<?php
require_once __DIR__ . '/config/functions.php';
authGuard();
$userId = user()['id'];
if (isset($_GET['remove'])) {
    $forumId = (int)$_GET['remove'];
    execute('DELETE FROM saved_forums WHERE user_id = ? AND forum_id = ?', [$userId, $forumId]);
    redirect(BASE_URL . '/saved.php');
}
$savedForums = fetchAll('SELECT f.*, c.nama_kategori, u.username FROM saved_forums s JOIN forums f ON s.forum_id = f.id LEFT JOIN categories c ON f.category_id = c.id LEFT JOIN users u ON f.user_id = u.id WHERE s.user_id = ? AND f.status = ? ORDER BY s.created_at DESC', [$userId, 'approved']);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saved Forum - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-12">
                <div class="card card-glass p-4 mb-4">
                    <h3 class="mb-2">Forum Disimpan</h3>
                    <p class="text-secondary">Akses kembali forum favoritmu kapan saja.</p>
                </div>
                <?php if (empty($savedForums)) : ?>
                    <div class="card card-glass p-4 text-center">Belum ada forum yang disimpan.</div>
                <?php endif; ?>
                <div class="row g-4">
                    <?php foreach ($savedForums as $forum) : ?>
                        <div class="col-md-6">
                            <div class="card card-glass h-100 overflow-hidden">
                                <img src="<?= !empty($forum['thumbnail']) ? BASE_URL . '/gambar/thumbnail/' . escape($forum['thumbnail']) : 'https://images.unsplash.com/photo-1526481280691-3bfa7568baf0?auto=format&fit=crop&w=800&q=80' ?>" class="img-cover w-100" alt="<?= escape($forum['title']) ?>">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2"><?= escape($forum['nama_kategori']) ?></span>
                                    <h5 class="card-title"><a class="text-white text-decoration-none" href="<?= BASE_URL ?>/detail.php?id=<?= $forum['id'] ?>"><?= escape($forum['title']) ?></a></h5>
                                    <p class="text-secondary small mb-3">Oleh <?= escape($forum['username'] ?: 'Admin') ?></p>
                                    <a href="<?= BASE_URL ?>/saved.php?remove=<?= $forum['id'] ?>" class="btn btn-sm btn-outline-light">Hapus Simpanan</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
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