<?php
include '../config/koneksi.php';
include '../includes/auth.php';

$nama = "";
$email = "";
$errors = [];

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == "") {
        $errors['nama'] = "Nama wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    }
    if (strlen($password) < 6) {
        $errors['password'] = "Password minimal 6 karakter.";
    }
    if ($password !== $konfirmasi) {
        $errors['konfirmasi'] = "Konfirmasi password tidak sama.";
    }

    // cek email sudah dipakai
    if (!isset($errors['email'])) {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
            $errors['email'] = "Email sudah terdaftar.";
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
        mysqli_stmt_execute($stmt);

        $_SESSION['flash'] = ['success', 'Registrasi berhasil, silakan login.'];
        header("Location: login.php");
        exit;
    }
}

include '../includes/header.php';
?>

<h3>Register</h3>

<form method="POST" style="max-width: 400px;">
    <div class="mb-2">
        <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" placeholder="Nama lengkap" value="<?= htmlspecialchars($nama) ?>">
        <div class="invalid-feedback"><?= $errors['nama'] ?? '' ?></div>
    </div>
    <div class="mb-2">
        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
        <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
    </div>
    <div class="mb-2">
        <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Password (min. 6 karakter)">
        <div class="invalid-feedback"><?= $errors['password'] ?? '' ?></div>
    </div>
    <div class="mb-2">
        <input type="password" name="konfirmasi" class="form-control <?= isset($errors['konfirmasi']) ? 'is-invalid' : '' ?>" placeholder="Ulangi password">
        <div class="invalid-feedback"><?= $errors['konfirmasi'] ?? '' ?></div>
    </div>
    <button type="submit" name="register" class="btn btn-primary">Daftar</button>
    <a href="login.php" class="btn btn-link">Sudah punya akun?</a>
</form>

<?php include '../includes/footer.php'; ?>