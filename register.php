<?php
include 'koneksi.php';
session_start();

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: index.php");
    } else {
        header("Location: kasir.php");
    }
    exit;
}

$pesan = '';
$status = '';

if (isset($_POST['submit_register'])) {
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $password     = $_POST['password'];
    $role         = $_POST['role'];

    // Cek apakah username sudah ada di database kasircaffe_db
    $cek_user = mysqli_query($koneksi, "SELECT username FROM user WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $status = 'error';
        $pesan  = "Username sudah terpakai bray, cari yang lain!";
    } else {
        // Hash password demi keamanan
        $password_aman = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO user (username, password, nama_lengkap, role) VALUES ('$username', '$password_aman', '$nama_lengkap', '$role')";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Akun berhasil dibuat brayy! Silahkan login.');
                    window.location.href = 'login.php';
                  </script>";
            exit;
        } else {
            $status = 'error';
            $pesan  = "Gagal mendaftarkan akun bray.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Kasir Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

    <div class="login-container">
        <h2>Daftar Akun Baru ☕</h2>
        <p>Bikin akun dulu brayy biar bisa masuk sistem</p>

        <?php if ($status == 'error') : ?>
            <div class="alert-danger"><?= $pesan; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group" style="text-align: left;">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama asli kamu" required autofocus>
            </div>
            <div class="form-group" style="text-align: left;">
                <label>Username / Email</label>
                <input type="text" name="username" class="form-control" placeholder="Buat username login" required>
            </div>
            <div class="form-group" style="text-align: left;">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Buat password" required>
            </div>
            <div class="form-group" style="text-align: left;">
                <label>Daftar Sebagai</label>
                <select name="role" class="form-control" style="width: 100%; height: 40px;" required>
                    <option value="pembeli">Pembeli / Pelanggan</option>
                    <option value="admin">Admin / Kasir</option>
                </select>
            </div>
            <button type="submit" name="submit_register" class="btn btn-tambah" style="width: 100%; padding: 12px; margin-top: 10px;">Daftar Akun Baru</button>
            
            <div style="margin-top: 20px; font-size: 14px;">
                <a href="login.php" style="color: #8d6e63; font-weight: bold;">Sudah punya akun? Login di sini</a>
            </div>
        </form>
    </div>

</body>
</html>