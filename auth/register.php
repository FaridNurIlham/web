<?php
require_once __DIR__ . '/../config/functions.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $email === '' || $password === '') {
        $message = 'Lengkapi semua data terlebih dahulu.';
    } elseif (fetchOne('SELECT id FROM users WHERE email = ?', [$email])) {
        $message = 'Email sudah terdaftar.';
    } elseif (fetchOne('SELECT id FROM users WHERE username = ?', [$username])) {
        $message = 'Username sudah digunakan.';
    } else {
        $photo = null;
        if (!empty($_FILES['foto']['name'])) {
            $result = saveUploadedFile($_FILES['foto'], 'profil');
            if (!$result['status']) {
                $message = $result['error'];
            } else {
                $photo = $result['name'];
            }
        }
        if ($message === '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            execute('INSERT INTO users (username, email, password, foto, created_at) VALUES (?, ?, ?, ?, NOW())', [$username, $email, $hash, $photo]);
            $userId = db()->insert_id;
            $_SESSION['user'] = fetchOne('SELECT * FROM users WHERE id = ?', [$userId]);
            redirect(BASE_URL . '/index.php');
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card card-glass p-4">
                    <h3 class="mb-3">Daftar Akun</h3>
                    <?php if ($message) : ?>
                        <div class="alert alert-danger"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>/auth/register.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= escape($_POST['username'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= escape($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Profil (opsional)</label>
                            <input class="form-control" type="file" name="foto" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <button class="btn btn-primary w-100">Daftar</button>
                    </form>
                    <p class="text-center text-secondary mt-3">Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login.php">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= BASE_URL ?>/assets/script.js"></script>
</body>

</html>