<?php
include 'koneksi.php';
session_start();

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') { header("Location: index.php"); } 
    else { header("Location: kasir.php"); }
    exit;
}

$error = '';

if (isset($_POST['submit_login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 0) {
        echo "<script>
                alert('Username belum terdaftar bray! Bikin akun dulu gass!');
                window.location.href = 'register.php';
              </script>";
        exit;
    }

    $row = mysqli_fetch_assoc($query);
    if (password_verify($password, $row['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['nama_user'] = $row['nama_lengkap'];
        $_SESSION['role'] = $row['role'];
        
        if ($_SESSION['role'] == 'admin') {
            header("Location: index.php");
        } else {
            header("Location: kasir.php");
        }
        exit;
    } else {
        $error = "Password salah bray!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Login Kasir Kafe</title><link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <h2>Cafe Brayy ☕</h2>
        <p>Silahkan login untuk masuk ke sistem</p>

        <?php if (!empty($error)) : ?>
            <div class="alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group" style="text-align: left;"><label>Username</label><input type="text" name="username" class="form-control" required autofocus></div>
            <div class="form-group" style="text-align: left;"><label>Password</label><input type="password" name="password" class="form-control" required></div>
            <button type="submit" name="submit_login" class="btn btn-tambah" style="width: 100%; padding: 12px; margin-top: 10px;">Login bray</button>
            <div style="margin-top: 20px; font-size: 14px;"><a href="register.php" style="color: #8d6e63; font-weight: bold;">Belum punya akun? Bikin di sini</a></div>
        </form>
    </div>
</body>
</html>