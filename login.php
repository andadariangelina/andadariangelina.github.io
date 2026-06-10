<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Code lama dipertahankan murni
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // PENTING: Simpan username ke session agar bisa dikenali di edit_profil.php
        $_SESSION['login'] = $data['username']; 
        $_SESSION['id_user'] = $data['id']; 

        // ==================== TAMBAHAN BARU (LENGKAP) ====================
        // 1. Simpan data role/level dari database ke dalam session
        $_SESSION['role'] = $data['role']; 

        // 2. Logika persimpangan jalan berdasarkan role/peran akun
        if ($_SESSION['role'] == 'admin') {
            // Jika role di database tertulis 'admin', belokkan ke dashboard admin
            header("location:admin_dashboard.php");
        } else {
            // Jika role tertulis 'user' (seperti akun angel, ananta, gussan), lempar ke index biasa
            header("location:index.php");
        }
        exit; // Menghentikan skrip agar pengalihan berjalan sempurna
        // =================================================================
        
        // Baris lama ini otomatis dilewati karena sudah dialihkan di atas
        header("location:index.php");
    } else {
        echo "<script>alert('Username atau Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Smart Locker</title>
    <style>
        body { font-family: sans-serif; background: linear-gradient(135deg, #8B0000, #FFD700); height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); width: 300px; }
        h2 { color: #8B0000; text-align: center; margin-top: 0; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #8B0000; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #a00000; }
        
        /* Style Tambahan untuk Tautan Registrasi */
        .register-link { text-align: center; margin-top: 20px; font-size: 13px; color: #666; }
        .register-link a { color: #8B0000; text-decoration: none; font-weight: bold; }
        .register-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
        </div>
    </div>
</body>
</html>