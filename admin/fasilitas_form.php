<?php
include '../config/koneksi.php';
include_once '../includes/auth.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$nama = "";
$tipe_id = "";
$error_nama = "";
$error_tipe = "";

if ($id > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM facilities WHERE id = $id");
    $lama = mysqli_fetch_assoc($q);

    if (!$lama) {
        header("Location: fasilitas.php");
        exit;
    }

    $nama = $lama['name'];
    $tipe_id = $lama['room_type_id'];
}

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $tipe_id = (int) $_POST['tipe_id'];

    if ($nama == "") {
        $error_nama = "Nama fasilitas wajib diisi.";
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM room_types WHERE id = $tipe_id");
    if (mysqli_num_rows($cek) == 0) {
        $error_tipe = "Tipe kamar wajib dipilih.";
    }

    if ($error_nama == "" && $error_tipe == "") {
        $nama_aman = mysqli_real_escape_string($koneksi, $nama);

        if ($id > 0) {
            mysqli_query($koneksi, "UPDATE facilities SET name = '$nama_aman', room_type_id = $tipe_id WHERE id = $id");
            $_SESSION['flash'] = ['success', 'Fasilitas berhasil diubah.'];
        } else {
            mysqli_query($koneksi, "INSERT INTO facilities (room_type_id, name) VALUES ($tipe_id, '$nama_aman')");
            $_SESSION['flash'] = ['success', 'Fasilitas berhasil ditambahkan.'];
        }

        header("Location: fasilitas.php");
        exit;
    }
}

$daftar_tipe = mysqli_query($koneksi, "SELECT id, name FROM room_types ORDER BY name");

include '../includes/header.php';
?>

<h3><?= $id > 0 ? 'Edit' : 'Tambah' ?> Fasilitas</h3>

<form method="POST" style="max-width: 600px;">
    <div class="mb-3">
        <label class="form-label">Tipe Kamar</label>
        <select name="tipe_id" class="form-select <?= $error_tipe != '' ? 'is-invalid' : '' ?>">
            <option value="">-- Pilih Tipe Kamar --</option>
            <?php while ($tipe = mysqli_fetch_assoc($daftar_tipe)) { ?>
                <option value="<?= $tipe['id'] ?>" <?= $tipe_id == $tipe['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($tipe['name']) ?>
                </option>
            <?php } ?>
        </select>
        <div class="invalid-feedback"><?= $error_tipe ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Fasilitas</label>
        <input type="text" name="nama" class="form-control <?= $error_nama != '' ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($nama) ?>">
        <div class="invalid-feedback"><?= $error_nama ?></div>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="fasilitas.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../includes/footer.php'; ?>
