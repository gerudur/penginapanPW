<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_penginapan");

if (!$koneksi) {
    die("Koneksi gagal");
}