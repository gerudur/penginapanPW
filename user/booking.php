<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/fungsi.php';

// Memastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Mengambil ID tipe kamar
$room_type_id = isset($_GET['room_type_id'])
    ? (int) $_GET['room_type_id']
    : 0;

// Mengambil data kamar
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM room_types WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $room_type_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kamar = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$kamar) {
    die("Kamar tidak ditemukan.");
}

$pesan = "";

// Proses booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $guests = (int) ($_POST['guests'] ?? 0);

    // Validasi tanggal
    if (
        $check_in < date('Y-m-d') ||
        $check_out <= $check_in
    ) {
        $pesan = "Tanggal check-in atau check-out tidak valid.";

    // Validasi jumlah tamu
    } elseif (
        $guests < 1 ||
        $guests > (int) $kamar['capacity']
    ) {
        $pesan = "Jumlah tamu tidak sesuai kapasitas kamar.";

    // Memeriksa ketersediaan kamar
    } elseif (!cek_tersedia(
        $koneksi,
        $room_type_id,
        $check_in,
        $check_out
    )) {
        $pesan = "Kamar tidak tersedia pada tanggal tersebut.";

    } else {

        // Menghitung total harga
        $total = hitung_total(
            $koneksi,
            $room_type_id,
            $check_in,
            $check_out
        );

        if ($total <= 0) {
            $pesan = "Tanggal booking tidak valid.";

        } else {

            $user_id = (int) $_SESSION['user']['id'];

            // Menyimpan data booking
            $stmt_booking = mysqli_prepare(
                $koneksi,
                "INSERT INTO bookings
                (user_id, room_type_id, check_in, check_out, guests, total_price, status)
                VALUES (?, ?, ?, ?, ?, ?, 'pending')"
            );

            mysqli_stmt_bind_param(
                $stmt_booking,
                "iissii",
                $user_id,
                $room_type_id,
                $check_in,
                $check_out,
                $guests,
                $total
            );

            if (mysqli_stmt_execute($stmt_booking)) {

                mysqli_stmt_close($stmt_booking);

                header("Location: ../index.php?booking=success");
                exit;

            } else {
                $pesan = "Booking gagal disimpan.";
                mysqli_stmt_close($stmt_booking);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Kamar - Penginapan</title>

    <style>
        /* PENGATURAN DASAR */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f5f7;
            color: #252525;
            line-height: 1.6;
        }

        /* PEMBUNGKUS HALAMAN */
        .container {
            width: 90%;
            max-width: 850px;
            margin: 50px auto;
        }

        .back-link:hover {
            color: #222;
        }

        /* KARTU UTAMA */
        .booking-card {
            background-color: white;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
        }

        /* JUDUL */
        .page-title {
            font-size: 27px;
            color: #222;
            margin-bottom: 7px;
        }

        .page-description {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* INFORMASI KAMAR */
        .room-summary {
            background-image:
                linear-gradient(
                    rgba(255, 255, 255, 0.65),
                    rgba(255, 255, 255, 0.45)
                ),
                url("../gambar/<?= htmlspecialchars($kamar['image'] ?? 'default.jpg') ?>");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            border-radius: 12px;
            padding: 40px;
            border: 1px solid #e8e8e8;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .room-label {
            color: #777;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .room-name {
            font-size: 21px;
            color: #222;
            margin-bottom: 8px;
        }

        .room-price {
            color: #16834a;
            font-size: 19px;
            font-weight: bold;
        }

        .room-capacity {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        /* JUDUL FORM */
        .form-title {
            font-size: 18px;
            margin-bottom: 18px;
            color: #222;
        }

        /* PESAN KESALAHAN */
        .pesan {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 13px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* FORM INPUT */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d5d5d5;
            border-radius: 7px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            background-color: white;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        /* TOMBOL BOOKING */
        .button-wrapper {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            transition: 0.2s;
        }

        .button-booking {
            background-color: #222;
            color: white;
        }

        .button-booking:hover {
            background-color: #444;
            transform: translateY(-2px);
            color: #5f12ca;
        }

        .button-back {
            background-color: white;
            color: #444;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .button-back:hover {
            background-color: #f2f2f2;
            transform: translateY(-2px);
            color: #3e8d38;
        }

        /* INFORMASI BAWAH */
        .booking-note {
            color: #888;
            font-size: 12px;
            text-align: center;
            margin-top: 15px;
        }

        /* RESPONSIVE HP */
        @media (max-width: 600px) {

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .booking-card {
                padding: 23px 18px;
            }

            .page-title {
                font-size: 23px;
            }

            .room-summary {
                padding: 18px;
            }

            .room-name {
                font-size: 19px;
            }

        }
    </style>

</head>

<body>

<div class="container">

    <div class="booking-card">

        <!-- JUDUL HALAMAN -->
        <h1 class="page-title">Booking Kamar</h1>

        <p class="page-description">
            Silakan lengkapi formulir berikut untuk memesan kamar.
        </p>

        <!-- INFORMASI KAMAR -->
        <div class="room-summary">

            <p class="room-label">Kamar yang dipilih</p>

            <h2 class="room-name">
                <?= htmlspecialchars($kamar['name']) ?>
            </h2>

            <p class="room-price">
                Rp <?= number_format(
                    $kamar['price_per_night'],
                    0,
                    ',',
                    '.'
                ) ?> / malam
            </p>

            <p class="room-capacity">
                Kapasitas maksimal:
                <?= (int) $kamar['capacity'] ?> orang
            </p>

        </div>

        <!-- PESAN KESALAHAN -->
        <?php if ($pesan !== ''): ?>

            <div class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </div>

        <?php endif; ?>

        <!-- FORM BOOKING -->
        <h3 class="form-title">Informasi Pemesanan</h3>

        <form method="POST">

            <div class="form-group">

                <label for="check_in">Tanggal Check-in</label>

                <input
                    type="date"
                    id="check_in"
                    name="check_in"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= htmlspecialchars($_POST['check_in'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="check_out">Tanggal Check-out</label>

                <input
                    type="date"
                    id="check_out"
                    name="check_out"
                    min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                    value="<?= htmlspecialchars($_POST['check_out'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="guests">Jumlah Tamu</label>

                <input
                    type="number"
                    id="guests"
                    name="guests"
                    min="1"
                    max="<?= (int) $kamar['capacity'] ?>"
                    value="<?= htmlspecialchars($_POST['guests'] ?? '1') ?>"
                    required
                >

            </div>

            <div class="button-wrapper">

                <button
                    type="submit"
                    class="button button-booking"
                >
                    Booking Sekarang
                </button>

            <a
                href="../detail_kamar.php?id=<?= $room_type_id ?>"
                class="button button-back" 
            >
                Kembali
            </a>

            <p class="booking-note">
                Pastikan tanggal dan jumlah tamu sudah benar.
            </p>

        </form>

    </div>

</div>

</body>
</html>
