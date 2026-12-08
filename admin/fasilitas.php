<?php
include '../config/koneksi.php';
include_once '../includes/auth.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    mysqli_query($koneksi, "DELETE FROM facilities WHERE id = $id");
    $_SESSION['flash'] = ['success', 'Fasilitas berhasil dihapus.'];
    header("Location: fasilitas.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT facilities.id, facilities.name, room_types.name AS tipe_kamar
    FROM facilities
    JOIN room_types ON room_types.id = facilities.room_type_id
    ORDER BY room_types.name, facilities.name");

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Fasilitas</h3>
    <a href="fasilitas_form.php" class="btn btn-primary">+ Tambah Fasilitas</a>
</div>

<?php if (isset($_SESSION['flash'])) { ?>
    <div class="alert alert-<?= $_SESSION['flash'][0] ?>"><?= $_SESSION['flash'][1] ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php } ?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Tipe Kamar</th>
            <th>Nama Fasilitas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['tipe_kamar']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>
                    <a href="fasilitas_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus?')">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="hapus" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        <?php if ($no == 1) { ?>
            <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
