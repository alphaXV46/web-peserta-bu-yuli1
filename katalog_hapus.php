<?php
include 'koneksi.php';
$kode = $_GET['kode'];


$pilih = mysqli_query($koneksi, "SELECT gambar FROM katalog WHERE kode='$kode'");
$data = mysqli_fetch_array($pilih);
$nama_file = $data['gambar'];


if(file_exists("./gambar_katalog/".$nama_file)){
    unlink("./gambar_katalog/".$nama_file);
}


mysqli_query($koneksi, "DELETE FROM katalog WHERE kode='$kode'");
header("location:katalog_admin.php?pesan=hapus_berhasil");
?>