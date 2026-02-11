<?php
include 'koneksi.php';
$kode = $_GET['kode'];
$edit = mysqli_query($koneksi, "SELECT * FROM katalog WHERE kode='$kode'");
$d = mysqli_fetch_array($edit);

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_baru = $_FILES['gambar']['name'];

    if($gambar_baru != ""){
        
        unlink("./gambar_katalog/".$d['gambar']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "./gambar_katalog/".$gambar_baru);
        $file_final = $gambar_baru;
    } else {
        $file_final = $_POST['gambar_lama'];
    }

    mysqli_query($koneksi, "UPDATE katalog SET judul='$judul', gambar='$file_final', deskripsi='$deskripsi' WHERE kode='$kode'");
    header("location:katalog_admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Katalog</title>
    <style>
        body { font-family: sans-serif; background: #f4f1ea; display: flex; justify-content: center; padding: 50px; }
        .box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ddd; }
        button { width: 100%; padding: 10px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Edit Katalog</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?php echo $d['gambar']; ?>">
            <label>Judul:</label>
            <input type="text" name="judul" value="<?php echo $d['judul']; ?>" required>
            <label>Deskripsi:</label>
            <textarea name="deskripsi" rows="5"><?php echo $d['deskripsi']; ?></textarea>
            <label>Ganti Gambar (Kosongkan jika tidak diubah):</label>
            <input type="file" name="gambar">
            <button type="submit" name="update">UPDATE DATA</button>
            <a href="katalog_admin.php" style="display:block; text-align:center; margin-top:10px; color:#888;">Batal</a>
        </form>
    </div>
</body>
</html>