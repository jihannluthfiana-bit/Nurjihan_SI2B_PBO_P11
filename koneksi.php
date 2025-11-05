<?php
class database
{
    // Properti untuk detail koneksi database
    var $host     = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop2"; // <-- DISESUAIKAN: belajar_oop2
    var $koneksi  = "";

    // Constructor untuk membuat koneksi database
    function __construct()
    {
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        if (mysqli_connect_errno()) {
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }

    // ------------------- FUNGSI UNTUK TB_BARANG -------------------
    // Fungsi untuk menampilkan semua data barang, bisa juga untuk pencarian
    function tampil_data($cari = null)
    {
        $sql = "SELECT * FROM tb_barang";
        if ($cari) {
            // Logika pencarian berdasarkan nama_barang
            $sql .= " WHERE nama_barang LIKE '%$cari%'";
        }
        $data = mysqli_query($this->koneksi, $sql);
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) {
            $hasil[] = $row;
        }
        return $hasil;
    }

    // Fungsi untuk menambah data barang baru
    function tambah_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual)
    {
        mysqli_query($this->koneksi, "INSERT INTO tb_barang VALUES ('$id_barang','$nama_barang','$stok','$harga_beli','$harga_jual')");
    }

    // Fungsi untuk mengambil data barang berdasarkan id (untuk edit atau cetak satuan)
    function tampil_edit_data($id_barang)
    {
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE id_barang='$id_barang' OR kd_barang='$id_barang'");
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) {
            $hasil[] = $row;
        }
        return $hasil;
    }

    // Fungsi untuk mengupdate data barang
    function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual)
    {
        mysqli_query($this->koneksi, "UPDATE tb_barang SET nama_barang='$nama_barang',stok='$stok',harga_beli='$harga_beli',harga_jual='$harga_jual' WHERE id_barang='$id_barang'");
    }

    // Fungsi untuk menghapus data barang
    function delete_data($id_barang)
    {
        mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
    }

    // Fungsi untuk mendapatkan kode barang maksimum
    function kode_barang()
    {
        $data = mysqli_query($this->koneksi, "SELECT MAX(kd_barang) AS kd_barang FROM tb_barang");
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) {
            $hasil[] = $row;
        }
        return $hasil;
    }

    // ------------------- FUNGSI UNTUK TB_CUSTOMER -------------------
    function tampil_customer($cari = null)
    {
        $sql = "SELECT * FROM tb_customer";
        if ($cari) { $sql .= " WHERE nama_customer LIKE '%$cari%'"; }
        $data = mysqli_query($this->koneksi, $sql);
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) { $hasil[] = $row; }
        return $hasil;
    }

    function tambah_customer($id, $nik, $nama, $jenis_kelamin, $alamat, $telepon, $email, $pass)
    {
        $query = "INSERT INTO tb_customer VALUES ('$id', '$nik', '$nama', '$jenis_kelamin', '$alamat', '$telepon', '$email', '$pass')";
        mysqli_query($this->koneksi, $query);
    }
    
    function tampil_edit_customer($id)
    {
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_customer WHERE id_customer='$id'");
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) { $hasil[] = $row; }
        return $hasil;
    }

    function edit_customer($id, $nik, $nama, $jenis_kelamin, $alamat, $telepon, $email, $pass)
    {
        $query = "UPDATE tb_customer SET nik_customer='$nik', nama_customer='$nama', jenis_kelamin='$jenis_kelamin', 
                  alamat_customer='$alamat', telepon_customer='$telepon', email_customer='$email', 
                  pass_customer='$pass' WHERE id_customer='$id'";
        mysqli_query($this->koneksi, $query);
    }
    
    function delete_customer($id)
    {
        mysqli_query($this->koneksi, "DELETE FROM tb_customer WHERE id_customer='$id'");
    }

    // ------------------- FUNGSI UNTUK TB_SUPPLIER -------------------
    function tampil_supplier($cari = null)
    {
        $sql = "SELECT * FROM tb_supplier";
        if ($cari) { $sql .= " WHERE nama_supplier LIKE '%$cari%'"; }
        $data = mysqli_query($this->koneksi, $sql);
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) { $hasil[] = $row; }
        return $hasil;
    }

    function tambah_supplier($id, $nama, $alamat, $telepon, $email, $pass)
    {
        $query = "INSERT INTO tb_supplier VALUES ('$id', '$nama', '$alamat', '$telepon', '$email', '$pass')";
        mysqli_query($this->koneksi, $query);
    }

    function tampil_edit_supplier($id)
    {
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_supplier WHERE id_supplier='$id'");
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) { $hasil[] = $row; }
        return $hasil;
    }

    function edit_supplier($id, $nama, $alamat, $telepon, $email, $pass)
    {
        $query = "UPDATE tb_supplier SET nama_supplier='$nama', alamat_supplier='$alamat', 
                  telepon_supplier='$telepon', email_supplier='$email', pass_supplier='$pass' 
                  WHERE id_supplier='$id'";
        mysqli_query($this->koneksi, $query);
    }

    function delete_supplier($id)
    {
        mysqli_query($this->koneksi, "DELETE FROM tb_supplier WHERE id_supplier='$id'");
    }
}
?>