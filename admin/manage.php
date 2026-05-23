<?php
require_once __DIR__ . '/../config/functions.php';
adminGuard();
$tabOptions = ['forums', 'categories', 'users', 'comments'];
$tab = $_GET['tab'] ?? 'forums';
if (!in_array($tab, $tabOptions)) {
    $tab = 'forums';
}
$message = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] === 'approve') {
        execute('UPDATE forums SET status = ? WHERE id = ?', ['approved', $id]);
        redirect(BASE_URL . '/admin/manage.php?tab=forums');
    }
    if ($_GET['action'] === 'reject') {
        execute('UPDATE forums SET status = ? WHERE id = ?', ['rejected', $id]);
        redirect(BASE_URL . '/admin/manage.php?tab=forums');
    }
    if ($_GET['action'] === 'delete_forum') {
        execute('DELETE FROM forums WHERE id = ?', [$id]);
        execute('DELETE FROM forum_images WHERE forum_id = ?', [$id]);
        execute('DELETE FROM forum_likes WHERE forum_id = ?', [$id]);
        execute('DELETE FROM comments WHERE forum_id = ?', [$id]);
        execute('DELETE FROM saved_forums WHERE forum_id = ?', [$id]);
        redirect(BASE_URL . '/admin/manage.php?tab=forums');
    }
    if ($_GET['action'] === 'delete_user') {
        execute('DELETE FROM users WHERE id = ?', [$id]);
        redirect(BASE_URL . '/admin/manage.php?tab=users');
    }
    if ($_GET['action'] === 'delete_comment') {
        execute('DELETE FROM comments WHERE id = ?', [$id]);
        redirect(BASE_URL . '/admin/manage.php?tab=comments');
    }
    if ($_GET['action'] === 'delete_category') {
        execute('DELETE FROM categories WHERE id = ?', [$id]);
        redirect(BASE_URL . '/admin/manage.php?tab=categories');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['task'] === 'create_category') {
        $name = trim($_POST['nama_kategori'] ?? '');
        if ($name === '') {
            $message = 'Nama kategori tidak boleh kosong.';
        } else {
            execute('INSERT INTO categories (nama_kategori) VALUES (?)', [$name]);
            redirect(BASE_URL . '/admin/manage.php?tab=categories');
        }
    }
    if ($_POST['task'] === 'create_forum') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        if ($title === '' || $content === '' || $categoryId === 0) {
            $message = 'Isi forum, judul, dan kategori wajib diisi.';
        } else {
            $thumbnailResult = saveUploadedFile($_FILES['thumbnail'], 'thumbnail');
            if (!$thumbnailResult['status']) {
                $message = $thumbnailResult['error'];
            } else {
                $thumbnail = $thumbnailResult['name'];
                execute('INSERT INTO forums (title, content, image, category_id, user_id, admin_id, thumbnail, status, created_at) VALUES (?, ?, NULL, ?, NULL, ?, ?, ?, NOW())', [$title, $content, $categoryId, admin()['id'], $thumbnail, 'approved']);
                $forumId = db()->insert_id;
                if (!empty($_FILES['images']['name'][0])) {
                    $imagesResult = uploadMultipleImages($_FILES['images'], 'forum');
                    if ($imagesResult['status']) {
                        foreach ($imagesResult['files'] as $filename) {
                            execute('INSERT INTO forum_images (forum_id, image, created_at) VALUES (?, ?, NOW())', [$forumId, $filename]);
                        }
                    }
                }
                redirect(BASE_URL . '/admin/manage.php?tab=forums');
            }
        }
    }
    if ($_POST['task'] === 'edit_forum' && isset($_POST['forum_id'])) {
        $forumId = (int)$_POST['forum_id'];
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $status = $_POST['status'] === 'approved' ? 'approved' : 'pending';
        if ($title === '' || $content === '' || $categoryId === 0) {
            $message = 'Semua field harus diisi.';
        } else {
            $fields = ['title = ?', 'content = ?', 'category_id = ?', 'status = ?'];
            $params = [$title, $content, $categoryId, $status];
            if (!empty($_FILES['thumbnail']['name'])) {
                $thumbnailResult = saveUploadedFile($_FILES['thumbnail'], 'thumbnail');
                if (!$thumbnailResult['status']) {
                    $message = $thumbnailResult['error'];
                } else {
                    $fields[] = 'thumbnail = ?';
                    $params[] = $thumbnailResult['name'];
                }
            }
            if ($message === '') {
                $params[] = $forumId;
                execute('UPDATE forums SET ' . implode(', ', $fields) . ' WHERE id = ?', $params);
                if (!empty($_FILES['images']['name'][0])) {
                    $imagesResult = uploadMultipleImages($_FILES['images'], 'forum');
                    if ($imagesResult['status']) {
                        foreach ($imagesResult['files'] as $filename) {
                            execute('INSERT INTO forum_images (forum_id, image, created_at) VALUES (?, ?, NOW())', [$forumId, $filename]);
                        }
                    }
                }
                redirect(BASE_URL . '/admin/manage.php?tab=forums');
            }
        }
    }
}

$categories = getCategories();
$forums = fetchAll('SELECT f.*, c.nama_kategori, COALESCE(u.username, a.username) AS author FROM forums f LEFT JOIN categories c ON f.category_id = c.id LEFT JOIN users u ON f.user_id = u.id LEFT JOIN admins a ON f.admin_id = a.id ORDER BY f.created_at DESC');
$users = fetchAll('SELECT * FROM users ORDER BY created_at DESC');
$comments = fetchAll('SELECT c.*, f.title AS forum_title, COALESCE(u.username, a.username) AS author FROM comments c LEFT JOIN forums f ON c.forum_id = f.id LEFT JOIN users u ON c.user_id = u.id LEFT JOIN admins a ON c.admin_id = a.id ORDER BY c.created_at DESC');
$editingForum = null;
if (isset($_GET['edit_forum'])) {
    $editingForum = fetchOne('SELECT * FROM forums WHERE id = ?', [(int)$_GET['edit_forum']]);
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Admin - Semarang Explore</title>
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
                    <?php foreach ($tabOptions as $option) : ?>
                        <li class="nav-item"><a class="nav-link <?= $tab === $option ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/manage.php?tab=<?= $option ?>"><?= ucfirst($option) ?></a></li>
                    <?php endforeach; ?>
                    <li class="nav-item ms-3"><a class="nav-link text-danger" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container py-5">
        <?php if ($message) : ?>
            <div class="alert alert-danger"><?= escape($message) ?></div>
        <?php endif; ?>
        <?php if ($tab === 'forums') : ?>
            <div class="row gy-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3>Kelola Forum</h3>
                            <p class="text-secondary">Buat, edit, approve, atau hapus forum.</p>
                        </div>
                        <a href="<?= BASE_URL ?>/admin/manage.php?tab=forums" class="btn btn-outline-light">Segarkan</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-glass p-4">
                        <h5 class="mb-3"><?= $editingForum ? 'Edit Forum' : 'Tambah Forum Baru' ?></h5>
                        <form action="<?= BASE_URL ?>/admin/manage.php?tab=forums<?= $editingForum ? '&edit_forum=' . $editingForum['id'] : '' ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="task" value="<?= $editingForum ? 'edit_forum' : 'create_forum' ?>">
                            <?php if ($editingForum) : ?><input type="hidden" name="forum_id" value="<?= $editingForum['id'] ?>"><?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Judul Forum</label>
                                <input type="text" class="form-control" name="title" value="<?= escape($editingForum['title'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-control" name="category_id">
                                    <option value="">Pilih kategori</option>
                                    <?php foreach ($categories as $category) : ?>
                                        <option value="<?= $category['id'] ?>" <?= isset($editingForum['category_id']) && $editingForum['category_id'] == $category['id'] ? 'selected' : '' ?>><?= escape($category['nama_kategori']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Isi Forum</label>
                                <textarea class="form-control" name="content" rows="5"><?= escape($editingForum['content'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Thumbnail</label>
                                <input class="form-control" type="file" name="thumbnail" accept="image/png, image/jpeg, image/webp">
                            </div>
                            <?php if ($editingForum) : ?>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-control" name="status">
                                        <option value="approved" <?= $editingForum['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="pending" <?= $editingForum['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="rejected" <?= $editingForum['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Unggah Gambar Tambahan</label>
                                <input class="form-control" type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple>
                            </div>
                            <button class="btn btn-primary"><?= $editingForum ? 'Perbarui Forum' : 'Buat Forum' ?></button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-glass p-4">
                        <h5 class="mb-3">Daftar Forum</h5>
                        <div class="list-group">
                            <?php foreach ($forums as $forum) : ?>
                                <div class="list-group-item bg-transparent border-secondary mb-2 rounded-4">
                                    <div class="d-flex justify-content-between align-items-start gap-3 flex-column flex-sm-row">
                                        <div>
                                            <h6 class="mb-1 text-white"><?= escape($forum['title']) ?></h6>
                                            <p class="text-secondary small mb-1"><?= escape($forum['nama_kategori']) ?> · <?= escape($forum['author'] ?: 'Admin') ?></p>
                                            <span class="badge bg-<?= $forum['status'] === 'approved' ? 'success' : ($forum['status'] === 'pending' ? 'warning' : 'danger') ?> text-dark"><?= escape($forum['status']) ?></span>
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/admin/manage.php?tab=forums&edit_forum=<?= $forum['id'] ?>">Edit</a>
                                            <?php if ($forum['status'] !== 'approved') : ?>
                                                <a class="btn btn-sm btn-success" href="<?= BASE_URL ?>/admin/manage.php?tab=forums&action=approve&id=<?= $forum['id'] ?>">Approve</a>
                                            <?php endif; ?>
                                            <?php if ($forum['status'] !== 'rejected') : ?>
                                                <a class="btn btn-sm btn-warning" href="<?= BASE_URL ?>/admin/manage.php?tab=forums&action=reject&id=<?= $forum['id'] ?>">Reject</a>
                                            <?php endif; ?>
                                            <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/admin/manage.php?tab=forums&action=delete_forum&id=<?= $forum['id'] ?>" onclick="return confirm('Hapus forum ini?');">Hapus</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif ($tab === 'categories') : ?>
            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="card card-glass p-4">
                        <h5>Tambah Kategori</h5>
                        <form action="<?= BASE_URL ?>/admin/manage.php?tab=categories" method="post">
                            <input type="hidden" name="task" value="create_category">
                            <div class="mb-3">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text" class="form-control" name="nama_kategori">
                            </div>
                            <button class="btn btn-primary">Tambah</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card card-glass p-4">
                        <h5 class="mb-3">Daftar Kategori</h5>
                        <div class="list-group">
                            <?php foreach ($categories as $category) : ?>
                                <div class="list-group-item bg-transparent border-secondary d-flex justify-content-between align-items-center">
                                    <span><?= escape($category['nama_kategori']) ?></span>
                                    <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/admin/manage.php?tab=categories&action=delete_category&id=<?= $category['id'] ?>" onclick="return confirm('Hapus kategori ini?');">Hapus</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif ($tab === 'users') : ?>
            <div class="card card-glass p-4">
                <h5 class="mb-3">Kelola Pengguna</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $userItem) : ?>
                                <tr>
                                    <td><?= escape($userItem['username']) ?></td>
                                    <td><?= escape($userItem['email']) ?></td>
                                    <td><?= formatDate($userItem['created_at']) ?></td>
                                    <td><a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/admin/manage.php?tab=users&action=delete_user&id=<?= $userItem['id'] ?>" onclick="return confirm('Hapus pengguna ini?');">Hapus</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else : ?>
            <div class="card card-glass p-4">
                <h5 class="mb-3">Kelola Komentar</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Forum</th>
                                <th>Penulis</th>
                                <th>Komentar</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($comments as $comment) : ?>
                                <tr>
                                    <td><?= escape($comment['forum_title']) ?></td>
                                    <td><?= escape($comment['author'] ?: 'Anonim') ?></td>
                                    <td><?= escape(mb_strimwidth($comment['comment'], 0, 80, '...')) ?></td>
                                    <td><?= formatDate($comment['created_at']) ?></td>
                                    <td><a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/admin/manage.php?tab=comments&action=delete_comment&id=<?= $comment['id'] ?>" onclick="return confirm('Hapus komentar ini?');">Hapus</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>