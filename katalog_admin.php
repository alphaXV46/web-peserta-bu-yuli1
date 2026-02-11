<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php?pesan=belum_login");
    exit();
}


if (isset($_POST['tambah'])) {
    $kode = $_POST['kode'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    
    $path = "./gambar_katalog/";
    if (!file_exists($path)) mkdir($path, 0777, true);

    if (move_uploaded_file($tmp, $path.$gambar)) {
        mysqli_query($koneksi, "INSERT INTO katalog VALUES ('$kode', '$judul', '$gambar', '$deskripsi')");
        header("location:katalog_admin.php?pesan=sukses");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Katalog | Panel Admin SMKN 1 CIBINONG</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f4f1ea; --accent: #2c3e50; --white: #ffffff; --blue: #3498db; --red: #e74c3c; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); padding: 40px; }
        .admin-container { max-width: 1100px; margin: auto; }
        
        .flex-row { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
        .card { background: var(--white); padding: 25px; border-radius: 20px; border: 1px solid #e0ddd5; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        
        input, textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px; }
        .btn-save { width: 100%; padding: 12px; background: var(--accent); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fdfdfb; border-bottom: 2px solid #f4f1ea; font-size: 12px; color: var(--accent); }
        td { padding: 15px; border-bottom: 1px solid #f4f1ea; vertical-align: middle; }

        
        .info-trigger { cursor: pointer; transition: 0.3s; }
        .info-trigger:hover { opacity: 0.7; }
        
        .img-table { width: 80px; height: 50px; object-fit: cover; border-radius: 8px; cursor: pointer; }

        .action-group { display: flex; gap: 8px; }
        .btn-action { padding: 8px 14px; border-radius: 8px; font-size: 11px; font-weight: 700; text-decoration: none; color: white !important; transition: 0.3s; border: none; cursor: pointer; }
        .btn-edit { background-color: var(--blue); }
        .btn-delete { background-color: var(--red); }

     
        .modal { display: none; position: fixed; z-index: 999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); align-items: center; justify-content: center; padding: 20px; }
        .modal-content { background-color: white; padding: 30px; border-radius: 20px; max-width: 500px; width: 100%; position: relative; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .close-modal { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #aaa; }
        .modal-body img { width: 100%; border-radius: 10px; margin-bottom: 15px; }

        .admin-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e0ddd5; display: flex; justify-content: space-between; font-size: 13px; color: #95a5a6; }
    </style>
</head>
<body>

<div class="admin-container">
    <?php include 'navbar_admin.php'; ?>

    <div class="flex-row">
        <div class="card">
            <h3>Tambah Katalog</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="text" name="kode" placeholder="Kode Lomba" required>
                <input type="text" name="judul" placeholder="Judul Lomba" required>
                <textarea name="deskripsi" placeholder="Deskripsi Lengkap..." rows="5" required></textarea>
                <input type="file" name="gambar" required>
                <button type="submit" name="tambah" class="btn-save">SIMPAN DATA</button>
            </form>
        </div>

        <div class="card">
            <h3>Daftar Katalog</h3>
            <table>
                <thead>
                    <tr>
                        <th>Banner</th>
                        <th>Info Lomba</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $query = mysqli_query($koneksi, "SELECT * FROM katalog");
                    while($k = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td>
                            <img src="gambar_katalog/<?= $k['gambar']; ?>" class="img-table" 
                                 onclick="showDetail('<?= $k['judul']; ?>', '<?= $k['deskripsi']; ?>', 'gambar_katalog/<?= $k['gambar']; ?>')">
                        </td>
                        <td class="info-trigger" onclick="showDetail('<?= $k['judul']; ?>', '<?= $k['deskripsi']; ?>', 'gambar_katalog/<?= $k['gambar']; ?>')">
                            <div style="font-weight: 700; color: var(--accent);"><?= $k['judul']; ?></div>
                            <div style="font-size: 11px; color: #999;">Klik untuk detail deskripsi</div>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="katalog_edit.php?kode=<?= $k['kode']; ?>" class="btn-action btn-edit">EDIT</a>
                                <a href="katalog_hapus.php?kode=<?= $k['kode']; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus?')">HAPUS</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="infoModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-body" id="modalBody">
            </div>
    </div>
</div>

<script>
    function showDetail(judul, deskripsi, gambar) {
        const modal = document.getElementById('infoModal');
        const body = document.getElementById('modalBody');
        
        body.innerHTML = `
            <img src="${gambar}">
            <h2 style="color:#2c3e50; margin-bottom:10px;">${judul}</h2>
            <p style="color:#666; font-size:14px; line-height:1.6;">${deskripsi}</p>
        `;
        
        modal.style.display = "flex";
    }

    function closeModal() {
        document.getElementById('infoModal').style.display = "none";
    }

   
    window.onclick = function(event) {
        if (event.target == document.getElementById('infoModal')) {
            closeModal();
        }
    }
</script>

</body>
</html>