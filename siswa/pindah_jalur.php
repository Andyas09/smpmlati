<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_login'])) {
    header("Location: ../login.php");
    exit;
}

$id_siswa = $_SESSION['user_login']['id'];
$jalur_saat_ini = $_SESSION['user_login']['jalur'];
$jalur_baru = ($jalur_saat_ini == 'Reguler') ? 'Prestasi' : 'Reguler';

// Cek status pendaftaran
$q_cek = mysqli_query($conn, "SELECT status FROM pendaftaran WHERE id_siswa = '$id_siswa'");
$d_cek = mysqli_fetch_assoc($q_cek);

if ($d_cek && in_array($d_cek['status'], ['Diverifikasi', 'Lulus', 'Tidak Lulus'])) {
    $_SESSION['alert'] = [
        'type' => 'error',
        'title' => 'Gagal',
        'text' => 'Anda tidak dapat pindah jalur karena status pendaftaran sudah ' . $d_cek['status'] . '.'
    ];
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_pindah'])) {
    // Mulai Transaksi
    mysqli_begin_transaction($conn);

    try {
        // 1. Update jalur di tabel users
        $update_user = mysqli_query($conn, "UPDATE users SET jalur = '$jalur_baru' WHERE id = '$id_siswa'");
        
        // 2. Hapus data seleksi di jalur lama jika ada
        if ($jalur_saat_ini == 'Reguler') {
            // Dapatkan ID seleksi untuk menghapus hasil_seleksi
            $q_sel = mysqli_query($conn, "SELECT id FROM seleksi_reguler WHERE id_siswa = '$id_siswa'");
            while ($d_sel = mysqli_fetch_assoc($q_sel)) {
                $id_sel = $d_sel['id'];
                mysqli_query($conn, "DELETE FROM hasil_seleksi_reguler WHERE id_seleksi = '$id_sel'");
            }
            mysqli_query($conn, "DELETE FROM seleksi_reguler WHERE id_siswa = '$id_siswa'");
        } else {
            // Dapatkan ID seleksi untuk menghapus hasil_seleksi
            $q_sel = mysqli_query($conn, "SELECT id FROM seleksi_prestasi WHERE id_siswa = '$id_siswa'");
            while ($d_sel = mysqli_fetch_assoc($q_sel)) {
                $id_sel = $d_sel['id'];
                mysqli_query($conn, "DELETE FROM hasil_seleksi_prestasi WHERE id_seleksi = '$id_sel'");
            }
            mysqli_query($conn, "DELETE FROM seleksi_prestasi WHERE id_siswa = '$id_siswa'");
        }

        if ($update_user) {
            mysqli_commit($conn);
            $_SESSION['user_login']['jalur'] = $jalur_baru;
            $_SESSION['alert'] = [
                'type' => 'success',
                'title' => 'Berhasil',
                'text' => "Jalur pendaftaran berhasil diubah menjadi $jalur_baru. Silakan lengkapi data seleksi kembali."
            ];
        } else {
            throw new Exception("Gagal mengupdate data user");
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal',
            'text' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
        ];
    }
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pindah Jalur | Siswa</title>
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
                <h3>Pindah Jalur Pendaftaran</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="col-12 col-md-8 mx-auto">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-5">
                                <div class="text-center mb-4">
                                    <div class="stats-icon purple mb-3 mx-auto" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-arrow-left-right fs-1 text-white"></i>
                                    </div>
                                    <h4 class="fw-bold">Konfirmasi Perpindahan Jalur</h4>
                                    <p class="text-muted">Anda akan berpindah dari jalur <span class="badge bg-secondary"><?= $jalur_saat_ini ?></span> ke jalur <span class="badge bg-primary"><?= $jalur_baru ?></span></p>
                                </div>

                                <div class="alert alert-warning border-0">
                                    <h5 class="alert-heading d-flex align-items-center gap-2">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Perhatian!
                                    </h5>
                                    <p class="mb-0">Jika Anda pindah jalur, data seleksi yang telah Anda masukkan pada jalur sebelumnya akan <strong>dihapus secara permanen</strong>. Anda harus mengisi ulang data seleksi untuk jalur baru.</p>
                                </div>

                                <div class="mt-5 d-flex justify-content-center gap-3">
                                    <a href="dashboard.php" class="btn btn-light-secondary rounded-pill px-4">
                                        <i class="bi bi-x-circle me-2"></i>Batal
                                    </a>
                                    <form method="POST">
                                        <button type="submit" name="konfirmasi_pindah" class="btn btn-primary rounded-pill px-4">
                                            <i class="bi bi-check-circle me-2"></i>Ya, Saya Ingin Pindah
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
</body>
</html>


