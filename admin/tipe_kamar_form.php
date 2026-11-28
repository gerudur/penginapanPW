<?php
include '../config/koneksi.php';
include_once '../includes/auth.php';

// hanya admin yang boleh masuk
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$edit = $id > 0;

$nama = "";
$deskripsi = "";
$harga = "";
$kapasitas = "";
$jumlah = "";
$errors = [];

// mode edit: ambil data lama
if ($edit) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM room_types WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$lama) {
        $_SESSION['flash'] = ['danger', 'Data tipe kamar tidak ditemukan.'];
        header("Location: tipe_kamar.php");
        exit;
    }

    $nama = $lama['name'];
    $deskripsi = $lama['description'];
    $harga = $lama['price_per_night'];
    $kapasitas = $lama['capacity'];
    $jumlah = $lama['total_rooms'];
}

// proses simpan
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = trim($_POST['harga']);
    $kapasitas = trim($_POST['kapasitas']);
    $jumlah = trim($_POST['jumlah']);

    // validasi
    if ($nama == "") {
        $errors['nama'] = "Nama tipe kamar wajib diisi.";
    }
    if (filter_var($harga, FILTER_VALIDATE_INT) === false || $harga < 1) {
        $errors['harga'] = "Harga minimal 1 dan harus angka.";
    }
    if (filter_var($kapasitas, FILTER_VALIDATE_INT) === false || $kapasitas < 1) {
        $errors['kapasitas'] = "Kapasitas minimal 1 dan harus angka.";
    }
    if (filter_var($jumlah, FILTER_VALIDATE_INT) === false || $jumlah < 1) {
        $errors['jumlah'] = "Jumlah kamar minimal 1 dan harus angka.";
    }

    // kalau valid, simpan
    if (empty($errors)) {
        if ($edit) {
            $stmt = mysqli_prepare($koneksi, "UPDATE room_types SET name = ?, description = ?, price_per_night = ?, capacity = ?, total_rooms = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssiiii", $nama, $deskripsi, $harga, $kapasitas, $jumlah, $id);
            $pesan = "Tipe kamar berhasil diubah.";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO room_types (name, description, price_per_night, capacity, total_rooms) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssiii", $nama, $deskripsi, $harga, $kapasitas, $jumlah);
            $pesan = "Tipe kamar berhasil ditambahkan.";
        }
        mysqli_stmt_execute($stmt);

        $_SESSION['flash'] = ['success', $pesan];
        header("Location: tipe_kamar.php");
        exit;
    }
}

include '../includes/header.php';
?>

<h3><?= $edit ? 'Edit' : 'Tambah' ?> Tipe Kamar</h3>

<form method="POST" style="max-width: 600px;">
    <div class="mb-3">
        <label class="form-label">Nama Tipe</label>
        <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($nama) ?>">
        <div class="invalid-feedback"><?= $errors['nama'] ?? '' ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($deskripsi) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga per Malam (Rp)</label>
        <input type="number" name="harga" class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($harga) ?>">
        <div class="invalid-feedback"><?= $errors['harga'] ?? '' ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Kapasitas (orang)</label>
        <input type="number" name="kapasitas" class="form-control <?= isset($errors['kapasitas']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($kapasitas) ?>">
        <div class="invalid-feedback"><?= $errors['kapasitas'] ?? '' ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah Kamar</label>
        <input type="number" name="jumlah" class="form-control <?= isset($errors['jumlah']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($jumlah) ?>">
        <div class="invalid-feedback"><?= $errors['jumlah'] ?? '' ?></div>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="tipe_kamar.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../includes/footer.php'; ?>
