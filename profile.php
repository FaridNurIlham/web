<?php
require_once __DIR__ . '/config/functions.php';
authGuard();
$user = user();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $email === '') {
        $message = 'Username dan email tidak boleh kosong.';
    } else {
        $updateFields = [];
        $params = [];
        if (!empty($password)) {
            $updateFields[] = 'password = ?';
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }
        $profileImage = null;
        if (!empty($_FILES['foto']['name'])) {
            $result = saveUploadedFile($_FILES['foto'], 'profil');
            if (!$result['status']) {
                $message = $result['error'];
            } else {
                $profileImage = $result['name'];
                $updateFields[] = 'foto = ?';
                $params[] = $profileImage;
            }
        }
        if ($message === '') {
            $updateFields[] = 'username = ?';
            $updateFields[] = 'email = ?';
            $params[] = $username;
            $params[] = $email;
            $params[] = $user['id'];
            execute('UPDATE users SET ' . implode(', ', $updateFields) . ' WHERE id = ?', $params);
            $_SESSION['user'] = fetchOne('SELECT * FROM users WHERE id = ?', [$user['id']]);
            $user = user();
            $message = 'Profil berhasil diperbarui.';
        }
    }
}
$totalSaved = fetchOne('SELECT COUNT(*) AS total FROM saved_forums WHERE user_id = ?', [$user['id']])['total'] ?? 0;
$totalForums = fetchOne('SELECT COUNT(*) AS total FROM forums WHERE user_id = ?', [$user['id']])['total'] ?? 0;
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-4">
                <div class="card card-glass p-4 text-center">
                    <?php if (!empty($user['foto'])) : ?>
                        <img src="<?= BASE_URL ?>/gambar/profil/<?= escape($user['foto']) ?>" class="profile-avatar mb-3" alt="Foto Profil">
                    <?php else : ?>
                        <div class="avatar-placeholder profile-avatar mb-3"><?= strtoupper($user['username'][0] ?? 'T') ?></div>
                    <?php endif; ?>
                    <h4 class="text-white mb-1"><?= escape($user['username']) ?></h4>
                    <p class="text-secondary mb-3"><?= escape($user['email']) ?></p>
                    <div class="d-flex justify-content-center gap-3 text-secondary">
                        <div>
                            <h6 class="mb-1 text-white"><?= escape($totalForums) ?></h6>
                            <small>Forum</small>
                        </div>
                        <div>
                            <h6 class="mb-1 text-white"><?= escape($totalSaved) ?></h6>
                            <small>Disimpan</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card card-glass p-4">
                    <h4 class="mb-3">Edit Profil</h4>
                    <?php if ($message) : ?>
                        <div class="alert alert-success"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>/profile.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= escape($user['username']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= escape($user['email']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="password" placeholder="Biarkan kosong jika tidak ingin mengganti">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Profil</label>
                            <input class="form-control" type="file" name="foto" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <button class="btn btn-primary">Simpan Perubahan</button>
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