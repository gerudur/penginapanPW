<?php
include '../config/koneksi.php';
include '../includes/auth.php';

// kalau sudah login, tidak perlu login lagi
if (isset($_SESSION['user'])) {
    header("Location: " . ($_SESSION['user']['role'] == 'admin'
        ? "../admin/dashboard.php"
        : "../index.php"));
    exit;
}

$error = "";
$email = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']); // hash tidak perlu disimpan di session
        $_SESSION['user'] = $user;

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        $error = "Email atau password salah";
    }
}

include '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="text-center mb-4">
            <div class="auth-icon">🏨</div>
            <h3 class="mb-1">Selamat Datang</h3>
            <p class="text-muted mb-0">Masuk untuk memesan kamar</p>
        </div>

        <?php if (isset($_SESSION['flash'])) { ?>
            <div class="alert alert-<?= htmlspecialchars($_SESSION['flash'][0]) ?>"><?= htmlspecialchars($_SESSION['flash'][1]) ?></div>
            <?php unset($_SESSION['flash']); ?>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php } ?>

        <form method="POST">
            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
                <label for="email">Email</label>
            </div>

            <div class="input-group mb-4">
                <div class="form-floating">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password">Lihat</button>
            </div>

            <button type="submit" name="login" class="btn btn-dark w-100 py-2">Login</button>
        </form>

        <p class="text-center mt-4 mb-0">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </p>

    </div>
</div>

<?php include '../includes/footer.php'; ?>