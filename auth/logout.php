<?php
include '../includes/auth.php';

$_SESSION = [];
session_destroy();

header("Location: ../index.php");
exit;