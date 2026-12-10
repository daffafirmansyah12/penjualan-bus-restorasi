<?php

$judul = $judul ?? 'Beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dist/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 <?= e($body_class ?? '') ?>"<?= !empty($latar_url) ? ' style="--latar: url(\'' . e($latar_url) . '\')"' : '' ?>>

<?php $hal = basename($_SERVER['SCRIPT_NAME']); ?>
<div class="head-wrap" id="headWrap">
<div class="topin d-none d-lg-block">
    <div class="container d-flex justify-content-between">
        <div>
            <i class="fa fa-phone"></i>Phone : <b><?= e(KONTAK_TELP) ?></b>
            <i class="fa fa-envelope"></i><?= e(KONTAK_EMAIL) ?>
        </div>
        <div>
            <span class="jam-kerja">WORKS : <?= e(JAM_KERJA) ?></span>
            <span class="jam"><i class="fa fa-clock-o"></i><span id="jamSekarang">--:--:--</span></span>
        </div>
    </div>
</div>

<header class="dealnav">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
                <?php $logo_url = gambar_pertama('logo'); ?>
                <?php if ($logo_url): ?>
                    <img class="logo-gambar" src="<?= e($logo_url) ?>" alt="<?= e(APP_NAME) ?>">
                <?php else: ?>
                    <span class="logo-kotak"><i class="fa fa-bus"></i></span>
                    <span class="logo-teks"><?= e(APP_NAME) ?><small>JUAL BUS &amp; RESTORASI</small></span>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-label="Menu">
                <i class="fa fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link <?= (is_admin() ? $hal === 'dashboard.php' : $hal === 'index.php' && strpos($_SERVER['SCRIPT_NAME'], '/admin/') === false) ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link <?= in_array($hal, ['katalog.php', 'detail.php', 'bandingkan.php']) ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/katalog.php">Katalog Bus</a></li>
                    <li class="nav-item"><a class="nav-link <?= $hal === 'layanan.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/layanan.php">Jasa Restorasi</a></li>
                    <li class="nav-item"><a class="nav-link <?= $hal === 'galeri.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/galeri.php">Galeri</a></li>
                </ul>

                <div class="d-none d-xl-flex align-items-center me-3">
                    <a class="berlian" href="https://facebook.com/<?= e(KONTAK_FB) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                    <a class="berlian" href="https://instagram.com/<?= e(KONTAK_IG) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                </div>
                <ul class="navbar-nav align-items-lg-center">
                <?php if (is_login()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle-o"></i> Halo, <?= e($_SESSION['nama']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (is_admin()): ?>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard Admin</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/riwayat.php">Pesanan Saya</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/restorasi_riwayat.php">Restorasi Saya</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/wishlist.php">Wishlist</a></li>
                        <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/profil.php">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth/login.php">Login</a></li>
                    <li class="nav-item ms-lg-2 mb-2 mb-lg-0"><a class="btn btn-dark btn-daftar" href="<?= BASE_URL ?>/auth/register.php">Register</a></li>
                <?php endif; ?>
                </ul>
            </div>
        </nav>
    </div>
</header>
</div>

<main class="flex-grow-1 <?= empty($lebar_penuh) ? 'py-4' : '' ?>">
<?php if (empty($lebar_penuh)): ?><div class="container"><?php endif; ?>
<?php show_flash(); ?>