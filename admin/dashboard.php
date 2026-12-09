<?php
include '../config/koneksi.php';
include_once '../includes/auth.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM room_types");
$jumlah_tipe = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM bookings");
$total_booking = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'pending'");
$booking_pending = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
$jumlah_user = mysqli_fetch_assoc($q)['total'];

include '../includes/header.php';
?>

<h3 class="mb-4">Dashboard Admin</h3>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <div>Jumlah Tipe Kamar</div>
                <h2><?= $jumlah_tipe ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <div>Total Booking</div>
                <h2><?= $total_booking ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <div>Booking Pending</div>
                <h2><?= $booking_pending ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-secondary">
            <div class="card-body">
                <div>Jumlah User</div>
                <h2><?= $jumlah_user ?></h2>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
