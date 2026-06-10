<?php
$id_sewa = isset($_GET['id']) ? $_GET['id'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Bank</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { max-width: 400px; width: 90%; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .bank-option { display: flex; align-items: center; border: 1px solid #ddd; padding: 15px; margin-bottom: 12px; border-radius: 10px; cursor: pointer; }
        .bank-option input { margin-right: 15px; }
        .btn-lanjut { width: 100%; padding: 15px; background-color: #8B0000; color: white; border: none; border-radius: 25px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h3 style="text-align: center;">Metode Pembayaran</h3>
        <form action="instruksi_bayar.php" method="POST">
            <input type="hidden" name="id_sewa" value="<?= $id_sewa; ?>">
            <label class="bank-option"><input type="radio" name="bank" value="BCA" checked> Bank BCA</label>
            <label class="bank-option"><input type="radio" name="bank" value="MANDIRI"> Bank Mandiri</label>
            <label class="bank-option"><input type="radio" name="bank" value="BRI"> Bank BRI</label>
            <button type="submit" class="btn-lanjut">LANJUT</button>
        </form>
    </div>
</body>
</html>