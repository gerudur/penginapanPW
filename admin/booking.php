
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/auth.php';

// Pastikan hanya admin yang bisa mengakses
cek_role('admin');

$pesan = "";

// Proses perubahan status booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $booking_id = (int) ($_POST['booking_id'] ?? 0);
    $status_baru = $_POST['status'] ?? '';

    $transisi = [
        'pending' => ['confirmed', 'rejected'],
        'confirmed' => ['checked_in'],
        'checked_in' => ['checked_out']
    ];

    // Ambil status booking saat ini
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT status FROM bookings WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $booking = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$booking) {
        $pesan = "Booking tidak ditemukan.";

    } elseif (
        !isset($transisi[$booking['status']]) ||
        !in_array($status_baru, $transisi[$booking['status']], true)
    ) {
        $pesan = "Perubahan status tidak diperbolehkan.";

    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE bookings SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $status_baru,
            $booking_id
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Status booking berhasil diperbarui.";
        } else {
            $pesan = "Gagal memperbarui status booking.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Ambil semua data booking
$sql = "
    SELECT
        bookings.*,
        users.name AS nama_user,
        users.email,
        room_types.name AS nama_kamar
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN room_types ON bookings.room_type_id = room_types.id
    ORDER BY bookings.id DESC
";

$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kelola Booking - Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola Booking</h2>
        <a href="../index.php" class="btn btn-secondary">
            Kembali ke Beranda
        </a>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama User</th>
                            <th>Email</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Tamu</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>
                                <td><?= (int) $row['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($row['nama_user']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nama_kamar']) ?>
                                </td>

                                <td><?= htmlspecialchars($row['check_in']) ?></td>

                                <td><?= htmlspecialchars($row['check_out']) ?></td>

                                <td><?= (int) $row['guests'] ?></td>

                                <td>
                                    Rp <?= number_format(
                                        $row['total_price'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php
                                    $opsi = [
                                        'pending' => ['confirmed', 'rejected'],
                                        'confirmed' => ['checked_in'],
                                        'checked_in' => ['checked_out']
                                    ];

                                    $status_sekarang = $row['status'];
                                    ?>

                                    <?php if (!empty($opsi[$status_sekarang])): ?>

                                        <form method="POST">

                                            <input
                                                type="hidden"
                                                name="booking_id"
                                                value="<?= (int) $row['id'] ?>"
                                            >

                                            <select
                                                name="status"
                                                class="form-select form-select-sm mb-2"
                                                required
                                            >
                                                <?php foreach ($opsi[$status_sekarang] as $opsi_status): ?>
                                                    <option value="<?= $opsi_status ?>">
                                                        <?= $opsi_status ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-success btn-sm w-100"
                                            >
                                                Update
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="text-muted">Selesai</span>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="text-center">
                                Belum ada pemesanan kamar.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>
