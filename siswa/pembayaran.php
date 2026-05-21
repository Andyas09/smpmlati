<?php
session_start();
include '../koneksi.php';

$id_user = $_SESSION['user_login']['id'] ?? 0;
$status = 'Pending';
$result = mysqli_query($conn, "SELECT status_pembayaran FROM pendaftaran WHERE id_siswa = '$id_user'");
if ($row = mysqli_fetch_assoc($result)) {
    $status = $row['status_pembayaran'];
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Siswa</title>
    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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

            <div class="container mt-5">
                <?php if ($status === 'Berhasil'): ?>
                    <div class="text-center">
                        <h1 class="text-success">✅ Pembayaran Berhasil</h1>
                        <p>Terima kasih, pembayaran Anda telah kami terima.</p>
                        <a href="dashboard.php" class="btn btn-primary mt-3">Kembali ke Dashboard</a>
                    </div>
                <?php else: ?>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-body p-4 text-center">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png" width="80" class="mb-3" alt="icon pembayaran" />
                                    <h4 class="mb-2">Pembayaran Pendaftaran</h4>
                                    <p class="text-muted">Silakan lakukan pembayaran untuk menyelesaikan proses pendaftaran.</p>
                                    <hr>
                                    <div class="mb-3">
                                        <h5>Biaya Pendaftaran</h5>
                                        <h3 class="text-success fw-bold">Rp 50.000</h3>
                                    </div>
                                    <button id="pay-button" class="btn btn-lg btn-success w-100 rounded-pill shadow-sm">
                                        <i class="fas fa-credit-card me-2"></i> Bayar Sekarang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-KudxoKPGkg12rA4G"></script>

    <?php if ($status !== 'Berhasil'): ?>
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                text: 'Apakah Anda yakin ingin melakukan pembayaran sebesar Rp 50.000?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Bayar Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('../midtrans/snap.php')
                        .then(response => response.text())
                        .then(snapToken => {
                            snap.pay(snapToken, {
                                onSuccess: function (result) {
                                    Swal.fire({
                                        title: 'Memproses Pemberitahuan...',
                                        text: 'Mohon tunggu sebentar, kami sedang mengirimkan invoice ke WhatsApp Anda.',
                                        allowOutsideClick: false,
                                        showConfirmButton: false,
                                        willOpen: () => {
                                            Swal.showLoading();
                                        },
                                        showClass: { popup: '' },
                                        hideClass: { popup: '' }
                                    });

                                    fetch('kirim_invoice.php', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' },
                                        body: JSON.stringify({
                                            order_id: result.order_id,
                                            transaction_id: result.transaction_id
                                        })
                                    })
                                    .then(res => res.json())
                                    .then(response => {
                                        if (response.success) {
                                            if (response.warning) {
                                                Swal.fire({
                                                    icon: 'warning',
                                                    title: 'Pembayaran Diterima',
                                                    text: response.message,
                                                    confirmButtonColor: '#f39c12',
                                                    showClass: { popup: '' },
                                                    hideClass: { popup: '' }
                                                }).then(() => {
                                                    window.location.reload();
                                                });
                                            } else {
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: 'Berhasil!',
                                                    text: response.message || 'Pembayaran berhasil dan invoice telah dikirim ke WhatsApp Anda.',
                                                    confirmButtonColor: '#10b981',
                                                    showClass: { popup: '' },
                                                    hideClass: { popup: '' }
                                                }).then(() => {
                                                    window.location.reload();
                                                });
                                            }
                                        } else {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Gagal',
                                                text: 'Terjadi kesalahan sistem: ' + (response.message || 'Unknown Error'),
                                                showClass: { popup: '' },
                                                hideClass: { popup: '' }
                                            });
                                        }
                                    })
                                    .catch(err => {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Gagal',
                                            text: 'Terjadi kesalahan sistem saat mengirim invoice.',
                                            showClass: { popup: '' },
                                            hideClass: { popup: '' }
                                        });
                                    });
                                },
                                onPending: function () {
                                    Swal.fire('Menunggu', 'Menunggu pembayaran selesai...', 'info');
                                },
                                onError: function () {
                                    Swal.fire('Gagal', 'Pembayaran gagal.', 'error');
                                }
                            });
                        });
                }
            });
        });
    </script>
    <?php endif; ?>

    <?php
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        echo "<script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: '{$alert['type']}',
                    title: '{$alert['message']}',
                    confirmButtonText: 'OK'
                });
            });
        </script>";
        unset($_SESSION['alert']);
    }
    ?>
        </div>
    </div>
</body>
</html>


