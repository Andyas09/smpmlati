<?php
session_start();
include '../koneksi.php';
$id_siswa = $_SESSION['user_login']['id'];
$status = "Belum Lengkap";
$class = "text-danger";
$icon = "bi-exclamation-circle-fill";
if ($id_siswa) {
    $result = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id_siswa = '$id_siswa'");
    $data = mysqli_fetch_assoc($result);
    if ($data) {
        $lengkap = true;
        foreach ($data as $kolom => $nilai) {
            if ($kolom == 'id' || $kolom == 'id_siswa' || $kolom == 'created_at' || $kolom == 'updated_at') {
                continue;
            }
            if (is_null($nilai) || trim($nilai) === '') {
                $lengkap = false;
                break;
            }
        }

        if ($lengkap) {
            $status = "Lengkap";
            $class = "text-success";
            $icon = "bi-check-circle-fill";
        }
    }
}
$status_verifikasi = "Belum Diverifikasi";
$class_verifikasi = "text-warning";
$icon_verifikasi = "bi-clock-history";

if ($id_siswa) {
    $result = mysqli_query($conn, "SELECT status FROM pendaftaran WHERE id_siswa = '$id_siswa'");
    $data = mysqli_fetch_assoc($result);
    if ($data && in_array($data['status'], ['Diverifikasi', 'Lulus', 'Tidak Lulus'])) {
        $status_verifikasi = $data['status'];
        if ($status_verifikasi === 'Diverifikasi') {
            $class_verifikasi = "text-primary";
        } else if ($status_verifikasi === 'Lulus') {
            $class_verifikasi = "text-success";
        } else {
            $class_verifikasi = "text-danger";
        }
        $icon_verifikasi = "bi-check-circle-fill";
    }
}
$status_berkas = "Belum Lengkap";
$color_class = "text-danger";
$icon = "bi-x-circle";
if ($id_siswa) {
    $result = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE id_siswa = '$id_siswa'");
    $pendaftaran = mysqli_fetch_assoc($result);
    $id_pendaftaran = $pendaftaran['id'] ?? 0;

    if ($id_pendaftaran) {
        $result_foto = $conn->query("SELECT COUNT(*) AS total FROM foto3x4 WHERE id_pendaftaran = $id_pendaftaran");
        $total_foto = $result_foto->fetch_assoc()['total'];
        $result_berkas = $conn->query("SELECT * FROM berkas WHERE id_pendaftaran = $id_pendaftaran");
        $berkas = $result_berkas->fetch_assoc();
        $berkas_lengkap = true;
        if ($berkas) {
            foreach ($berkas as $key => $value) {
                if (!in_array($key, ['id', 'id_pendaftaran']) && (is_null($value) || trim($value) === '')) {
                    $berkas_lengkap = false;
                    break;
                }
            }
        } else {
            $berkas_lengkap = false;
        }
        if ($total_foto >= 1 && $berkas_lengkap) {
            $status_berkas = "Lengkap";
            $color_class = "text-success";
            $icon = "bi-check-circle-fill";
        }
    }
}
$status_pembayaran = "Pending";
$class_pembayaran = "text-danger";
$icon_pembayaran = "bi-x-circle-fill";

if ($id_siswa) {
    $result = mysqli_query($conn, "SELECT status_pembayaran FROM pendaftaran WHERE id_siswa = '$id_siswa'");
    $pembayaran = mysqli_fetch_assoc($result);

    if ($pembayaran && $pembayaran['status_pembayaran'] === 'Berhasil') {
        $status_pembayaran = "Berhasil";
        $class_pembayaran = "text-success";
        $icon_pembayaran = "bi-check-circle-fill";
    } elseif ($pembayaran && $pembayaran['status_pembayaran'] === 'Pending') {
        $status_pembayaran = "Pending";
        $class_pembayaran = "text-warning";
        $icon_pembayaran = "bi-clock-history";
    }
}

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa | Dashboard</title>
    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
    
    <link rel="stylesheet" href="../admin/assets/compiled/css/iconly.css">
    <style>
        * {
            transition: none !important;
            animation: none !important;
        }
    </style>
</head>

<body>
    <div id="app">
        <?php include 'menu.php'; ?>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <div class="page-heading">
                <h3>Dashboard Siswa</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="col-12 col-lg-9">
                        <div class="row">
                            <!-- Status Pendaftaran -->
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div
                                                class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon green mb-2">
                                                    <i class="iconly-boldDocument"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Status Pendaftaran</h6>
                                                <h6 class="font-extrabold mb-0 <?= $class ?>">
                                                    <i class="bi <?= $icon ?>"></i> <?= $status ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Verifikasi -->
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div
                                                class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon blue mb-2">
                                                    <i class="iconly-boldShield-Done"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Verifikasi</h6>
                                                <h6 class="font-extrabold mb-0 <?= $class_verifikasi ?>">
                                                    <i class="bi <?= $icon_verifikasi ?>"></i> <?= $status_verifikasi ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div
                                                class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon red mb-2">
                                                    <i class="iconly-boldInfo-Circle"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Status Berkas</h6>
                                                <h6 class="font-extrabold mb-0 <?= $color_class ?>">
                                                    <i class="bi <?= $icon ?>"></i> <?= $status_berkas ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Status Pembayaran -->
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div
                                                class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon purple mb-2">
                                                    <i class="iconly-boldWallet"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Status Pembayaran</h6>
                                                <h6 class="font-extrabold mb-0 <?= $class_pembayaran ?>">
                                                    <i class="bi <?= $icon_pembayaran ?>"></i> <?= $status_pembayaran ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Umum -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Informasi Pendaftaran</h4>
                                    </div>
                                    <div class="card-body">
                                        <p>Pastikan semua data dan berkas yang Anda unggah telah lengkap dan benar.
                                            Informasi hasil seleksi akan diumumkan melalui dashboard ini.</p>
                                        <p>Jika Anda mengalami kendala, silakan hubungi panitia PPDB melalui kontak
                                            resmi.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profil Siswa -->
                    <div class="col-12 col-lg-3">
                        <div class="card">
                            <div class="card-body py-4 px-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xl">
                                        <img src="../admin/assets/compiled/jpg/2.jpg" alt="Foto Siswa">
                                    </div>
                                    <div class="ms-3 name">
                                        <h5 class="font-bold">
                                            <?= isset($_SESSION['user_login']['nama']) ? htmlspecialchars($_SESSION['user_login']['nama']) : 'Nama Siswa'; ?>
                                        </h5>
                                        <h6 class="text-muted mb-0">
                                            <?= isset($_SESSION['user_login']['role']) ? htmlspecialchars($_SESSION['user_login']['role']) : 'User'; ?>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Profil Ringkas -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent d-flex justify-content-between align-items-center border-0 pb-0">
                                <h4 class="mb-0">Jalur</h4>
                                <a href="pindah_jalur.php" class="btn btn-outline-primary btn-sm rounded-pill py-1 px-3">
                                    <i class="bi bi-arrow-left-right"></i> Pindah
                                </a>
                            </div>
                            <div class="card-body mt-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light-primary text-primary fs-6 px-3 py-2 rounded-3 w-100 text-center">
                                        <?= isset($_SESSION['user_login']['jalur']) ? htmlspecialchars($_SESSION['user_login']['jalur']) : 'None'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    </script>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
    <script src="../admin/assets/extensions/apexcharts/apexcharts.min.js"></script>
    <script src="../admin/assets/static/js/pages/dashboard.js"></script>
    <?php if (isset($_SESSION['alert'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: '<?= $_SESSION['alert']['type'] ?>',
                title: '<?= $_SESSION['alert']['title'] ?>',
                text: '<?= $_SESSION['alert']['text'] ?>',
                confirmButtonColor: '#10b981',
                showClass: {
                    popup: ''
                },
                hideClass: {
                    popup: ''
                }
            });
        </script>
        <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['alert_pembayaran'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Pembayaran Belum Lunas',
                text: 'Silakan lakukan pembayaran terlebih dahulu sebelum mengakses menu ini.',
                confirmButtonColor: '#10b981',
                confirmButtonText: 'OK',
                showClass: {
                    popup: ''
                },
                hideClass: {
                    popup: ''
                }
            });
        </script>
        <?php unset($_SESSION['alert_pembayaran']); ?>
    <?php endif; ?>
</body>

</html>


