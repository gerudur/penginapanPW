<?php
include '../config/koneksi.php';
include '../includes/auth.php';

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {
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

<?php if ($error != "") { ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="POST" style="max-width: 400px;">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button type="submit" name="login" class="btn btn-primary">Login</button>
</form>

<?php include '../includes/footer.php'; ?>