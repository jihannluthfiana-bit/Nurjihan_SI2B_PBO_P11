<?php
include 'koneksi.php';
$db = new database();

// Ambil kode barang dari URL
$kd_barang = $_GET['kd_barang'] ?? null;
$data_barang = [];

if ($kd_barang) {
    // Memanggil fungsi tampil_edit_data yang bisa menerima kd_barang
    $data_barang = $db->tampil_edit_data($kd_barang);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Detail Barang</title>
</head>
<body onload="window.print()">
    <h2>Laporan Detail Barang</h2>
    <?php if (count($data_barang) > 0) : ?>
        <?php $d = $data_barang[0]; ?>
        <p>Kode Barang : <?php echo $d['kd_barang']; ?></p>
        <p>Nama Barang : <?php echo $d['nama_barang']; ?></p>
        <p>Stok : <?php echo $d['stok']; ?></p>
        <p>Harga Beli : <?php echo $d['harga_beli']; ?></p>
        <p>Harga Jual : <?php echo $d['harga_jual']; ?></p>
    <?php else : ?>
        <p>Data barang dengan kode **<?php echo htmlspecialchars($kd_barang); ?>** tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>