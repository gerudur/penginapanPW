<?php
// cek udah login blum
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

require_once 'includes/auth.php';   // session_start() di sini, paling awal
require_once 'config/koneksi.php';  // sesuaikan dengan yang sudah ada di atas

$keyword = trim($_GET['cari'] ?? '');

$sql = "SELECT * FROM room_types";
$params = [];

if ($keyword !== '') {
    $sql .= " WHERE name LIKE ? OR description LIKE ?";
    $params = ["%$keyword%", "%$keyword%"];
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($koneksi, $sql);

if ($keyword !== '') {
    mysqli_stmt_bind_param($stmt, "ss", $params[0], $params[1]);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
include 'includes/header.php';
?>


<style>
.container-katalog {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.hero {
    background: linear-gradient(135deg, #164e63, #0e7490);
    color: white;
    padding: 45px 30px;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 30px;
}

.hero h1 {
    margin: 0 0 12px;
    font-size: 32px;
}

.form-cari {
    display: flex;
    gap: 10px;
    max-width: 550px;
    margin: 25px auto 0;
}

.form-cari input {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 8px;
}

.form-cari button {
    padding: 12px 22px;
    border: none;
    background: #f59e0b;
    color: white;
    border-radius: 8px;
    cursor: pointer;
}

.daftar-kamar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 22px;
}

.kamar {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 22px;
    background: white;
    box-shadow: 0 3px 12px rgba(0,0,0,.06);
}

.kamar h3 {
    color: #164e63;
    font-size: 23px;
}

.harga {
    color: #0e7490;
    font-size: 21px;
    font-weight: bold;
}

.fasilitas {
    color: #64748b;
    line-height: 1.8;
}

.btn-detail {
    display: block;
    text-align: center;
    background: #0e7490;
    color: white;
    text-decoration: none;
    padding: 12px;
    border-radius: 8px;
    margin-top: 18px;
}

.btn-detail:hover {
    background: #164e63;
}

@media(max-width: 600px) {
    .form-cari {
        flex-direction: column;
    }
}
</style>

<div class="container-katalog">

    <section class="hero">
        <h1>Temukan Kamar Penginapan Anda</h1>
        <p>Pilih kamar nyaman sesuai kebutuhan dan anggaran Anda.</p>

        <form method="GET" class="form-cari">
            <input
                type="text"
                name="cari"
                placeholder="Cari tipe kamar..."
                value="<?= htmlspecialchars($keyword) ?>"
            >
            <button type="submit">Cari Kamar</button>
        </form>
    </section>

    <h2>Daftar Kamar</h2>

    <div class="daftar-kamar">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($kamar = mysqli_fetch_assoc($result)): ?>

                <div class="kamar">

                    <h3>
                        <?= htmlspecialchars($kamar['name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($kamar['description'] ?? '') ?>
                    </p>

                    <p class="harga">
                        Rp <?= number_format($kamar['price_per_night'], 0, ',', '.') ?>
                        <small>/ malam</small>
                    </p>

                    <p>
                        Kapasitas: <?= (int)$kamar['capacity'] ?> orang
                    </p>

                    <p class="fasilitas">
                        <strong>Fasilitas:</strong><br>

                        <?php
                        $id = (int)$kamar['id'];

                        $fasilitas = mysqli_query(
                            $koneksi,
                            "SELECT name FROM facilities WHERE room_type_id = $id"
                        );

                        while ($f = mysqli_fetch_assoc($fasilitas)):
                        ?>
                            • <?= htmlspecialchars($f['name']) ?><br>
                        <?php endwhile; ?>
                    </p>

                    <a
                        class="btn-detail"
                        href="detail_kamar.php?id=<?= $id ?>"
                    >
                        Lihat Detail
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Kamar tidak ditemukan.</p>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>
