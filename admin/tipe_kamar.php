<?php
include '../config/koneksi.php';
include_once '../includes/auth.php';

// hanya admin yang boleh masuk
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// proses hapus
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    // cek dulu, kalau sudah ada booking jangan dihapus
    $cek = mysqli_prepare($koneksi, "SELECT COUNT(*) AS jumlah FROM bookings WHERE room_type_id = ?");
    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);
    $jumlah = mysqli_fetch_assoc(mysqli_stmt_get_result($cek))['jumlah'];

    if ($jumlah > 0) {
        $_SESSION['flash'] = ['danger', 'Tipe kamar tidak bisa dihapus karena sudah ada booking.'];
    } else {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM room_types WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['success', 'Tipe kamar berhasil dihapus.'];
    }

    header("Location: tipe_kamar.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM room_types ORDER BY id DESC");

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Tipe Kamar</h3>
    <a href="tipe_kamar_form.php" class="btn btn-primary">+ Tambah Tipe Kamar</a>
</div>

<?php if (isset($_SESSION['flash'])) { ?>
    <div class="alert alert-<?= $_SESSION['flash'][0] ?>"><?= $_SESSION['flash'][1] ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php } ?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga / Malam</th>
            <th>Kapasitas</th>
            <th>Jumlah Kamar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($data) == 0) { ?>
            <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
        <?php } ?>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>Rp <?= number_format($row['price_per_night'], 0, ',', '.') ?></td>
                <td><?= $row['capacity'] ?> orang</td>
                <td><?= $row['total_rooms'] ?></td>
                <td>
                    <a href="tipe_kamar_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus?')">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="hapus" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
