<div class="sidebar">
    <div class="sidebar-header">
        <span class="sidebar-brand">KASUWEB</span>
        <span class="sidebar-role">HALAMAN WARGA</span>
        <img src="../assets/logo.jpeg" alt="Logo" style="width: 60px; margin-top: 15px; border-radius: 5px;">
    </div>
    
    <div class="sidebar-menu">
        <a href="index.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Beranda
        </a>
        <a href="aduan.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'aduan.php' || basename($_SERVER['PHP_SELF']) == 'input_aduan.php') ? 'active' : ''; ?>">
            <i class="fas fa-edit"></i> Aduan Saya
        </a>
        <a href="profil.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'profil.php') ? 'active' : ''; ?>">
            <i class="fas fa-user"></i> Profil Saya
        </a>
        <div style="padding: 20px 30px; border-top: 1px solid rgba(255,255,255,0.1); margin-top: 20px;">
            <a href="../logout.php" style="padding: 0; color: #ffeb3b;">
                <i class="fas fa-sign-out-alt"></i> Keluar Sistem
            </a>
        </div>
    </div>
</div>
