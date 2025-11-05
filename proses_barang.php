<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Membuat objek database
$koneksi = new database();

// Mendapatkan nilai 'action' dari parameter URL (GET)
$action = $_GET['action'];

// Logika untuk menangani berbagai aksi (action)
if ($action == "add") {
    // Aksi Tambah Data (add)
    // Memanggil fungsi tambah_data dengan data dari formulir (POST)
    $koneksi->tambah_data($_POST['kd_barang'], $_POST['nama_barang'], $_POST['stok'], $_POST['harga_beli'], $_POST['harga_jual']);
    // Mengarahkan kembali ke halaman utama
    header("location:index.php");

} elseif ($action == "edit") {
    // Aksi Edit Data (edit)
    // Mendapatkan id_barang dari parameter URL (GET)
    $id_barang = $_GET['id_barang'];
    
    // Memanggil fungsi edit_data dengan data dari formulir (POST)
    $koneksi->edit_data($id_barang, $_POST['nama_barang'], $_POST['stok'], $_POST['harga_beli'], $_POST['harga_jual']);
    // Mengarahkan kembali ke halaman utama
    header("location:index.php");

} elseif ($action == "delete") {
    // Aksi Hapus Data (delete)
    // Mendapatkan id_barang dari parameter URL (GET)
    $id_barang = $_GET['id_barang'];
    
    // Memanggil fungsi delete_data
    $koneksi->delete_data($id_barang);
    // Mengarahkan kembali ke halaman utama
    header("location:index.php");
}
?>