<?php
include 'koneksi.php'; session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_menu']; $kategori = $_POST['kategori']; $harga = $_POST['harga']; $stok = $_POST['stok'];
    mysqli_query($koneksi, "INSERT INTO menu (nama_menu, kategori, harga, stok) VALUES ('$nama', '$kategori', '$harga', '$stok')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Menu</title><link rel="stylesheet" href="style.css"></head>
<body>
    <h2>Tambah Menu Baru</h2>
    <div class="form-container">
        <form action="" method="POST">
            <div class="form-group"><label>Nama Menu</label><input type="text" name="nama_menu" class="form-control" required></div>
            <div class="form-group"><label>Kategori</label><select name="kategori" class="form-control"><option value="Minuman">Minuman</option><option value="Makanan">Makanan</option></select></div>
            <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" class="form-control" required></div>
            <div class="form-group"><label>Stok Awal</label><input type="number" name="stok" class="form-control" required></div>
            <button type="submit" name="simpan" class="btn btn-tambah" style="margin:0;">Simpan</button><a href="index.php" class="btn-link">Kembali</a>
        </form>
    </div>
</body>
</html>