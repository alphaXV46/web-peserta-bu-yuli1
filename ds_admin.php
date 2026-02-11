<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php?pesan=belum_login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f4f1ea; --accent: #2c3e50; --white: #ffffff; --text: #4a4a4a; --blue: #3498db; --red: #e74c3c; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: var(--text); padding: 40px; }
        .admin-container { max-width: 1100px; margin: auto; }
        
        
        .table-card { background: var(--white); border-radius: 20px; padding: 30px; border: 1px solid #e0ddd5; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .table-card h2 { margin-bottom: 25px; color: var(--accent); font-weight: 700; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fdfdfb; color: var(--accent); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #f4f1ea; }
        td { padding: 15px; border-bottom: 1px solid #f4f1ea; font-size: 14px; vertical-align: middle; }
        
        
        .badge { display: inline-block; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; color: #ffffff !important; text-transform: uppercase; }
        .bg-web { background-color: #3498db; }
        .bg-mobile { background-color: #f39c12; }
        .bg-games { background-color: #e74c3c; }
        .bg-server { background-color: #27ae60; }
        .bg-cyber { background-color: #8e44ad; }
        .bg-default { background-color: #95a5a6; }

        
        .action-group { display: flex; gap: 8px; }
        
        .btn-action {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            color: white !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-edit { background-color: var(--blue); }
        .btn-edit:hover { background-color: #2980b9; transform: translateY(-2px); }

        .btn-delete { background-color: var(--red); }
        .btn-delete:hover { background-color: #c0392b; transform: translateY(-2px); }

        .alert { padding: 15px; background: #dcfce7; color: #15803d; border-radius: 10px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #bbf7d0; }

        
        .admin-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e0ddd5; display: flex; justify-content: space-between; align-items: center; color: #95a5a6; font-size: 13px; }
        .status-indicator { width: 8px; height: 8px; background-color: #27ae60; border-radius: 50%; display: inline-block; margin-right: 5px; }
    </style>
</head>
<body>

<div class="admin-container">
    <?php include 'navbar_admin.php'; ?>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'update_berhasil') : ?>
        <div class='alert'>✅ Data peserta berhasil diperbarui!</div>
    <?php endif; ?>
    
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_berhasil') : ?>
        <div class='alert' style="background:#fee2e2; color:#b91c1c; border-color:#fecaca;">🗑️ Data peserta telah dihapus.</div>
    <?php endif; ?>

    <div class="table-card">
        <h2>Daftar Peserta Lomba</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS / Nama</th>
                    <th>Kontak</th>
                    <th>Kategori Lomba</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM peserta");
                while($d = mysqli_fetch_array($data)){
                    
                    $kat = $d['kategori_lomba'];
                    $warna = "bg-default";
                    if(stripos($kat, 'Web') !== false) $warna = "bg-web";
                    elseif(stripos($kat, 'Mobile') !== false) $warna = "bg-mobile";
                    elseif(stripos($kat, 'Game') !== false) $warna = "bg-games";
                    elseif(stripos($kat, 'Server') !== false) $warna = "bg-server";
                    elseif(stripos($kat, 'Cyber') !== false) $warna = "bg-cyber";
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <div style="font-weight: 700; color: var(--accent);"><?= strtoupper($d['nama']); ?></div>
                        <div style="font-size: 12px; color: #999;">NIS: <?= $d['nis']; ?></div>
                    </td>
                    <td>
                        <div style="font-size: 13px;"><?= $d['email']; ?></div>
                        <div style="font-size: 12px; color: #777;"><?= $d['no_telp']; ?></div>
                    </td>
                    <td><span class="badge <?= $warna; ?>"><?= $kat; ?></span></td>
                    <td align="center">
                        <div class="action-group">
                            <a href="edit.php?nis=<?= $d['nis']; ?>" class="btn-action btn-edit">
                                EDIT
                            </a>
                            <a href="hapus.php?nis=<?= $d['nis']; ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Yakin ingin menghapus peserta ini?')">
                                HAPUS
                            </a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <footer class="admin-footer">
        <div>
            <span class="status-indicator"></span>
            Sistem Terkoneksi: <strong>Database Aktif</strong>
        </div>
        <div>
            &copy; 2026 <strong>Lomba SMKN 1 CIBINONG</strong> Panel Admin
        </div>
    </footer>
</div>

</body>
</html>