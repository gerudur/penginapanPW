<?php
require_once __DIR__ . '/config/koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($koneksi, "SELECT * FROM room_types WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kamar = mysqli_fetch_assoc($result);

if (!$kamar) {
    echo "Kamar tidak ditemukan.";
    exit;
}

$stmt_fasilitas = mysqli_prepare(
    $koneksi,
    "SELECT name FROM facilities WHERE room_type_id = ?"
);
mysqli_stmt_bind_param($stmt_fasilitas, "i", $id);
mysqli_stmt_execute($stmt_fasilitas);

$fasilitas = mysqli_stmt_get_result($stmt_fasilitas);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kamar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.1);
        }

        h1 { color: #243b53; }

        .harga {
            color: #16834a;
            font-size: 24px;
            font-weight: bold;
        }

        .fasilitas {
            display: inline-block;
            background: #e8f1ff;
            padding: 8px 12px;
            margin: 5px;
            border-radius: 6px;
        }

        .tombol {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 7px;
            margin-top: 20px;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="container">
    <h1><?= htmlspecialchars($kamar['name']) ?></h1>

    <p><?= htmlspecialchars($kamar['description']) ?></p>

    <p class="harga">
        Rp <?= number_format($kamar['price_per_night'], 0, ',', '.') ?>
        / malam
    </p>

    <p>
        Kapasitas: <?= (int) $kamar['capacity'] ?> orang
    </p>

    <h3>Fasilitas Kamar</h3>

    <?php if (mysqli_num_rows($fasilitas) > 0): ?>
        <?php while ($item = mysqli_fetch_assoc($fasilitas)): ?>
            <span class="fasilitas">
                <?= htmlspecialchars($item['name']) ?>
            </span>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Belum ada fasilitas.</p>
    <?php endif; ?>

    <br>

    <a class="tombol" href="user/booking.php?room_type_id=<?= $id ?>">
        Booking Sekarang
    </a>

    <br>

    <a class="kembali" href="index.php">← Kembali ke katalog</a>
</div>

</body>
</html>
