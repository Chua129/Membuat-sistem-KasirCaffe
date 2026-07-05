<?php
include 'koneksi.php'; session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM menu WHERE id=$id");
$data = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_menu']; $kategori = $_POST['kategori']; $harga = $_POST['harga']; $stok = $_POST['stok'];
    mysqli_query($koneksi, "UPDATE menu SET nama_menu='$nama', kategori='$kategori', harga='$harga', stok='$stok' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Menu</title><link rel="stylesheet" href="style.css"></head>
<body>
    <h2>Edit Menu</h2>
    <div class="form-container">
        <form action="" method="POST">
            <div class="form-group"><label>Nama Menu</label><input type="text" name="nama_menu" class="form-control" value="<?= htmlspecialchars($data['nama_menu']); ?>" required></div>
            <div class="form-group"><label>Kategori</label><select name="kategori" class="form-control"><option value="Minuman" <?= $data['kategori'] == 'Minuman' ? 'selected' : ''; ?>>Minuman</option><option value="Makanan" <?= $data['kategori'] == 'Makanan' ? 'selected' : ''; ?>>Makanan</option></select></div>
            <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required></div>
            <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required></div>
            <button type="submit" name="update" class="btn btn-edit">Update</button><a href="index.php" class="btn-link">Batal</a>
        </form>
    </div>
</body>
</html>