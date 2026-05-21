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
    <div class="sidebar-wrapper">
        <div class="sidebar-header position-relative">
            <div class="d-flex flex-column align-items-center">
                <a href="dashboard.php" class="mb-0">
                    <img src="../admin/assets/logo/logo.png" alt="Logo"
                        style="height: 80px; width: auto; object-fit: contain;" />
                </a>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-item">
                    <a href="dashboard.php" class='sidebar-link'>
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="seleksi.php" class='sidebar-link'>
                        <i class="bi bi-people-fill"></i>
                        <span>Data Seleksi</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="akun.php" class='sidebar-link'>
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Akun</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="logout.php" class='sidebar-link'>
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
