<?php
require_once __DIR__ . '/config/koneksi.php';

// Memeriksa ID kamar
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Mengambil data kamar
$stmt = mysqli_prepare($koneksi, "SELECT * FROM room_types WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kamar = mysqli_fetch_assoc($result);

if (!$kamar) {
    echo "Kamar tidak ditemukan.";
    exit;
}

// Mengambil fasilitas kamar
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

    <title>Detail Kamar - Penginapan</title>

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

        .container {
            width: 90%;
            max-width: 950px;
            margin: 50px auto;
        }

        /* KARTU DETAIL + BACKGROUND FOTO */
        .detail-card {
            background-image:
                linear-gradient(
                    rgba(255, 255, 255, 0.65),
                    rgba(255, 255, 255, 0.45)
                ),
                url("gambar/<?= htmlspecialchars($kamar['image'] ?? 'default.jpg') ?>");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            border-radius: 12px;
            padding: 40px;
            border: 1px solid #e8e8e8;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* JUDUL KAMAR */
        .room-title {
            font-size: 32px;
            margin-bottom: 5px;
            color: #222;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4);
        }

        .room-description {
            color: #777;
            font-size: 15px;
        }

        .divider {
            border: none;
            border-top: 1px solid #eeeeee;
            margin: 28px 0;
        }

        /* INFORMASI HARGA DAN KAPASITAS */
        .info-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            width: 100%;
        }

        .info-box {
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            background-color: #ffffff35;
            padding: 18px 22px;
            border-radius: 8px;
            width: 65%;
            max-width: 450px;
            transition: 0.3s;
        }

        .info-label {
            color: #777;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 25px;
            font-weight: bold;
            color: #222;
        }

        /* FASILITAS */
        .section-title {
            font-size: 19px;
            margin-bottom: 15px;
        }

        .facility-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .facility-item {
            background-color: #ffffff35;
            color: #444;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 13px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .empty-facility {
            color: #888;
            font-size: 14px;
        }

        /* TOMBOL */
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
        }

        .button-back:hover {
            background-color: #f2f2f2;
            transform: translateY(-2px);
            color: #3e8d38;
        }

        /* TAMPILAN HP */
        @media (max-width: 600px) {
            .container {
                width: 92%;
                margin: 25px auto;
            }

            .detail-card {
                padding: 24px 18px;
            }

            .room-title {
                font-size: 25px;
            }

            .info-wrapper {
                flex-direction: column;
            }

            .info-value {
                font-size: 22px;
            }

            .button-wrapper {
                flex-direction: column;
            }

            .button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="detail-card">

        <!-- INFORMASI KAMAR -->
        <div class="room-header">

            <h1 class="room-title">
                <?= htmlspecialchars($kamar['name']) ?>
            </h1>

            <p class="room-description">
                <?= htmlspecialchars($kamar['description'] ?? '') ?>
            </p>

        </div>

        <hr class="divider">

        <!-- HARGA DAN KAPASITAS -->
        <div class="info-wrapper">

            <div class="info-box">
                <p class="info-label">Harga per malam</p>

                <h2 class="info-value">
                    Rp <?= number_format($kamar['price_per_night'], 0, ',', '.') ?>
                </h2>
            </div>

            <div class="info-box">
                <p class="info-label">Kapasitas kamar</p>

                <h2 class="info-value">
                    <?= (int) $kamar['capacity'] ?> Orang
                </h2>
            </div>

        </div>

        <!-- FASILITAS -->
        <div class="facility-section" style="margin-top: 30px;">

            <h3 class="section-title">Fasilitas Kamar</h3>

            <div class="facility-list">

                <?php if (mysqli_num_rows($fasilitas) > 0): ?>

                    <?php while ($item = mysqli_fetch_assoc($fasilitas)): ?>

                        <span class="facility-item">
                            <?= htmlspecialchars($item['name']) ?>
                        </span>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p class="empty-facility">
                        Belum ada fasilitas.
                    </p>

                <?php endif; ?>

            </div>

        </div>

        <hr class="divider">

        <!-- TOMBOL BOOKING -->
        <div class="button-wrapper">

            <a
                href="user/booking.php?room_type_id=<?= $id ?>"
                class="button button-booking"
            >
                Booking Sekarang
            </a>

            <a
                href="index.php"
                class="button button-back"
            >
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>