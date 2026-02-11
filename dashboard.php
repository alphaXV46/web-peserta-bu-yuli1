<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Lomba | LombaID</title>
    <style>
        :root {
            --bg: #f4f1ea;       
            --accent: #2c3e50;    
            --white: #ffffff;
            --text: #5a5a5a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { background-color: var(--bg); color: var(--text); line-height: 1.6; }

     
        .nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.2rem 8%; background: var(--white); 
            box-shadow: 0 2px 15px rgba(0,0,0,0.03);
            position: sticky; top: 0; z-index: 100;
        }

        .nav h2 { color: var(--accent); font-weight: 700; letter-spacing: -1px; }

        .nav ul { display: flex; gap: 2.5rem; list-style: none; align-items: center; }
        .nav a { text-decoration: none; color: var(--text); font-weight: 500; font-size: 15px; transition: 0.3s; }
        .nav a:hover { color: var(--accent); }

        .btn-login {
            background: var(--accent); color: white !important;
            padding: 0.6rem 1.8rem; border-radius: 10px; font-weight: 600 !important;
        }

      
        .container { max-width: 1100px; margin: auto; padding: 3rem 20px; }
        
        .banner { 
            width: 100%; border-radius: 25px; margin-bottom: 4rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border: 5px solid white;
        }

        .section-title {
            text-align: center; margin-bottom: 3rem; color: var(--accent);
        }

     
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .card {
            background: var(--white); border-radius: 20px; overflow: hidden;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border: 1px solid #e0ddd5;
            display: flex; flex-direction: column;
        }

        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); }
        
        .card img { width: 100%; height: 200px; object-fit: cover; }

        .card-body { padding: 1.8rem; text-align: center; flex-grow: 1; }
        .card-body h3 { color: var(--accent); font-size: 20px; margin-bottom: 0.5rem; }
        
        .btn-view {
            display: block; background: #f8f9fa; color: var(--accent);
            text-decoration: none; padding: 1rem; margin: 0 1.8rem 1.8rem;
            border-radius: 12px; font-weight: 700; font-size: 0.85rem; 
            text-align: center; transition: 0.3s;
            border: 1px solid #eee;
        }

        .btn-view:hover { background: var(--accent); color: white; border-color: var(--accent); }

.main-footer {
    background-color: var(--accent); 
    color: #ecf0f1;
    padding: 60px 20px 20px;
    margin-top: 80px;
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 40px;
}

.footer-about h2 {
    color: var(--white);
    font-size: 24px;
    margin-bottom: 15px;
    font-weight: 800;
}

.footer-about p {
    color: #bdc3c7;
    font-size: 14px;
    line-height: 1.8;
}

.footer-links h3 {
    color: var(--white);
    font-size: 18px;
    margin-bottom: 20px;
}

.footer-links ul {
    list-style: none;
}

.footer-links ul li {
    margin-bottom: 10px;
}

.footer-links ul li a {
    color: #bdc3c7;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.footer-links ul li a:hover {
    color: var(--white);
    padding-left: 5px;
}

.footer-bottom {
    max-width: 1200px;
    margin: 40px auto 0;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: #7f8c8d;
}

.social-icons {
    display: flex;
    gap: 15px;
}

.social-icons a {
    color: white;
    text-decoration: none;
    opacity: 0.7;
    transition: 0.3s;
}

.social-icons a:hover {
    opacity: 1;
}

@media (max-width: 768px) {
    .footer-content { grid-template-columns: 1fr; text-align: center; }
    .footer-bottom { flex-direction: column; gap: 15px; }
}
    
    </style>
</head>
<body>

<nav class="nav">
    <h2>🏆 Daftar Lomba SMKN 1 CIBINONG</h2>
    <ul>
        <li><a href="dashboard.php">Beranda</a></li>
        
        <li><a href="login.php" class="btn-login">Login Admin</a></li>
    </ul>
</nav>

<main class="container">
    <img src="gambar/BANNERYT.png" alt="Banner" class="banner">

    <h2 class="section-title">Pilih Cabang Lomba</h2>

    <div class="grid">
        <?php
        $lomba = [
            ['Web Development', 'web dev.jpeg', 'web development.php'],
            ['Mobile App', 'mobile app.jpeg', 'mobile app.php'],
            ['Games Design', 'games.jpeg', 'games.php'],
            ['Server Admin', 'serveradminis.jpeg', 'administrasi server.php'],
            ['Cyber Security', 'CYBER .jpeg', 'cyber security.php']
        ];

        foreach ($lomba as $item) {
            echo "
            <div class='card'>
                <img src='gambar/{$item[1]}' alt='{$item[0]}'>
                <div class='card-body'>
                    <h3>{$item[0]}</h3>
                </div>
                <a href='deskripsi/{$item[2]}' class='btn-view'>LIHAT DETAIL</a>
            </div>";
        }
        ?>
    </div>
</main>
<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-about">
            <h2>LOMBA SMKN 1 CIBINONG</h2>
            <p>Wadah kreativitas siswa dalam bidang teknologi informasi. Kami berkomitmen untuk membangun generasi digital yang kompetitif dan siap menghadapi tantangan industri masa depan.</p>
        </div>

        <div class="footer-links">
            <h3>Navigasi</h3>
            <ul>
                <li><a href="dashboard.php">Beranda</a></li>
                
                <li><a href="daftar.php">Pendaftaran</a></li>
                
            </ul>
        </div>

        <div class="footer-links">
            <h3>Hubungi Kami</h3>
            <ul>
                <li><a href="">📧 info@lombasmkn1cibinong.com</a></li>
                <li><a href="">📞 085814155531</a></li>
                <li><a href="">📍 Cibinong, Indonesia</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="copyright">
            &copy; 2026 <strong>Lomba Project</strong>. All rights reserved.
        </div>
        <div class="social-icons">
            <a href="login.php" style="font-size: 12px; color: rgba(255,255,255,0.3);">Portal Admin</a>
        </div>
    </div>
</footer>
</body>
</html>