<?php

include 'config/koneksi.php';

if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    http_response_code(403);
    die("Seeder hanya boleh dijalankan dari localhost");
}

$cek = mysqli_query($koneksi, "SELECT id FROM users WHERE email = 'admin@mail.com'");

if (mysqli_num_rows($cek) > 0) {
    die("Seeder sudah pernah dijalankan");
}

$password = password_hash("password", PASSWORD_DEFAULT);

$akun = [
    ['Admin', 'admin@mail.com', 'admin'],
    ['User Demo', 'user@mail.com', 'user'],
];

$stmt = mysqli_prepare($koneksi, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");

foreach ($akun as $a) {
    mysqli_stmt_bind_param($stmt, "ssss", $a[0], $a[1], $password, $a[2]);
    mysqli_stmt_execute($stmt);
}

mysqli_stmt_close($stmt);

echo "Seeder selesai. Admin: admin@mail.com / password, User: user@mail.com / password";