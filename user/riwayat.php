<?php
include '../config/koneksi.php';
include_once '../includes/auth.php';

// hanya user yang sudah login
cek_role('user');

$user_id = (int) $_SESSION['user']['id'];

// proses batalkan booking
if (isset($_POST['batal'])) {
    $id = (int) $_POST['id'];

    // hanya booking milik sendiri dengan status pending/confirmed yang bisa dibatalkan
    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE bookings SET status = 'cancelled'
         WHERE id = ? AND user_id = ? AND status IN ('pending', 'confirmed')"
    );
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['flash'] = ['success', 'Booking berhasil dibatalkan.'];
    } else {
        $_SESSION['flash'] = ['danger', 'Booking tidak bisa dibatalkan.'];
    }
    mysqli_stmt_close($stmt);

    header("Location: riwayat.php");
    exit;
}

// ambil riwayat booking milik user ini
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT b.*, r.name AS room_name
     FROM bookings b
     JOIN room_types r ON r.id = b.room_type_id
     WHERE b.user_id = ?
     ORDER BY b.id DESC"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

$label_status = [
    'pending'     => ['warning', 'Menunggu'],
    'confirmed'   => ['primary', 'Dikonfirmasi'],
    'rejected'    => ['danger', 'Ditolak'],
    'cancelled'   => ['secondary', 'Dibatalkan'],
    'checked_in'  => ['info', 'Check-in'],
    'checked_out' => ['success', 'Selesai'],
];

include '../includes/header.php';
?>

<h3 class="mb-3">Riwayat Booking</h3>

<?php if (isset($_SESSION['flash'])) { ?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['flash'][0]) ?>"><?= htmlspecialchars($_SESSION['flash'][1]) ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php } ?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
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
        <?php if (mysqli_num_rows($data) == 0) { ?>
            <tr><td colspan="8" class="text-center">Belum ada booking.</td></tr>
        <?php } ?>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) {
            $st = $label_status[$row['status']] ?? ['secondary', $row['status']];
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['room_name']) ?></td>
                <td><?= htmlspecialchars($row['check_in']) ?></td>
                <td><?= htmlspecialchars($row['check_out']) ?></td>
                <td><?= (int) $row['guests'] ?></td>
                <td>Rp <?= number_format($row['total_price'], 0, ',', '.') ?></td>
                <td><span class="badge bg-<?= $st[0] ?>"><?= $st[1] ?></span></td>
                <td>
                    <?php if (in_array($row['status'], ['pending', 'confirmed'])) { ?>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Yakin mau batalkan booking ini?')">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="batal" class="btn btn-sm btn-danger">Batalkan</button>
                        </form>
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
