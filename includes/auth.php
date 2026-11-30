<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/penginapanPW');
}

function cek_login()
{
    if (!isset($_SESSION['user'])) {
        header("Location: " . BASE_URL . "/auth/login.php");
        exit;
    }
}

function cek_role($role)
{
    cek_login();
    if ($_SESSION['user']['role'] != $role) {
        http_response_code(403);
        die("Akses ditolak");
    }
}