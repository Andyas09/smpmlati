<?php
session_start();
include '../koneksi.php';
include 'menu.php';
$id_user = $_SESSION['user_login']['id'];
$query = mysqli_query($conn, "SELECT status_pembayaran FROM pendaftaran WHERE id_user = '$id_user'");
$data = mysqli_fetch_assoc($query);
$status_pembayaran = $data['status_pembayaran'];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Siswa</title>
    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
</head>

<body>
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Pembayaran</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="container text-center mt-5">
                <h1 class="text-success">✅ Pembayaran Berhasil</h1>
                <p>Terima kasih, pembayaran Anda telah kami terima.</p>
                <a href="dashboard.php" class="btn btn-primary mt-3">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    </script>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

