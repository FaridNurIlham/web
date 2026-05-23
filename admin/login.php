<?php
require_once __DIR__ . '/../config/functions.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $adminUser = fetchOne('SELECT * FROM admins WHERE email = ?', [$email]);
    if (!$adminUser || !password_verify($password, $adminUser['password'])) {
        $message = 'Email atau password admin salah.';
    } else {
        $_SESSION['admin'] = $adminUser;
        redirect(BASE_URL . '/admin/dashboard.php');
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Semarang Explore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card card-glass p-4">
                    <h3 class="mb-3">Admin Login</h3>
                    <?php if ($message) : ?>
                        <div class="alert alert-danger"><?= escape($message) ?></div>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>/admin/login.php" method="post">
                        <div class="mb-3">
                            <label class="form-label">Email Admin</label>
                            <input type="email" class="form-control" name="email" value="<?= escape($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <button class="btn btn-primary w-100">Masuk sebagai Admin</button>
                    </form>
                    <p class="text-center text-secondary mt-3"><a href="<?= BASE_URL ?>/index.php">Kembali ke website</a></p>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>