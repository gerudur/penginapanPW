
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

    <title>Booking Kamar</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .1);
        }

        h2 {
            color: #243b53;
            margin-bottom: 20px;
        }

        h3 {
            color: #2563eb;
        }

        .harga {
            color: #16834a;
            font-size: 18px;
            font-weight: bold;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .pesan {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .kembali:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Booking Kamar</h2>

    <h3>
        <?= htmlspecialchars($kamar['name']) ?>
    </h3>

    <p class="harga">
        Rp <?= number_format(
            $kamar['price_per_night'],
            0,
            ',',
            '.'
        ) ?> / malam
    </p>

    <p>
        Kapasitas maksimal:
        <?= (int) $kamar['capacity'] ?> orang
    </p>

    <?php if ($pesan !== ''): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Tanggal Check-in</label>

        <input
            type="date"
            name="check_in"
            min="<?= date('Y-m-d') ?>"
            value="<?= htmlspecialchars($_POST['check_in'] ?? '') ?>"
            required
        >

        <label>Tanggal Check-out</label>

        <input
            type="date"
            name="check_out"
            min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
            value="<?= htmlspecialchars($_POST['check_out'] ?? '') ?>"
            required
        >

        <label>Jumlah Tamu</label>

        <input
            type="number"
            name="guests"
            min="1"
            max="<?= (int) $kamar['capacity'] ?>"
            value="<?= htmlspecialchars($_POST['guests'] ?? '1') ?>"
            required
        >

        <button type="submit">
            Konfirmasi Booking
        </button>

    </form>

    <a class="kembali" href="../index.php">
        ← Kembali ke katalog
    </a>

</div>

</body>
</html>
