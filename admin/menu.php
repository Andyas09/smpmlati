<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    * {
        transition-duration: 0s !important;
        animation-duration: 0s !important;
        transition: none !important;
        animation: none !important;
    }

    .sidebar-wrapper .sidebar-header {
        padding: 1.5rem 1.5rem 0rem !important;
    }
</style>
<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex flex-column align-items-center">
                <a href="dashboard.php" class="mb-0">
                    <img src="./assets/logo/logo.png" alt="Logo"
                        style="height: 60px; width: auto; object-fit: contain;" />
                </a>

                <div class="d-flex justify-content-end align-items-center w-100">
                    <div class="sidebar-toggler x">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu Utama</li>

                <li class="sidebar-item <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <a href="dashboard.php" class='sidebar-link'>
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Data Pendaftaran</li>

                <li class="sidebar-item <?= $current_page == 'pendaftar.php' ? 'active' : '' ?>">
                    <a href="pendaftar.php" class='sidebar-link'>
                        <i class="bi bi-people-fill"></i>
                        <span>Data Pendaftar</span>
                    </a>
                </li>

                <li class="sidebar-item <?= $current_page == 'verifikasi_final.php' ? 'active' : '' ?>">
                    <a href="verifikasi_final.php" class='sidebar-link'>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Verifikasi Final</span>
                    </a>
                </li>

                <li class="sidebar-item <?= $current_page == 'pengumuman.php' ? 'active' : '' ?>">
                    <a href="pengumuman.php" class='sidebar-link'>
                        <i class="bi bi-megaphone-fill"></i>
                        <span>Pengumuman</span>
                    </a>
                </li>

                <li class="sidebar-title">Konfigurasi</li>

                <li class="sidebar-item <?= $current_page == 'informasi.php' ? 'active' : '' ?>">
                    <a href="informasi.php" class='sidebar-link'>
                        <i class="bi bi-layout-text-window-reverse"></i>
                        <span>Informasi Web</span>
                    </a>
                </li>

                <li class="sidebar-item <?= $current_page == 'manajemen_akun.php' ? 'active' : '' ?>">
                    <a href="manajemen_akun.php" class='sidebar-link'>
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Manajemen Akun</span>
                    </a>
                </li>

                <!-- <li class="sidebar-item <?= $current_page == 'wa_login.php' ? 'active' : '' ?>">
                    <a href="wa_login.php" class='sidebar-link'>
                        <i class="bi bi-whatsapp"></i>
                        <span>Login WhatsApp</span>
                    </a>
                </li> -->

                <li class="sidebar-title">User</li>

                <li class="sidebar-item <?= $current_page == 'akun.php' ? 'active' : '' ?>">
                    <a href="akun.php" class='sidebar-link'>
                        <i class="bi bi-person-circle"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="logout.php" class='sidebar-link'>
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
