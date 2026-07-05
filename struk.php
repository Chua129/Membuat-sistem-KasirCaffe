<?php
include 'koneksi.php';
$transaksi_id = $_GET['id'];
$transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id = $transaksi_id"));
if (!$transaksi) { die("Transaksi tidak valid bray!"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Struk #<?= $transaksi['id']; ?></title>
    <style>
        body { font-family: 'Courier New', monospace; width: 280px; margin: 0 auto; padding: 10px; font-size: 12px; }
        .text-center { text-align: center; } .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; } td { padding: 3px 0; vertical-align: top; }
        .btn-print { background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 20px; }
        @media print { .no-print { display: none; } body { margin: 0; padding: 0; } }
    </style>
</head>
<body onload="window.print();">
    <div class="text-center">
        <strong style="font-size:14px;">CAFE BRAYY COFFEE</strong><br><span>Jl. Informatika No. 3D, Pekanbaru</span>
    </div>
    <div class="line"></div>
    <table>
        <tr><td>No. Nota: #<?= $transaksi['id']; ?></td></tr>
        <tr><td>Tgl: <?= date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])); ?></td></tr>
    </table>
    <div class="line"></div>
    <table>
        <?php
        $q_detail = mysqli_query($koneksi, "SELECT dt.*, m.nama_menu FROM detail_transaksi dt JOIN menu m ON dt.menu_id = m.id WHERE dt.transaksi_id = $transaksi_id");
        while ($item = mysqli_fetch_assoc($q_detail)) { $sub = $item['jumlah'] * $item['harga_satuan'];
        ?>
            <tr><td colspan="2"><?= htmlspecialchars($item['nama_menu']); ?></td></tr>
            <tr><td><?= $item['jumlah']; ?> x Rp <?= number_format($item['harga_satuan'], 0, ',', '.'); ?></td><td class="text-right">Rp <?= number_format($sub, 0, ',', '.'); ?></td></tr>
        <?php } ?>
    </table>
    <div class="line"></div>
    <table><tr style="font-weight:bold;"><td>TOTAL</td><td class="text-right">Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.'); ?></td></tr></table>
    <div class="line"></div>
    <div class="text-center" style="margin-top:15px;"><span>Terima Kasih Atas Kunjungan Anda!</span><br><span>Jangan Lupa Bahagia brayy ☕</span></div>
    <div class="text-center no-print">
        <a href="kasir.php" class="btn-print">← Kembali ke Kasir</a>
    </div>
</body>
</html>