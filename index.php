
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/koneksi.php';

// Memastikan pengguna sudah login
cek_login();

$keyword = trim($_GET['cari'] ?? '');

$sql = "SELECT * FROM room_types";

if ($keyword !== '') {
    $sql .= " WHERE name LIKE ? OR description LIKE ?";
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($koneksi, $sql);

if ($keyword !== '') {
    $param1 = "%$keyword%";
    $param2 = "%$keyword%";

    mysqli_stmt_bind_param($stmt, "ss", $param1, $param2);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include 'includes/header.php';
?>


<style>

/* =========================================
   1. PENGATURAN DASAR
========================================= */

* {
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

html {
    scroll-behavior: smooth;
}

body {
    background-color: #ffffff;
    color: #333;
    margin: 0;
    overflow-x: hidden;
    font-size: 15px;
    line-height: 1.6;
    font-weight: 400;
    letter-spacing: normal;
}


/* =========================================
   2. BAGIAN HERO
========================================= */

.hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    padding: 60px;
    min-height: 450px;
}

.hero-text {
    flex: 1;
    min-width: 0;
}

.hero-text h1 {
    font-size: clamp(42px, 5vw, 68px);
    line-height: 1.2;
    margin-bottom: 25px;
    color: #20481d;
    font-weight: 700;
    letter-spacing: -1px;
}

.hero p {
    font-size: 16px;
    line-height: 1.8;
    color: #3e8d38;
    max-width: 450px;
    font-weight: 400;
}

.hero-image {
    flex: 1;
    width: 45%;
    height: 430px;

    background-image: url('gambar/gambarIndex.png');
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
}

.btn-pk {
    background-color: #5f12ca;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 30px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    margin-top: 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.btn-pk:hover {
    background-color: #5f12ca88;
    transform: translateY(-3px);
}


/* =========================================
   3. BAGIAN PILIHAN KAMAR
========================================= */

.pilihan-kamar {
    width: calc(100% - 60px);
    max-width: 1450px;
    margin: 30px auto;
    padding: 55px;
    margin-top: 180px;

    background-color: #eeeeee;
    border-radius: 15px;
}


/* =========================================
   4. JUDUL DAN SEARCH BAR
========================================= */

.header-pilihan-kamar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 35px;
    margin-bottom: 40px;
}

.header-pilihan-kamar .section-title {
    flex: 1;
    margin-bottom: 0;
}

.section-title h2 {
    color: #20481d;
    font-size: 34px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 12px;
    line-height: 1.3;
    letter-spacing: normal;
}

.section-title p {
    color: #3e8d38;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 1px;
    line-height: 1.7;
    margin-bottom: 0;
}


/* SEARCH BAR */

.search-form {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 40%;
    max-width: 500px;
    flex-shrink: 0;
}

.search-form input {
    flex: 1;
    min-width: 0;
    padding: 18px 22px;

    border-radius: 50px;
    border: 1px solid #ddd;
    outline: none;

    background-color: white;
    font-size: 14px;
    font-weight: 400;

    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.search-form input:focus {
    border-color: #20481d;
}

.search-form button {
    width: 70px;
    height: 70px;
    flex-shrink: 0;

    border-radius: 50%;
    border: none;

    background-color: #5f12ca;
    color: white;

    cursor: pointer;
    font-size: 20px;

    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.search-form button:hover {
    background-color: #5f12ca88;
    transform: scale(1.05);
}


/* =========================================
   5. SUSUNAN KARTU KAMAR
========================================= */

.room-card {
    background-color: white;
    padding: 28px 22px;
    border-radius: 15px;

    min-height: 450px;
    height: 100%;

    display: flex;
    flex-direction: column;

    box-shadow: 0 5px 18px rgba(0,0,0,0.08);

    transition: transform 0.3s ease,
                box-shadow 0.3s ease;
}

.room-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.13);
}


/* NAMA KAMAR */

.room-card h3 {
    color: #060606;
    text-align: center;

    font-size: 28px;
    font-weight: 700;
    text-transform: uppercase;

    margin: 5px 0;
    line-height: 1.4;
}


/* DESKRIPSI */

.room-description {
    color: #20481d;
    text-align: center;

    font-size: 13px;
    font-weight: 600;
    letter-spacing: normal;
    line-height: 1.7;

    margin: 15px 0 25px;
}


/* GARIS PEMBATAS */

.room-divider {
    border: none;
    height: 3px;
    width: 100%;

    background-color: #000000;
    opacity: 1;

    margin: 0;
}


/* =========================================
   6. BAGIAN HARGA
========================================= */

.price-container {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;

    width: 100%;

    margin: 25px 0;
    padding: 18px 12px;

    border-radius: 10px;
}


/* LABEL HARGA */

.price-label {
    color: #20481d;
    font-size: 17px;
    font-weight: 600;
    letter-spacing: normal;
    line-height: 1.5;
}


/* NOMINAL HARGA */

.room-price {
    display: inline-block;

    max-width: 100%;
    color: #243e57;

    font-size: 23px;
    font-weight: 700;
    letter-spacing: normal;
    line-height: 1.5;

    border-radius: 8px;
}


/* =========================================
   7. KAPASITAS KAMAR
========================================= */

.room-capacity {
    color: #555;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: normal;
    line-height: 1.6;

    margin-top: -40px;
    padding: 0 12px;
}


/* =========================================
   8. TOMBOL DETAIL DAN PESAN
========================================= */

.btn-container {
    display: flex;
    align-items: center;
    justify-content: space-between;

    width: 100%;
    gap: 12px;

    margin-top: 45px;
}


/* TOMBOL */

.btn-detail {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 150px;
    height: 55px;

    padding: 2px;

    background-color: #272525f2;
    color: #ffffff;

    border-radius: 12px;
    border: none;

    text-align: center;
    text-decoration: none;

    font-size: 13px;
    font-weight: 700;
    line-height: 1.4;
    text-transform: uppercase;

    margin: 0;

    box-shadow: 0 5px 12px rgba(0,0,0,0.2);

    transition: 0.3s;
}

.btn-detail:hover {
    background-color: #323231;
    color: #3e8d38;

    transform: translateY(-4px);

    box-shadow: 0 8px 18px rgba(0,0,0,0.25);
}


/* =========================================
   9. PESAN KAMAR KOSONG
========================================= */

.empty-message {
    background-color: white;
    text-align: center;
    padding: 40px;
    border-radius: 12px;
}


/* =========================================
   10. FOOTER
========================================= */

footer {
    color: #555;
    padding: 25px 0;
    font-size: 13px;
    font-weight: 400;
}


/* =========================================
   11. RESPONSIVE TABLET
========================================= */

@media (max-width: 992px) {

    .hero {
        padding: 35px;
    }

    .hero-image {
        height: 350px;
    }

    .pilihan-kamar {
        padding: 35px;
    }

    .header-pilihan-kamar {
        gap: 20px;
    }

    .search-form {
        width: 42%;
    }

    .section-title h2 {
        font-size: 30px;
    }

    .room-card {
        padding: 25px 18px;
    }

    .room-card h3 {
        font-size: 27px;
    }

    .room-capacity {
        font-size: 16px;
    }

}


/* =========================================
   12. RESPONSIVE HP DAN TABLET KECIL
========================================= */

@media (max-width: 768px) {

    .hero {
        flex-direction: column;
        padding: 35px 25px;
        gap: 20px;
    }

    .hero-text {
        width: 100%;
    }

    .hero-text h1 {
        font-size: 38px;
    }

    .hero p {
        font-size: 15px;
    }

    .hero-image {
        width: 100%;
        height: 280px;
    }

    .pilihan-kamar {
        width: calc(100% - 30px);
        padding: 30px 20px;
    }

    .header-pilihan-kamar {
        flex-direction: column;
        align-items: stretch;
        gap: 25px;
    }

    .header-pilihan-kamar .section-title {
        text-align: center;
    }

    .section-title h2 {
        font-size: 27px;
    }

    .section-title p {
        font-size: 12px;
        letter-spacing: 1px;
    }

    .search-form {
        width: 100%;
        max-width: none;
    }

    .search-form input {
        padding: 15px;
        font-size: 13px;
    }

    .search-form button {
        width: 55px;
        height: 55px;
    }

    .room-card {
        min-height: 420px;
        padding: 25px 20px;
    }

    .room-card h3 {
        font-size: 25px;
    }

    .room-description {
        font-size: 13px;
    }

    .price-container {
        margin: 22px 0;
        padding: 17px 12px;
    }

    .price-label {
        font-size: 15px;
    }

    .room-price {
        font-size: 21px;
    }

    .room-capacity {
        font-size: 16px;
    }

}


/* =========================================
   13. RESPONSIVE HP
========================================= */

@media (max-width: 480px) {

    .hero {
        padding: 30px 20px;
    }

    .hero-text h1 {
        font-size: 32px;
    }

    .hero-image {
        height: 220px;
    }

    .pilihan-kamar {
        padding: 25px 15px;
    }

    .section-title h2 {
        font-size: 24px;
    }

    .section-title p {
        font-size: 11px;
    }

    .room-card {
        min-height: 400px;
        padding: 23px 17px;
    }

    .room-card h3 {
        font-size: 25px;
    }

    .room-description {
        font-size: 12px;
    }

    .room-capacity {
        font-size: 15px;
    }

    .btn-detail {
        flex-basis: 70px;
        width: 70px;
        height: 70px;
        font-size: 12px;
    }

}


/* =========================================
   14. HP SANGAT KECIL
========================================= */

@media (max-width: 360px) {

    .hero-text h1 {
        font-size: 27px;
    }

    .section-title h2 {
        font-size: 21px;
    }

    .room-card {
        padding: 20px 14px;
    }

    .room-card h3 {
        font-size: 22px;
    }

    .room-price {
        font-size: 18px;
    }

    .btn-detail {
        flex-basis: 65px;
        width: 65px;
        height: 65px;
        font-size: 11px;
    }

}

</style>


<!-- ==================================
     BAGIAN SAMBUTAN
================================== -->

<section class="hero">

    <div class="hero-text">

        <h1>
            Welcome to Penginapan
        </h1>

        <p>
            Temukan kamar yang nyaman dengan fasilitas
            terbaik dan harga yang sesuai dengan kebutuhan Anda
            nikmati pengalaman menginap yang tak terlupakan bersama kami
        </p>

        <button
            class="btn-pk"
            onclick="document.getElementById('pilihan-kamar').scrollIntoView({behavior: 'smooth'})"
        >
            Pilih Kamar
        </button>

    </div>

    <div class="hero-image"></div>

</section>


<!-- ==================================
     DAFTAR KAMAR
================================== -->

<section class="pilihan-kamar" id="pilihan-kamar">

    <!-- JUDUL DAN SEARCH BAR -->

    <div class="header-pilihan-kamar">

        <div class="section-title">

            <h2>PILIHAN KAMAR</h2>

            <p>
                PILIH KAMAR YANG SESUAI DENGAN KEBUTUHAN ANDA
            </p>

        </div>

        <form method="GET" class="search-form">

            <input
                type="text"
                name="cari"
                placeholder="Cari nama atau deskripsi kamar..."
                value="<?= htmlspecialchars($keyword) ?>"
            >

            <button type="submit" aria-label="Cari kamar">
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

        </form>

    </div>


    <!-- KARTU KAMAR -->

    <div class="row g-4">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($kamar = mysqli_fetch_assoc($result)): ?>

                <?php
                $id = (int) $kamar['id'];
                ?>

                <div class="col-md-6 col-lg-4">

                    <div class="room-card">

                        <h3>
                            <?= htmlspecialchars($kamar['name']) ?>
                        </h3>

                        <p class="room-description">
                            <?= htmlspecialchars($kamar['description'] ?? '') ?>
                        </p>

                        <hr class="room-divider">

                        <div class="price-container">

                            <span class="price-label">
                                Harga per malam
                            </span>

                            <span class="room-price">
                                Rp <?= number_format(
                                    $kamar['price_per_night'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </span>

                        </div>

                        <div class="room-capacity">

                            <strong>Kapasitas :</strong>
                            <?= (int) $kamar['capacity'] ?> orang

                        </div>

                        <div class="btn-container">

                            <a
                                href="detail_kamar.php?id=<?= $id ?>"
                                class="btn-detail"
                            >
                                Detail Kamar
                            </a>

                            <a
                                href="user/booking.php?room_type_id=<?= $id ?>"
                                class="btn-detail"
                            >
                                Pesan Kamar
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="empty-message">

                    <h3>Kamar Tidak Ditemukan</h3>

                    <p>
                        Silakan coba kata kunci pencarian lainnya.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- ==================================
     FOOTER
================================== -->

<footer class="text-center mt-5">

    &copy; <?= date('Y') ?> Penginapan Kami. All rights reserved.

</footer>


<?php

mysqli_stmt_close($stmt);

include 'includes/footer.php';

?>
