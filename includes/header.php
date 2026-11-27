<?php include_once 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Penginapan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/penginapanPW/assets/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/penginapan_native/index.php">Penginapan</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/penginapan_native/index.php">Kamar</a></li>

            <?php if (!isset($_SESSION['user'])) { ?>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/auth/login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/auth/register.php">Register</a></li>

            <?php } elseif ($_SESSION['user']['role'] == 'admin') { ?>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/admin/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/admin/tipe_kamar.php">Tipe Kamar</a></li>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/admin/fasilitas.php">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/admin/booking.php">Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/auth/logout.php">Logout</a></li>

            <?php } else { ?>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/user/riwayat.php">Riwayat</a></li>
                <li class="nav-item"><a class="nav-link" href="/penginapan_native/auth/logout.php">Logout</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>

<div class="container mt-4">