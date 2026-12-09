<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_penginapan");

if (!$koneksi) {
    die("Koneksi gagal");
}

mysqli_set_charset($koneksi, "utf8mb4");