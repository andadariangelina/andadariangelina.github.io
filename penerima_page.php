<?php
session_start();
include "koneksi.php";

$pesan = "";
$berhasil = false;
$data_sewa = null;

if (isset($_POST['buka_loker'])) {
    $nomor_locker   = mysqli_real_escape_string($conn, $_POST['nomor_locker']);
    $password_loker = mysqli_real_escape_string($conn, $_POST['password_loker']);
    
    // Pastikan format nomor loker konsisten menggunakan 'L' di depan (misal: L01)
    $formatted_locker = (strpos(strtoupper($nomor_locker), 'L') === false) ? 'L' . $nomor_locker : strtoupper($nomor_locker);
    
    // Cek apakah nomor loker dan password cocok, sekaligus ambil data log transaksinya
    $query = mysqli_query($conn, "SELECT p.*, r.id_transaksi, r.lokasi, r.waktu_mulai, r.waktu_selesai, r.durasi 
                                  FROM penyewaan p 
                                  JOIN riwayat_transaksi r ON p.id_sewa = r.id_sewa 
                                  WHERE p.nomor_locker = '$formatted_locker' AND p.password_loker = '$password_loker'");
    
    if (mysqli_num_rows($query) > 0) {
        $data_sewa = mysqli_fetch_assoc($query);
        $id_sewa = $data_sewa['id_sewa'];

        // 1. Update status pada tabel locker menjadi 'kosong' dan led menjadi 'hijau'
        mysqli_query($conn, "UPDATE locker SET status = 'kosong', led_status = 'hijau' WHERE locker_id = '$formatted_locker'");

        // 2. Catat waktu saat diambil oleh penerima/kurir ke tabel riwayat_transaksi
        date_default_timezone_set('Asia/Makassar'); // Sesuaikan zona waktu Anda (WITA)
        $waktu_diambil = date('Y-m-d H:i:s');
        mysqli_query($conn, "UPDATE riwayat_transaksi SET waktu_diambil = '$waktu_diambil' WHERE id_sewa = '$id_sewa'");

        $berhasil = true;
        $pesan = "Pintu Loker Unit " . $nomor_locker . " Berhasil Dibuka! Status loker kini kembali kosong.";
    } else {
        $pesan = "Nomor Unit Loker atau Password Salah! Silakan periksa kembali.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Penerima - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px 20px;
        }
        .form-container {
            max-width: 450px;
            margin: 0 auto;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            color: #8B0000;
            margin-bottom: 25px;
            font-weight: 700;
        }
        .alert-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info-box {
            background-color: #ebf8ff;
            border-left: 4px solid #3182ce;
            padding: 15px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 20px;
            font-size: 13px;
            color: #2d3748;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border 0.3s;
        }
        input:focus {
            border-color: #8B0000;
        }
        .btn-buka {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: #8B0000;
            color: white;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-buka:hover {
            background-color: #5e0000;
        }
        .btn-back {
            text-decoration: none;
            display: block;
            text-align: center;
            padding: 12px;
            background-color: #4a5568;
            color: white;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 15px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background-color: #2d3748;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Akses Penerima Paket</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert-box <?= $berhasil ? 'alert-success' : 'alert-danger'; ?>">
            <?= $pesan; ?>
        </div>
        
        <?php if ($berhasil && $data_sewa): ?>
            <div class="info-box">
                <strong>Detail Loker Disewa:</strong><br>
                - Lokasi Loker : <strong><?= $data_sewa['lokasi']; ?></strong><br>
                - No. Loker : <strong><?= str_replace('L', 'Unit ', $data_sewa['nomor_locker']); ?></strong><br>
                - Durasi Sewa : <strong><?= $data_sewa['durasi']; ?></strong><br>
                - Batas Waktu : <strong><?= $data_sewa['waktu_selesai']; ?></strong><br>
                <hr style="border: 0; border-top: 1px solid #bee3f8; margin: 8px 0;">
                <span style="color: #c53030; font-size: 11px; font-weight: 600;">
                    * Jika pengambilan barang melewati batas waktu di atas, biaya tambahan/denda akan dibebankan kepada penerima.
                </span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$berhasil): ?>
        <form action="" method="POST">
            <div class="form-group">
                <label>Nomor Unit Loker</label>
                <input type="text" name="nomor_locker" placeholder="Contoh: L01, L02, atau L03" required>
            </div>

            <div class="form-group">
                <label>Password / Kode Akses Loker</label>
                <input type="password" name="password_loker" placeholder="Masukkan password yang diberikan pengirim" required>
            </div>

            <button type="submit" name="buka_loker" class="btn-buka">BUKA PINTU LOKER</button>
        </form>
    <?php else: ?>
        <div style="text-align: center; margin-top: 10px;">
            <p style="color: #4a5568; font-size: 13px;">Silakan ambil barang Anda di dalam loker.</p>
            <a href="index.php" class="btn-back">Kembali ke Beranda</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>