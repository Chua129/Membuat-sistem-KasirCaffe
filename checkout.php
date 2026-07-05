<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Kalau keranjang kosong, balikin ke halaman kasir
if (empty($_SESSION['cart'])) {
    echo "<script>
            alert('Keranjang kamu masih kosong bray!');
            window.location.href = 'kasir.php';
          </script>";
    exit;
}

// Mulai kurangi stok di database berdasarkan apa yang dibeli
foreach ($_SESSION['cart'] as $id_menu => $qty) {
    // 1. Ambil stok menu saat ini
    $query_menu = mysqli_query($koneksi, "SELECT stok, nama_menu FROM menu WHERE id = $id_menu");
    $data_menu  = mysqli_fetch_assoc($query_menu);
    $stok_sekarang = $data_menu['stok'];
    $nama_menu     = $data_menu['nama_menu'];

    // 2. Hitung sisa stok setelah dikurangi orderan
    $sisa_stok = $stok_sekarang - $qty;

    if ($sisa_stok < 0) {
        echo "<script>
                alert('Waduh bray, stok untuk $nama_menu gak cukup!');
                window.location.href = 'kasir.php';
              </script>";
        exit;
    }

    // 3. Update sisa stok ke database
    mysqli_query($koneksi, "UPDATE menu SET stok = $sisa_stok WHERE id = $id_menu");
}

// Total bayar yang dikirim dari form kasir.php
$total_bayar = isset($_POST['total_bayar']) ? $_POST['total_bayar'] : 0;

// Bersihkan keranjang belanja setelah sukses diproses
$_SESSION['cart'] = [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pemesanan Sukses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

    <div class="login-container" style="max-width: 450px; text-align: center;">
        <h2 style="color: #4caf50;">Pemesanan Sukses! 🎉</h2>
        <p>Pesanan atas nama <strong><?= htmlspecialchars($_SESSION['nama_user']); ?></strong> berhasil diproses.</p>
        <hr style="border: 1px dashed #ccc; margin: 20px 0;">
        
        <div style="background: #f9f9f9; padding: 15px; border-radius: 6px; font-weight: bold; font-size: 18px; margin-bottom: 20px;">
            Total Bayar: Rp <?= number_format($total_bayar, 0, ',', '.'); ?>
        </div>

        <p style="font-size: 14px; color: #777;">Silahkan lakukan pembayaran di meja kasir utama ya bray. Terima kasih!</p>
        
        <a href="kasir.php" class="btn btn-tambah" style="display: block; text-decoration: none; margin-top: 25px; padding: 12px;">
            Kembali ke Halaman Pesan
        </a>
    </div>

</body>
</html>