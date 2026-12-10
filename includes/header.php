<?php
include_once __DIR__ . '/auth.php';

function aktif($file)
{
    return basename($_SERVER['PHP_SELF']) == $file ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penginapan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/style.css" rel="stylesheet">

    <style>
        .nav-wrapper {
            position: sticky;
            top: 12px;
            z-index: 1000;
            display: flex;
            justify-content: center;
            padding: 0 12px;
        }

        .nav-pill {
            width: 100%;
            max-width: 100%;
            padding: 8px 12px;
            border-radius: 50rem;
            background-color: rgba(32, 72, 29, 0.93);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            animation: nav-turun 0.5s ease;
        }

        .nav-pill .container-fluid {
            padding: 0 8px;
            gap: 22px;
        }

        .nav-pill .navbar-brand {
            color: #fff;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-right: 0;
        }

        .nav-pill .navbar-nav {
            gap: 4px;
        }

        .nav-pill .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 7px 16px;
            border-radius: 50rem;
            font-size: 15px;
            transition: 0.25s;
        }

        .nav-pill .nav-link:hover {
            color: #fff;
            background-color: rgba(95, 18, 202, 0.7);
        }

        .nav-pill .nav-link.active {
            color: #fff;
            background-color: #5f12ca;
        }

        .nav-pill .nav-logout:hover {
            background-color: #c0392b;
        }

        @keyframes nav-turun {
            from {
                opacity: 0;
                transform: translateY(-25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .nav-pill {
                border-radius: 24px;
            }

            .nav-pill .container-fluid {
                flex-wrap: wrap;
                justify-content: center;
                gap: 6px;
            }

            .nav-pill .navbar-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="nav-wrapper">
    <nav class="navbar navbar-expand navbar-dark nav-pill">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">Penginapan</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link <?= aktif('index.php') ?>" href="<?= BASE_URL ?>/index.php">Kamar</a></li>

                <?php if (!isset($_SESSION['user'])) { ?>
                    <li class="nav-item"><a class="nav-link <?= aktif('login.php') ?>" href="<?= BASE_URL ?>/auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link <?= aktif('register.php') ?>" href="<?= BASE_URL ?>/auth/register.php">Register</a></li>

                <?php } elseif ($_SESSION['user']['role'] == 'admin') { ?>
                    <li class="nav-item"><a class="nav-link <?= aktif('dashboard.php') ?>" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link <?= aktif('tipe_kamar.php') ?>" href="<?= BASE_URL ?>/admin/tipe_kamar.php">Tipe Kamar</a></li>
                    <li class="nav-item"><a class="nav-link <?= aktif('fasilitas.php') ?>" href="<?= BASE_URL ?>/admin/fasilitas.php">Fasilitas</a></li>
                    <li class="nav-item"><a class="nav-link <?= aktif('booking.php') ?>" href="<?= BASE_URL ?>/admin/booking.php">Booking</a></li>
                    <li class="nav-item"><a class="nav-link nav-logout" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>

                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link <?= aktif('riwayat.php') ?>" href="<?= BASE_URL ?>/user/riwayat.php">Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link nav-logout" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
                <?php } ?>
            </ul>
        </div>
    </nav>
</div>

<div class="container mt-4">