<?php
// Cek status pembayaran untuk keperluan menu
$id_siswa_menu = $_SESSION['user_login']['id'] ?? 0;
$is_paid = false;
if ($id_siswa_menu) {
    include_once '../koneksi.php';
    $q_menu = mysqli_query($conn, "SELECT status_pembayaran FROM pendaftaran WHERE id_siswa = '$id_siswa_menu' LIMIT 1");
    if ($row_menu = mysqli_fetch_assoc($q_menu)) {
        $is_paid = ($row_menu['status_pembayaran'] === 'Berhasil');
    }
}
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
                    <a href="dashboard.php" class="sidebar-link">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="formulir.php" class="sidebar-link restricted-link">
                        <i class="bi bi-pencil-square"></i>
                        <span>Formulir Pendaftaran</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="berkas.php" class='sidebar-link restricted-link'>
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                        <span>Upload Berkas Utama</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="jalur.php" class="sidebar-link restricted-link">
                        <i class="bi bi-pencil-square"></i>
                        <span>Jalur Pendaftaran</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="pindah_jalur.php" class="sidebar-link restricted-link">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Pindah Jalur</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="status.php" class="sidebar-link restricted-link">
                        <i class="bi bi-file-check-fill"></i>
                        <span>Status Seleksi</span>
                    </a>
                </li>


                <li class="sidebar-item">
                    <a href="pengumuman.php" class="sidebar-link restricted-link">
                        <i class="bi bi-megaphone-fill"></i>
                        <span>Pengumuman</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="pembayaran.php" class="sidebar-link">
                        <i class="bi bi-credit-card-fill"></i>
                        <span>Pembayaran</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="akun.php" class='sidebar-link'>
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Akun</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="logout.php" class="sidebar-link">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isPaid = <?= json_encode($is_paid) ?>;
    const restrictedLinks = document.querySelectorAll('.restricted-link');

    restrictedLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!isPaid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Pembayaran Belum Lunas',
                    text: 'Silakan lakukan pembayaran pendaftaran terlebih dahulu untuk mengakses fitur ini.',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'Bayar Sekarang',
                    showCancelButton: true,
                    cancelButtonText: 'Nanti Saja',
                    showClass: { popup: '' },
                    hideClass: { popup: '' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'pembayaran.php';
                    }
                });
            }
        });
    });
});
</script>


