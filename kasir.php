<?php
include 'koneksi.php'; session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

if (isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {
    $id = $_GET['id'];
    $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM menu WHERE id = $id"));
    if (isset($_SESSION['cart'][$id])) {
        if ($_SESSION['cart'][$id] < $cek['stok']) { $_SESSION['cart'][$id]++; }
        else { echo "<script>alert('Stok habis bray!');</script>"; }
    } else { $_SESSION['cart'][$id] = 1; }
    header("Location: kasir.php"); exit;
}
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') { unset($_SESSION['cart'][$_GET['id']]); header("Location: kasir.php"); exit; }
if (isset($_GET['aksi']) && $_GET['aksi'] == 'kosongkan') { $_SESSION['cart'] = []; header("Location: kasir.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pemesanan Cafe</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div style="display:flex; background:#efebe9; padding:10px 20px; border-radius:8px; margin-bottom:20px; align-items:center;">
        <span style="flex-grow:1;">Login sebagai: <strong><?= htmlspecialchars($_SESSION['nama_user']); ?></strong> (<?= ucfirst($_SESSION['role']); ?>) 👋</span>
        <?php if($_SESSION['role'] == 'admin'): ?><a href="index.php" class="btn btn-edit" style="margin-right:10px;">Ke Panel Menu</a><?php endif; ?>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <h2>Menu Pemesanan Cafe Brayy ☕</h2>
    <div class="kasir-container">
        <div class="panel-menu">
            <h3>Daftar Kopi & Cemilan</h3>
            <table>
                <tr><th>Menu</th><th>Harga</th><th>Stok</th><th>Pesan</th></tr>
                <?php $q = mysqli_query($koneksi, "SELECT * FROM menu WHERE stok > 0"); while ($r = mysqli_fetch_assoc($q)) { ?>
                <tr><td><strong><?= htmlspecialchars($r['nama_menu']); ?></strong></td>
                <td>Rp <?= number_format($r['harga'], 0, ',', '.'); ?></td><td><?= $r['stok']; ?></td>
                <td><a href="kasir.php?aksi=tambah&id=<?= $r['id']; ?>" class="btn btn-pilih">+ Tambah</a></td></tr>
                <?php } ?>
            </table>
        </div>
        <div class="panel-cart">
            <h3>Keranjang Belanja Kamu</h3>
            <form action="checkout.php" method="POST">
                <table>
                    <tr><th>Menu</th><th>Qty</th><th>Subtotal</th><th>Batal</th></tr>
                    <?php $total = 0; if(!empty($_SESSION['cart'])){ foreach($_SESSION['cart'] as $id_m => $qty){
                        $m = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM menu WHERE id=$id_m")); $sub = $m['harga']*$qty; $total+=$sub;
                    ?>
                    <tr><td><?= htmlspecialchars($m['nama_menu']); ?></td><td><?= $qty; ?></td><td>Rp <?= number_format($sub, 0, ',', '.'); ?></td>
                    <td><a href="kasir.php?aksi=hapus&id=<?= $m['id']; ?>" class="btn btn-danger" style="padding: 2px 8px;">x</a></td></tr>
                    <?php }} else { echo "<tr><td colspan='4' style='text-align:center;'>Keranjang kosong bray</td></tr>"; } ?>
                </table>
                <div class="total-box">Total: Rp <?= number_format($total, 0, ',', '.'); ?></div>
                <?php if ($total > 0): ?><input type="hidden" name="total_bayar" value="<?= $total; ?>"><button type="submit" class="btn btn-success">Konfirmasi Pemesanan</button><?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>