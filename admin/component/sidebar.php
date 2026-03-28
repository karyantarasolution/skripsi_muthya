<div class="sidebar">
    <div class="sidebar-header">
        <span class="sidebar-brand"><i class="fas fa-archive"></i> KASUWEB</span>
        <span class="sidebar-role">Administrator Panel</span>
    </div>
    <div class="sidebar-menu">
        <!-- Dashboard Link -->
        <a href="<?= $path ?>index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <!-- Main Menus -->
        <a href="<?= $path ?>surat_masuk/surat_masuk.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'surat_masuk') !== false ? 'active' : '' ?>">
            <i class="fas fa-envelope-open-text"></i> Surat Masuk
        </a>
        <a href="<?= $path ?>surat_keluar/surat_keluar.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'surat_keluar') !== false ? 'active' : '' ?>">
            <i class="fas fa-paper-plane"></i> Surat Keluar
        </a>
        <a href="<?= $path ?>surat_keputusan/surat_keputusan.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'surat_keputusan') !== false ? 'active' : '' ?>">
            <i class="fas fa-file-signature"></i> Surat Keputusan Camat
        </a>
        <a href="<?= $path ?>instansi/instansi.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'instansi') !== false ? 'active' : '' ?>">
            <i class="fas fa-building"></i> Instansi
        </a>
        <a href="<?= $path ?>aduan/aduan.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'aduan') !== false ? 'active' : '' ?>">
            <i class="fas fa-comments"></i> Aduan Warga
        </a>

        <!-- Laporan Nested Dropdown -->
        <button class="dropdown-btn"><i class="fas fa-print"></i> Laporan 
            <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-container">
            <!-- Surat Masuk -->
            <a href="<?= $path ?>laporan/cetak_masuk_pdf.php" target="_blank">Surat Masuk</a>
            
            <!-- Surat Keluar Sub-Dropdown -->
            <button class="dropdown-btn-sub">Surat Keluar <i class="fa fa-caret-right"></i></button>
            <div class="dropdown-container-sub">
                <a href="<?= $path ?>laporan/cetak_rekap_izin_usaha.php" target="_blank">Izin Usaha</a>
                <a href="<?= $path ?>laporan/cetak_rekap_dispensasi.php" target="_blank">Dispensasi Nikah</a>
            </div>

            <!-- Surat Putusan Camat -->
            <a href="<?= $path ?>laporan/cetak_surat_keputusan.php" target="_blank">Surat Putusan Camat</a>

            <!-- Aduan Warga Sub-Dropdown -->
            <button class="dropdown-btn-sub">Aduan Warga <i class="fa fa-caret-right"></i></button>
            <div class="dropdown-container-sub">
                <a href="<?= $path ?>laporan/cetak_rekap_aduan.php" target="_blank">Rekap Semua</a>
                <a href="<?= $path ?>laporan/cetak_aduan_per_instansi.php" target="_blank">Per Instansi</a>
            </div>
        </div>

        <a href="<?= $path ?>../logout.php" style="margin-top: 50px; color: #ffcccc;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>

        <script>
        // Main Dropdown Toggle
        var dropdown = document.getElementsByClassName("dropdown-btn");
        for (var i = 0; i < dropdown.length; i++) {
            dropdown[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var dropdownContent = this.nextElementSibling;
                if (dropdownContent.style.display === "block") {
                    dropdownContent.style.display = "none";
                } else {
                    dropdownContent.style.display = "block";
                }
            });
        }

        // Sub Dropdown Toggle
        var dropdownSub = document.getElementsByClassName("dropdown-btn-sub");
        for (var j = 0; j < dropdownSub.length; j++) {
            dropdownSub[j].addEventListener("click", function(e) {
                e.preventDefault(); // Prevent default link behavior if any
                e.stopPropagation(); // Stop bubble so it doesn't close parent
                this.classList.toggle("active");
                var dropdownContent = this.nextElementSibling;
                if (dropdownContent.style.display === "block") {
                    dropdownContent.style.display = "none";
                } else {
                    dropdownContent.style.display = "block";
                }
            });
        }
        </script>
    </div>
</div>
