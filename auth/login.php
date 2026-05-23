<?php
require_once __DIR__ . '/../config/functions.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $user = fetchOne('SELECT * FROM users WHERE email = ?', [$email]);
    if (!$user) {
        $message = 'Email tidak ditemukan.';
    } elseif (!password_verify($password, $user['password'])) {
        $message = 'Password salah.';
    } else {
        $_SESSION['user'] = $user;
        redirect(BASE_URL . '/index.php');
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Semarang Explore</title>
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
                    <h3 class="mb-3">Masuk</h3>
                    <?php if ($message) : ?>
                        <div class="alert alert-danger"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>/auth/login.php" method="post">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= escape($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <button class="btn btn-primary w-100">Masuk</button>
                    </form>
                    <div class="d-flex justify-content-between mt-3 text-secondary">
                        <a href="<?= BASE_URL ?>/auth/forgot-password.php">Lupa password?</a>
                        <a href="<?= BASE_URL ?>/auth/register.php">Daftar akun baru</a>
                    </div>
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