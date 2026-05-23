<?php
require_once __DIR__ . '/../config/functions.php';
adminGuard();
if (isset($_GET['action']) && isset($_GET['id'])) {
    $forumId = (int)$_GET['id'];
    if ($_GET['action'] === 'approve') {
        execute('UPDATE forums SET status = ? WHERE id = ?', ['approved', $forumId]);
    } elseif ($_GET['action'] === 'reject') {
        execute('UPDATE forums SET status = ? WHERE id = ?', ['rejected', $forumId]);
    }
    redirect(BASE_URL . '/admin/dashboard.php');
}
$totalUsers = fetchOne('SELECT COUNT(*) AS total FROM users')['total'] ?? 0;
$totalCategories = fetchOne('SELECT COUNT(*) AS total FROM categories')['total'] ?? 0;
$totalForums = fetchOne('SELECT COUNT(*) AS total FROM forums')['total'] ?? 0;
$totalComments = fetchOne('SELECT COUNT(*) AS total FROM comments')['total'] ?? 0;
$pendingForums = fetchAll('SELECT f.*, c.nama_kategori, u.username FROM forums f LEFT JOIN categories c ON f.category_id = c.id LEFT JOIN users u ON f.user_id = u.id WHERE f.status = ? ORDER BY f.created_at DESC LIMIT 6', ['pending']);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-glass sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/admin/dashboard.php">Admin Semarang Explore</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/manage.php">Kelola</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container py-5">
        <div class="row g-4">
            <div class="col-12">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h3>Selamat datang, <?= escape(admin()['username']) ?></h3>
                        <p class="text-secondary">Kelola forum, kategori, pengguna, dan komentar dari panel admin.</p>
                    </div>
                    <a href="<?= BASE_URL ?>/admin/manage.php" class="btn btn-primary">Buka Panel Kelola</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-glass p-4">
                    <h5 class="mb-2">Pengguna</h5>
                    <p class="display-6 mb-0"><?= escape($totalUsers) ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-glass p-4">
                    <h5 class="mb-2">Kategori</h5>
                    <p class="display-6 mb-0"><?= escape($totalCategories) ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-glass p-4">
                    <h5 class="mb-2">Forum</h5>
                    <p class="display-6 mb-0"><?= escape($totalForums) ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-glass p-4">
                    <h5 class="mb-2">Komentar</h5>
                    <p class="display-6 mb-0"><?= escape($totalComments) ?></p>
                </div>
            </div>
            <div class="col-12">
                <div class="card card-glass p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5>Forum Pending</h5>
                        <a href="<?= BASE_URL ?>/admin/manage.php?tab=forums" class="text-secondary">Lihat Semua</a>
                    </div>
                    <?php if (empty($pendingForums)) : ?>
                        <div class="text-secondary">Tidak ada forum yang menunggu persetujuan.</div>
                    <?php endif; ?>
                    <div class="list-group">
                        <?php foreach ($pendingForums as $forum) : ?>
                            <div class="list-group-item bg-transparent border-secondary mb-2 rounded-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                                    <div>
                                        <h6 class="mb-1 text-white"><?= escape($forum['title']) ?></h6>
                                        <p class="text-secondary small mb-1">Kategori <?= escape($forum['nama_kategori']) ?> · oleh <?= escape($forum['username'] ?: 'Pengguna') ?></p>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= BASE_URL ?>/admin/dashboard.php?action=approve&id=<?= $forum['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                        <a href="<?= BASE_URL ?>/admin/dashboard.php?action=reject&id=<?= $forum['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>