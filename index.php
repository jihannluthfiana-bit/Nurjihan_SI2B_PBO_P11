<?php
include 'koneksi.php';
$db = new database();

// Cek apakah ada parameter pencarian (cari)
$cari = isset($_GET['cari']) ? $_GET['cari'] : null;

// Memanggil tampil_data dengan parameter pencarian
$data_barang = $db->tampil_data($cari);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Barang</title>
</head>
<body>
    <h3>Beranda Data Barang Data Customer Data Supplier Layout</h3>
    <a href="index.php">Data Barang</a> | 
    <a href="tampil_customer.php">Data Customer</a> | 
    <a href="tampil_supplier.php">Data Supplier</a>
    <hr>
    
    <a href="tambah_data.php"><button>Tambah Data</button></a>
    <a href="cetak.php" target="_BLANK"><button>Print Data Barang</button></a>
    
    <form method="get" style="display:inline-block; margin-left:20px;">
        <input type="text" name="cari" placeholder="Cari Nama Barang" value="<?php echo htmlspecialchars($cari); ?>">
        <input type="submit" value="Cari">
    </form>
    
    <table border="1" style="width:100%; margin-top: 10px;">
        <tr>
            <th>No/Kode Barang</th>
            <th>Barang</th>
            <th>Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Action</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($data_barang as $row) : ?>
            <tr>
                <td><?php echo $no++; ?>/<?php echo $row['kd_barang']; ?></td>
                <td><?php echo $row['nama_barang']; ?></td>
                <td><?php echo $row['stok']; ?></td>
                <td><?php echo $row['harga_beli']; ?></td>
                <td><?php echo $row['harga_jual']; ?></td>
                <td>
                    <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>&action=edit">Edit</a>
                    <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>&action=delete">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <?php if ($cari) : ?>
        <p>Hasil Pencarian : <?php echo htmlspecialchars($cari); ?></p>
    <?php endif; ?>

    <hr>
    
    <form method="get" action="cetak_satuan.php" target="_BLANK" style="margin-top: 10px;">
        <input type="text" name="kd_barang" placeholder="Masukkan Kode Barang">
        <input type="submit" value="Print Satuan Barang">
    </form>
    
    <a href="keluar.php">Keluar Aplikasi</a>
</body>
</html>