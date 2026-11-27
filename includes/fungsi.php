<?php

// Mengecek ketersediaan kamar berdasarkan tanggal booking
function cek_tersedia($koneksi, $room_type_id, $check_in, $check_out)
{
    // Validasi tanggal
    if (strtotime($check_in) === false || strtotime($check_out) === false) {
        return false;
    }

    if ($check_in >= $check_out) {
        return false;
    }

    // Ambil jumlah seluruh kamar
    $query = mysqli_prepare(
        $koneksi,
        "SELECT total_rooms FROM room_types WHERE id = ?"
    );

    mysqli_stmt_bind_param($query, "i", $room_type_id);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $room = mysqli_fetch_assoc($result);

    mysqli_stmt_close($query);

    if (!$room) {
        return false;
    }

    $total_rooms = (int) $room['total_rooms'];

    // Hitung booking yang tanggalnya bertabrakan
    // Booking rejected dan cancelled tidak dihitung
    $query = mysqli_prepare(
        $koneksi,
        "SELECT COUNT(*) AS jumlah
         FROM bookings
         WHERE room_type_id = ?
         AND status IN ('pending', 'confirmed', 'checked_in')
         AND check_in < ?
         AND check_out > ?"
    );

    mysqli_stmt_bind_param(
        $query,
        "iss",
        $room_type_id,
        $check_out,
        $check_in
    );

    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($query);

    $jumlah_booking = (int) $data['jumlah'];

    return $jumlah_booking < $total_rooms;
}


// Menghitung total harga berdasarkan jumlah malam
function hitung_total($koneksi, $room_type_id, $check_in, $check_out)
{
    // Validasi tanggal
    if (strtotime($check_in) === false || strtotime($check_out) === false) {
        return 0;
    }

    $tanggal_masuk = new DateTime($check_in);
    $tanggal_keluar = new DateTime($check_out);

    $jumlah_malam = $tanggal_masuk->diff($tanggal_keluar)->days;

    if ($jumlah_malam < 1) {
        return 0;
    }

    // Ambil harga kamar per malam
    $query = mysqli_prepare(
        $koneksi,
        "SELECT price_per_night FROM room_types WHERE id = ?"
    );

    mysqli_stmt_bind_param($query, "i", $room_type_id);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $room = mysqli_fetch_assoc($result);

    mysqli_stmt_close($query);

    if (!$room) {
        return 0;
    }

    $harga_per_malam = (int) $room['price_per_night'];

    return $harga_per_malam * $jumlah_malam;
}
