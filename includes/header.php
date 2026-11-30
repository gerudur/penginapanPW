<?php include_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penginapan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">Penginapan</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Kamar</a></li>

            <?php if (!isset($_SESSION['user'])) { ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth/login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth/register.php">Register</a></li>

            <?php } elseif ($_SESSION['user']['role'] == 'admin') { ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/tipe_kamar.php">Tipe Kamar</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/fasilitas.php">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/booking.php">Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>

            <?php } else { ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/riwayat.php">Riwayat</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>

<div class="container mt-4">