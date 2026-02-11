<?php
include 'koneksi.php';

$nis_lama = $_GET['nis'];
$data = mysqli_query($koneksi, "SELECT * FROM peserta WHERE nis='$nis_lama'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Peserta</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f4f1ea; --accent: #2c3e50; --white: #ffffff; }
        body { background-color: var(--bg); font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; padding: 40px; }
        .form-container { max-width: 500px; width: 100%; background: var(--white); padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        h2 { color: var(--accent); margin-bottom: 25px; text-align: center; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        input, select { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd; }
        .btn-update { width: 100%; padding: 15px; background: var(--accent); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; margin-top: 20px; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Data Peserta</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="nis_lama" value="<?php echo $d['nis']; ?>">

        <div class="input-group">
            <label>NIS</label>
            <input type="text" name="nis" value="<?php echo $d['nis']; ?>" required>
        </div>
        <div class="input-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo $d['nama']; ?>" required>
        </div>
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $d['email']; ?>" required>
        </div>
        <div class="input-group">
            <label>No. Telp</label>
            <input type="text" name="no_telp" value="<?php echo $d['no_telp']; ?>" required>
        </div>
        <div class="input-group">
            <label>Kategori Lomba</label>
            <select name="kategori_lomba" required>
                <option value="Web Development" <?php if($d['kategori_lomba']=="Web Development") echo "selected"; ?>>Web Development</option>
                <option value="Mobile App" <?php if($d['kategori_lomba']=="Mobile App") echo "selected"; ?>>Mobile App</option>
                <option value="Game Design" <?php if($d['kategori_lomba']=="Game Design") echo "selected"; ?>>Game Design</option>
                <option value="Server Admin" <?php if($d['kategori_lomba']=="Server Admin") echo "selected"; ?>>Server Admin</option>
                <option value="Cyber Security" <?php if($d['kategori_lomba']=="Cyber Security") echo "selected"; ?>>Cyber Security</option>
            </select>
        </div>
        <button type="submit" class="btn-update">SIMPAN PERUBAHAN</button>
        <a href="ds_admin.php" class="btn-cancel">Batal</a>
    </form>
</div>

</body>
</html>