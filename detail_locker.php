<?php
include "koneksi.php";

// Mengambil ID lokasi dari URL 
$id_lokasi = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 1;

// Query mengambil data langsung dari tabel 'locker' untuk ketiga loker
$query_l01 = mysqli_query($conn, "SELECT status FROM locker WHERE locker_id = 'L01'");
$data_l01 = mysqli_fetch_assoc($query_l01);

$query_l02 = mysqli_query($conn, "SELECT status FROM locker WHERE locker_id = 'L02'");
$data_l02 = mysqli_fetch_assoc($query_l02);

$query_l03 = mysqli_query($conn, "SELECT status FROM locker WHERE locker_id = 'L03'");
$data_l03 = mysqli_fetch_assoc($query_l03);

// Mengonversi status dari database ke variabel tampilan
$status_01 = isset($data_l01['status']) ? $data_l01['status'] : 'kosong';
$status_02 = isset($data_l02['status']) ? $data_l02['status'] : 'kosong';
$status_03 = isset($data_l03['status']) ? $data_l03['status'] : 'kosong';

// Perhitungan statistik otomatis berdasarkan status loker saat ini
$total_terisi = 0;
$total_kosong = 0;

$status_list = [$status_01, $status_02, $status_03];
foreach ($status_list as $s) {
    if ($s == 'berisi') {
        $total_terisi++;
    } else {
        $total_kosong++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Unit Locker - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    
    <style>
        .role-selector-container {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 9999;
            font-family: 'Poppins', sans-serif;
            text-align: left;
        }
        .role-select {
            padding: 8px 15px;
            border-radius: 20px;
            border: 1px solid #ddd;
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 170px;
        }
    </style>
</head>
<body>

<div class="role-selector-container">
    <label style="display: block; font-size: 12px; font-weight: 600; color: #555; margin-bottom: 5px;">Pilih Akses Sebagai:</label>
    <select class="role-select" onchange="redirectRole(this.value)">
        <option value="pengirim" selected>Pengirim</option>
        <option value="penerima">Penerima</option>
        <option value="kurir">Kurir</option>
    </select>
</div>

<div class="container">
    <h2 class="header-title">Silahkan Pilih Unit Locker</h2>

    <div class="stat-container">
        <div class="stat-card">
            <div class="stat-icon-circle bg-red-soft">
                <img src="https://cdn-icons-png.flaticon.com/512/2889/2889676.png" alt="Locked" width="30">
            </div>
            <div class="stat-info">
                <span class="stat-label">Locker Terpakai</span>
                <span class="stat-value"><?= $total_terisi ?></span>
                <span class="stat-desc">Locker sedang digunakan</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-circle bg-green-soft">
                <img src="https://cdn-icons-png.flaticon.com/512/2889/2889610.png" alt="Unlocked" width="30">
            </div>
            <div class="stat-info">
                <span class="stat-label">Locker Kosong</span>
                <span class="stat-value"><?= $total_kosong ?></span>
                <span class="stat-desc">Locker siap digunakan</span>
            </div>
        </div>
    </div>

    <div class="locker-wrapper">
        <?php 
            $link_01 = ($status_01 == 'kosong') ? "form_sewa.php?id=$id_lokasi&unit=01" : "#";
        ?>
        <a href="<?= $link_01 ?>" class="locker-card unit-besar <?= $status_01 ?>">
            <h1>01</h1>
            <div class="status-badge">
                <span class="dot <?= ($status_01 == 'kosong') ? 'dot-green' : 'dot-red' ?>"></span>
                <?= ucfirst($status_01) ?>
            </div>
            <div class="label-unit">UNIT BESAR</div>
        </a>

        <div class="unit-kecil-container">
            <?php 
                $link_02 = ($status_02 == 'kosong') ? "form_sewa.php?id=$id_lokasi&unit=02" : "#";
            ?>
            <a href="<?= $link_02 ?>" class="locker-card unit-kecil <?= $status_02 ?>">
                <h1>02</h1>
                <div class="status-badge">
                    <span class="dot <?= ($status_02 == 'kosong') ? 'dot-green' : 'dot-red' ?>"></span>
                    <?= ucfirst($status_02) ?>
                </div>
                <div class="label-unit">UNIT KECIL</div>
            </a>

            <?php 
                $link_03 = ($status_03 == 'kosong') ? "form_sewa.php?id=$id_lokasi&unit=03" : "#";
            ?>
            <a href="<?= $link_03 ?>" class="locker-card unit-kecil <?= $status_03 ?>">
                <h1>03</h1>
                <div class="status-badge">
                    <span class="dot <?= ($status_03 == 'kosong') ? 'dot-green' : 'dot-red' ?>"></span>
                    <?= ucfirst($status_03) ?>
                </div>
                <div class="label-unit">UNIT KECIL</div>
            </a>
        </div>
    </div>
</div>

<script>
function redirectRole(role) {
    if (role === 'pengirim') {
        return;
    } else if (role === 'penerima') {
        window.location.href = 'penerima_page.php'; 
    } else if (role === 'kurir') {
        window.location.href = 'kurir_page.php';
    }
}
</script>

</body>
</html>