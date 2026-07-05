<?php 
include 'koneksi.php'; 
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses khusus Admin brayy!'); window.location.href = 'kasir.php';</script>";
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM menu WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Admin - Manajemen Menu</title><link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="display:flex; justify-content:between; background:#efebe9; padding:10px 20px; border-radius:8px; margin-bottom:20px; align-items:center;">
        <span style="flex-grow:1;">Halo Admin, <strong><?= htmlspecialchars($_SESSION['nama_user']); ?></strong> 👑</span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <h2>Panel Manajemen Menu Kafe</h2>
    <div style="margin-bottom:15px;"><a href="kasir.php" class="nav-link">➔ Lihat Halaman Pemesanan (Kasir)</a></div>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Menu Baru</a>

    <table>
        <tr><th>No</th><th>Nama Menu</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        <?php $no = 1; $query = mysqli_query($koneksi, "SELECT * FROM menu"); while ($data = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?= $no++; ?></td><td><?= htmlspecialchars($data['nama_menu']); ?></td>
            <td>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></td><td><?= $data['stok']; ?></td>
            <td>
                <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="index.php?hapus=<?= $data['id']; ?>" class="btn btn-hapus" onclick="return confirm('Hapus item ini bray?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>