<?php
require_once __DIR__ . '/config/functions.php';
authGuard();
$categories = getCategories();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    if ($title === '' || $content === '' || $categoryId === 0) {
        $message = 'Semua bidang wajib diisi.';
    } else {
        $thumbnailResult = saveUploadedFile($_FILES['thumbnail'], 'thumbnail');
        if (!$thumbnailResult['status']) {
            $message = $thumbnailResult['error'];
        } else {
            $thumbnail = $thumbnailResult['name'];
            $insert = execute('INSERT INTO forums (title, content, image, category_id, user_id, admin_id, thumbnail, status, created_at) VALUES (?, ?, ?, ?, ?, NULL, ?, ?, NOW())', [$title, $content, null, $categoryId, user()['id'], $thumbnail, 'pending']);
            if ($insert) {
                $forumId = db()->insert_id;
                if (!empty($_FILES['images']['name'][0])) {
                    $imagesResult = uploadMultipleImages($_FILES['images'], 'forum');
                    if ($imagesResult['status']) {
                        foreach ($imagesResult['files'] as $filename) {
                            execute('INSERT INTO forum_images (forum_id, image, created_at) VALUES (?, ?, NOW())', [$forumId, $filename]);
                        }
                    }
                }
                redirect(BASE_URL . '/submit.php?success=1');
            } else {
                $message = 'Gagal menyimpan forum. Silakan coba lagi.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submit Forum - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-glass p-4">
                    <h3 class="mb-3">Buat Forum Baru</h3>
                    <?php if (!empty($_GET['success'])) : ?>
                        <div class="alert alert-success">Forum berhasil dikirim dan menunggu persetujuan admin.</div>
                    <?php endif; ?>
                    <?php if ($message) : ?>
                        <div class="alert alert-danger"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>/submit.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Judul Forum</label>
                            <input type="text" class="form-control" name="title" value="<?= escape($_POST['title'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" name="category_id">
                                <option value="">Pilih kategori</option>
                                <?php foreach ($categories as $category) : ?>
                                    <option value="<?= $category['id'] ?>" <?= isset($_POST['category_id']) && $_POST['category_id'] == $category['id'] ? 'selected' : '' ?>><?= escape($category['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi Forum</label>
                            <textarea class="form-control" name="content" rows="6"><?= escape($_POST['content'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Thumbnail</label>
                            <input class="form-control" type="file" name="thumbnail" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Unggah Banyak Gambar</label>
                            <input class="form-control" type="file" name="images[]" accept="image/png, image/jpeg, image/webp" multiple>
                        </div>
                        <button class="btn btn-primary">Kirim Forum</button>
                    </form>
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