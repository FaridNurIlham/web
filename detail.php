<?php
require_once __DIR__ . '/config/functions.php';
$forumId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$forumId) {
    redirect(BASE_URL . '/forum.php');
}
$forum = fetchOne('SELECT f.*, u.username AS user_name, a.username AS admin_name, c.nama_kategori FROM forums f LEFT JOIN users u ON f.user_id = u.id LEFT JOIN admins a ON f.admin_id = a.id LEFT JOIN categories c ON f.category_id = c.id WHERE f.id = ? AND f.status = ?', [$forumId, 'approved']);
if (!$forum) {
    redirect(BASE_URL . '/forum.php');
}
$images = getForumImages($forumId);
$comments = getComments($forumId);
$isSaved = isUser() ? hasSaved($forumId, user()['id']) : false;
$likeCount = countLikes($forumId);
$related = fetchAll('SELECT f.id, f.title, f.thumbnail, c.nama_kategori FROM forums f LEFT JOIN categories c ON f.category_id = c.id WHERE f.category_id = ? AND f.id != ? AND f.status = ? ORDER BY f.created_at DESC LIMIT 3', [$forum['category_id'], $forumId, 'approved']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!isUser()) {
        echo json_encode(['success' => false, 'message' => 'Silakan masuk untuk melakukan aksi ini']);
        exit;
    }
    $action = $_POST['action'];
    if ($action === 'like') {
        $userId = user()['id'];
        if (hasLiked($forumId, $userId)) {
            execute('DELETE FROM forum_likes WHERE forum_id = ? AND user_id = ?', [$forumId, $userId]);
            $status = 'unliked';
        } else {
            execute('INSERT INTO forum_likes (forum_id, user_id, created_at) VALUES (?, ?, NOW())', [$forumId, $userId]);
            $status = 'liked';
        }
        $likes = countLikes($forumId);
        echo json_encode(['success' => true, 'message' => $status === 'liked' ? 'Forum disukai' : 'Suka dibatalkan', 'status' => $status, 'likes' => $likes]);
        exit;
    }
    if ($action === 'save') {
        $userId = user()['id'];
        if (hasSaved($forumId, $userId)) {
            execute('DELETE FROM saved_forums WHERE forum_id = ? AND user_id = ?', [$forumId, $userId]);
            $status = 'unsaved';
        } else {
            execute('INSERT INTO saved_forums (user_id, forum_id, created_at) VALUES (?, ?, NOW())', [$userId, $forumId]);
            $status = 'saved';
        }
        echo json_encode(['success' => true, 'message' => $status === 'saved' ? 'Forum disimpan' : 'Simpan dibatalkan', 'status' => $status]);
        exit;
    }
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_text'])) {
    if (!isUser() && !isAdmin()) {
        redirect(BASE_URL . '/auth/login.php');
    }
    $commentText = trim($_POST['comment_text']);
    if ($commentText === '') {
        $message = 'Komentar tidak boleh kosong.';
    } else {
        $commentImage = null;
        if (!empty($_FILES['comment_image']['name'])) {
            $result = saveUploadedFile($_FILES['comment_image'], 'komentar');
            if (!$result['status']) {
                $message = $result['error'];
            } else {
                $commentImage = $result['name'];
            }
        }
        if ($message === '') {
            $userId = isUser() ? user()['id'] : null;
            $adminId = isAdmin() ? admin()['id'] : null;
            execute('INSERT INTO comments (forum_id, user_id, admin_id, comment, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())', [$forumId, $userId, $adminId, $commentText, $commentImage]);
            redirect(BASE_URL . '/detail.php?id=' . $forumId);
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($forum['title']) ?> - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-8">
                <div class="card card-glass border-0 overflow-hidden mb-4">
                    <img src="<?= !empty($forum['thumbnail']) ? BASE_URL . '/gambar/thumbnail/' . escape($forum['thumbnail']) : 'https://images.unsplash.com/photo-1508138221679-760a23a2285b?auto=format&fit=crop&w=1200&q=80' ?>" class="img-cover w-100" alt="<?= escape($forum['title']) ?>">
                    <div class="card-body">
                        <span class="badge bg-success mb-3"><?= escape($forum['nama_kategori']) ?></span>
                        <h1 class="h3 text-white mb-3"><?= escape($forum['title']) ?></h1>
                        <div class="d-flex flex-wrap gap-3 text-secondary mb-4">
                            <span><i class="fas fa-user me-2"></i><?= escape($forum['user_name'] ?: $forum['admin_name'] ?: 'Pengguna') ?></span>
                            <span><i class="fas fa-calendar-alt me-2"></i><?= formatDate($forum['created_at']) ?></span>
                            <span><i class="fas fa-heart text-danger me-2"></i><span id="likeCount"><?= escape($likeCount) ?></span> suka</span>
                        </div>
                        <p class="text-secondary"><?= nl2br(escape($forum['content'])) ?></p>
                    </div>
                </div>
                <?php if (!empty($images)) : ?>
                    <div class="row g-3 mb-4">
                        <?php foreach ($images as $image) : ?>
                            <div class="col-md-4">
                                <div class="card card-glass border-0 overflow-hidden">
                                    <img src="<?= BASE_URL ?>/gambar/forum/<?= escape($image['image']) ?>" class="img-cover w-100" alt="Galeri Forum">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="d-flex gap-2 flex-wrap mb-4">
                    <?php if (isUser()) : ?>
                        <button class="btn btn-outline-light btn-like" data-action="like" data-id="<?= $forumId ?>"><?= hasLiked($forumId, user()['id']) ? 'Disukai' : 'Suka' ?></button>
                        <button class="btn btn-outline-light btn-save" data-action="save" data-id="<?= $forumId ?>"><?= $isSaved ? 'Tersimpan' : 'Simpan' ?></button>
                    <?php else : ?>
                        <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-outline-light">Masuk untuk Like/Save</a>
                    <?php endif; ?>
                </div>
                <div class="card card-glass p-4 mb-4">
                    <h5>Komentar</h5>
                    <?php if ($message) : ?>
                        <div class="alert alert-danger mb-3"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <?php if (isUser() || isAdmin()) : ?>
                        <form action="<?= BASE_URL ?>/detail.php?id=<?= $forumId ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Tulis Komentar</label>
                                <textarea class="form-control" name="comment_text" rows="3" placeholder="Berikan komentar yang informatif..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Unggah Gambar (opsional)</label>
                                <input class="form-control" type="file" name="comment_image" accept="image/png, image/jpeg, image/webp">
                            </div>
                            <button class="btn btn-primary">Kirim Komentar</button>
                        </form>
                    <?php else : ?>
                        <div class="text-secondary">Silakan <a href="<?= BASE_URL ?>/auth/login.php">masuk</a> untuk menulis komentar.</div>
                    <?php endif; ?>
                </div>
                <?php if (empty($comments)) : ?>
                    <div class="card card-glass p-4 text-center">Belum ada komentar. Jadilah yang pertama berdiskusi!</div>
                <?php endif; ?>
                <?php foreach ($comments as $comment) : ?>
                    <div class="card comment-card p-3 mb-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-placeholder me-3"><?= strtoupper($comment['user_name'][0] ?? $comment['admin_name'][0] ?? 'T') ?></div>
                            <div>
                                <h6 class="mb-0 text-white"><?= escape($comment['user_name'] ?: $comment['admin_name'] ?: 'Anonim') ?></h6>
                                <small class="text-secondary"><?= formatDate($comment['created_at']) ?></small>
                            </div>
                        </div>
                        <p class="text-secondary mb-2"><?= nl2br(escape($comment['comment'])) ?></p>
                        <?php if (!empty($comment['image'])) : ?>
                            <div class="ratio ratio-16x9 overflow-hidden rounded-3">
                                <img src="<?= BASE_URL ?>/gambar/komentar/<?= escape($comment['image']) ?>" class="img-cover w-100" alt="Gambar Komentar">
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-4">
                <div class="card card-glass p-4 mb-4">
                    <h5>Detail Forum</h5>
                    <p class="text-secondary small mb-2"><strong>Kategori:</strong> <?= escape($forum['nama_kategori']) ?></p>
                    <p class="text-secondary small mb-2"><strong>Status:</strong> <?= escape($forum['status']) ?></p>
                    <p class="text-secondary small"><strong>Oleh:</strong> <?= escape($forum['user_name'] ?: $forum['admin_name'] ?: 'Pengguna') ?></p>
                </div>
                <div class="card card-glass p-4">
                    <h5>Forum Terkait</h5>
                    <?php if (empty($related)) : ?>
                        <p class="text-secondary">Tidak ada forum terkait.</p>
                    <?php endif; ?>
                    <?php foreach ($related as $item) : ?>
                        <div class="mb-3">
                            <a class="text-white text-decoration-none" href="<?= BASE_URL ?>/detail.php?id=<?= $item['id'] ?>">
                                <strong><?= escape($item['title']) ?></strong>
                            </a>
                            <p class="text-secondary small mb-0"><?= escape($item['nama_kategori']) ?></p>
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