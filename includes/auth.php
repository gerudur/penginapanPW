<?php
session_start();

function cek_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: /penginapan_native/auth/login.php");
        exit;
    }
}

function cek_role($role) {
    cek_login();
    if ($_SESSION['user']['role'] != $role) {
        http_response_code(403);
        die("Akses ditolak");
    }
}