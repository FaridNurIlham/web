<?php
require_once __DIR__ . '/../config/functions.php';
$message = '';
$showReset = false;
$token = $_GET['token'] ?? '';
$resetEmail = '';
if ($token) {
    $row = fetchOne('SELECT * FROM password_resets WHERE token = ? AND expired_at >= NOW()', [$token]);
    if (!$row) {
        $message = 'Link reset password tidak valid atau telah kedaluwarsa.';
    } else {
        $showReset = true;
        $resetEmail = $row['email'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = trim($_POST['password'] ?? '');
            if ($newPassword === '') {
                $message = 'Password baru tidak boleh kosong.';
            } else {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                execute('UPDATE users SET password = ? WHERE email = ?', [$hash, $resetEmail]);
                execute('DELETE FROM password_resets WHERE email = ?', [$resetEmail]);
                redirect(BASE_URL . '/auth/login.php');
            }
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $message = 'Masukkan email terdaftar.';
    } else {
        $user = fetchOne('SELECT id FROM users WHERE email = ?', [$email]);
        if (!$user) {
            $message = 'Email tidak ditemukan.';
        } else {
            $token = bin2hex(random_bytes(16));
            execute('INSERT INTO password_resets (email, token, expired_at, created_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW())', [$email, $token]);
            $message = 'Link reset password siap. Salin link berikut untuk membuka halaman reset.';
            $resetLink = BASE_URL . '/auth/forgot-password.php?token=' . $token;
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - Semarang Explore</title>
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
                    <h3 class="mb-3"><?= $showReset ? 'Reset Password' : 'Lupa Password' ?></h3>
                    <?php if ($message) : ?>
                        <div class="alert alert-<?= $showReset ? 'success' : 'info' ?>"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($resetLink)) : ?>
                        <div class="alert alert-secondary">
                            <p class="mb-1"><strong>Link Reset:</strong></p>
                            <a href="<?= escape($resetLink) ?>" class="text-primary"><?= escape($resetLink) ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ($showReset) : ?>
                        <form action="<?= BASE_URL ?>/auth/forgot-password.php?token=<?= escape($token) ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" class="form-control" name="password">
                            </div>
                            <button class="btn btn-primary w-100">Reset Password</button>
                        </form>
                    <?php else : ?>
                        <form action="<?= BASE_URL ?>/auth/forgot-password.php" method="post">
                            <div class="mb-3">
                                <label class="form-label">Email Terdaftar</label>
                                <input type="email" class="form-control" name="email" value="<?= escape($_POST['email'] ?? '') ?>">
                            </div>
                            <button class="btn btn-primary w-100">Kirim Link Reset</button>
                        </form>
                    <?php endif; ?>
                    <p class="text-center text-secondary mt-3"><a href="<?= BASE_URL ?>/auth/login.php">Kembali ke halaman login</a></p>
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