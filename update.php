<?php
include 'koneksi.php';


$nis_lama = $_POST['nis_lama'];
$nis_baru = $_POST['nis'];
$nama     = $_POST['nama'];
$email    = $_POST['email'];
$no_telp  = $_POST['no_telp'];
$kategori = $_POST['kategori_lomba'];


$query = "UPDATE peserta SET 
          nis='$nis_baru', 
          nama='$nama', 
          email='$email', 
          no_telp='$no_telp', 
          kategori_lomba='$kategori' 
          WHERE nis='$nis_lama'";

if(mysqli_query($koneksi, $query)){
    header("location:ds_admin.php?pesan=update_berhasil");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
?>