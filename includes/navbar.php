<?php
require_once __DIR__ . '/../config/functions.php';
$categories = getCategories();
$current = basename($_SERVER['PHP_SELF']);
$search = $_GET['search'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark py-3 shadow-sm bg-glass sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">Semarang Explore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="d-flex ms-lg-4 my-2 my-lg-0 w-100" action="<?= BASE_URL ?>/forum.php" method="get">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari wisata & kuliner" value="<?= escape($search) ?>">
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <ul class="navbar-nav ms-auto align-items-lg-center mt-3 mt-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Kategori</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/forum.php">Semua Kategori</a></li>
                        <?php foreach ($categories as $category) : ?>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/forum.php?category=<?= $category['id'] ?>"><?= escape($category['nama_kategori']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php if (isUser()) : ?>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/submit.php">Buat Forum</a></li>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= escape(user()['username']) ?></a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile.php">Profil</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/saved.php">Disimpan</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php">Keluar</a></li>
                        </ul>
                    </li>
                <?php elseif (isAdmin()) : ?>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/admin/dashboard.php">Admin</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
                <?php else : ?>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-light" href="<?= BASE_URL ?>/auth/login.php">Masuk</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/auth/register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>