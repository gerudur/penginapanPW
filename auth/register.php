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

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="text-center mb-4">
            <div class="auth-icon">📝</div>
            <h3 class="mb-1">Buat Akun</h3>
            <p class="text-muted mb-0">Daftar untuk mulai memesan kamar</p>
        </div>

        <form method="POST">

            <div class="mb-3">
                <div class="form-floating">
                    <input type="text" name="nama" id="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" placeholder="Nama lengkap" value="<?= htmlspecialchars($nama) ?>">
                    <label for="nama">Nama lengkap</label>
                </div>
                <?php if (isset($errors['nama'])) { ?><div class="text-danger small mt-1"><?= $errors['nama'] ?></div><?php } ?>
            </div>

            <div class="mb-3">
                <div class="form-floating">
                    <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
                    <label for="email">Email</label>
                </div>
                <?php if (isset($errors['email'])) { ?><div class="text-danger small mt-1"><?= $errors['email'] ?></div><?php } ?>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <div class="form-floating">
                        <input type="password" name="password" id="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Password">
                        <label for="password">Password (min. 6 karakter)</label>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password">Lihat</button>
                </div>
                <?php if (isset($errors['password'])) { ?><div class="text-danger small mt-1"><?= $errors['password'] ?></div><?php } ?>
            </div>

            <div class="mb-4">
                <div class="input-group">
                    <div class="form-floating">
                        <input type="password" name="konfirmasi" id="konfirmasi" class="form-control <?= isset($errors['konfirmasi']) ? 'is-invalid' : '' ?>" placeholder="Ulangi password">
                        <label for="konfirmasi">Ulangi password</label>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="konfirmasi">Lihat</button>
                </div>
                <?php if (isset($errors['konfirmasi'])) { ?><div class="text-danger small mt-1"><?= $errors['konfirmasi'] ?></div><?php } ?>
                <div id="info-konfirmasi" class="small mt-1"></div>
            </div>

            <button type="submit" name="register" class="btn btn-dark w-100 py-2">Daftar</button>
        </form>

        <p class="text-center mt-4 mb-0">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>

    </div>
</div>

<?php include '../includes/footer.php'; ?>