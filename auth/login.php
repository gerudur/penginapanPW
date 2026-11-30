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

<h3>Login</h3>

<?php if (isset($_SESSION['flash'])) { ?>
    <div class="alert alert-<?= $_SESSION['flash'][0] ?>"><?= htmlspecialchars($_SESSION['flash'][1]) ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php } ?>

<?php if ($error != "") { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<form method="POST" style="max-width: 400px;">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button type="submit" name="login" class="btn btn-primary">Login</button>
    <a href="register.php" class="btn btn-link">Belum punya akun?</a>
</form>

<?php include '../includes/footer.php'; ?>