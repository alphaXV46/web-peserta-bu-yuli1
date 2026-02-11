<style>
    .admin-navbar {
        background-color: #2c3e50; 
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .nav-links {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .nav-links a {
        color: #bdc3c7;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
        padding: 8px 15px;
        border-radius: 8px;
    }

    .nav-links a:hover {
        color: #ffffff;
        background: rgba(255,255,255,0.1);
    }

    
    .nav-links a.active {
        color: #ffffff;
        background: #fc0000; 
    }

    .nav-brand {
        color: #ffffff;
        font-weight: 800;
        font-size: 18px;
        letter-spacing: 1px;
    }

    .btn-logout-nav {
        background: #e74c3c;
        color: white !important;
        border-radius: 8px;
    }

    .btn-logout-nav:hover {
        background: #c0392b !important;
    }
</style>

<div class="admin-navbar">
    <div class="nav-brand">ADMIN PANEL SMKN 1 CIBINONG</div>
    <div class="nav-links">
        <a href="ds_admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'ds_admin.php' ? 'active' : '' ?>">Data Peserta</a>
        <a href="katalog_admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'katalog_admin.php' ? 'active' : '' ?>">Kelola Katalog</a>
        <a href="logout.php" class="btn-logout-nav" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
    </div>
</div>