<?php
include 'config/koneksi.php';

$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email = 'admin@mail.com'");

if (mysqli_num_rows($cek) > 0) {
    die("Seeder sudah pernah dijalankan");
}

$password = password_hash("password", PASSWORD_DEFAULT);

mysqli_query($koneksi, "INSERT INTO users (name, email, password, role)
    VALUES ('Admin', 'admin@mail.com', '$password', 'admin')");

mysqli_query($koneksi, "INSERT INTO users (name, email, password, role)
    VALUES ('User Demo', 'user@mail.com', '$password', 'user')");

echo "Seeder selesai";