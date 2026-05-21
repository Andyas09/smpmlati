<?php
include 'auth_pembayaran.php';
include_once '../koneksi.php';

$id_siswa = $_SESSION['user_login']['id'];
$jalur = $_SESSION['user_login']['jalur'];
$id_siswa = $_SESSION['user_login']['id'];

$cekSeleksi = false;
if ($jalur == 'Reguler') {
    $q = mysqli_query($conn, "SELECT * FROM seleksi_reguler WHERE id_siswa = '$id_siswa'");
    $cekSeleksi = mysqli_num_rows($q) > 0;
} elseif ($jalur == 'Prestasi') {
    $q = mysqli_query($conn, "SELECT * FROM seleksi_prestasi WHERE id_siswa = '$id_siswa'");
    $cekSeleksi = mysqli_num_rows($q) > 0;
}

$queryJadwal = mysqli_query($conn, "SELECT m_seleksi, s_seleksi FROM jadwal LIMIT 1");
$jadwal = mysqli_fetch_assoc($queryJadwal);
$mulaiSeleksi = $jadwal['m_seleksi'];
$selesaiSeleksi = $jadwal['s_seleksi'];
include 'menu.php';
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jalur | Siswa</title>
    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .card-custom {
            border: none;
            border-top: 5px solid;
            border-radius: 1rem !important;
        }
        .form-label {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-label i {
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div id="app">
        <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <div class="page-title mb-4">
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3 class="d-flex align-items-center gap-2"> 
                            Jalur Pendaftaran
                        </h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Jalur Pendaftaran</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section class="section">
                <?php if (!$cekSeleksi): ?>
                        <form method="POST" action="proses_seleksi.php" enctype="multipart/form-data">
                            <?php if ($jalur == 'Reguler'): ?>
                                    <div class="card card-custom border-success shadow-sm">
                                        <div class="card-header bg-white py-3">
                                            <h5 class="card-title mb-0 text-success d-flex align-items-center gap-2">
                                                <i class="bi bi-pencil-square"></i> Penentuan Jalur Reguler
                                            </h5>
                                        </div>
                                        <div class="card-body p-4">
                                            <div class="alert alert-light-success text-success border-0 d-flex align-items-center gap-2 mb-4">
                                                <i class="bi bi-info-circle-fill"></i>
                                                <span>Silakan lengkapi data jadwal wawancara dan kemampuan membaca Al-Qur'an.</span>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">
                                                        <i class="bi bi-calendar-event"></i> Tanggal Wawancara
                                                    </label>
                                                    <input type="date" class="form-control rounded-3" name="jadwal_wawancara"
                                                        min="<?= $mulaiSeleksi ?>" max="<?= $selesaiSeleksi ?>" required>
                                                    <div class="form-text mt-2">
                                                        <i class="bi bi-info-circle small"></i> Antara 
                                                        <span class="fw-bold"><?= date('d M Y', strtotime($mulaiSeleksi)) ?></span> s/d 
                                                        <span class="fw-bold"><?= date('d M Y', strtotime($selesaiSeleksi)) ?></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">
                                                        <i class="bi bi-journal-text"></i> Kemampuan Membaca Al-Qur'an
                                                    </label>
                                                    <select class="form-select rounded-3" name="kemampuan_quran" required>
                                                        <option value="" disabled selected>-- Pilih Kemampuan --</option>
                                                        <option value="Lancar">Lancar</option>
                                                        <option value="Cukup">Cukup</option>
                                                        <option value="Belum Lancar">Belum Lancar</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            <?php elseif ($jalur == 'Prestasi'): ?>
                                    <div class="card card-custom border-primary shadow-sm">
                                        <div class="card-header bg-white py-3">
                                            <h5 class="card-title mb-0 text-primary d-flex align-items-center gap-2">
                                                <i class="bi bi-award"></i> Penentuan Jalur Prestasi
                                            </h5>
                                        </div>
                                        <div class="card-body p-4">
                                            <div class="alert alert-light-primary text-primary border-0 d-flex align-items-center gap-2 mb-4">
                                                <i class="bi bi-info-circle-fill"></i>
                                                <span>Silakan lengkapi informasi prestasi dan sertifikat pendukung Anda.</span>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label"><i class="bi bi-star"></i> Jenis Prestasi</label>
                                                    <input type="text" class="form-control rounded-3" name="jenis_prestasi"
                                                        placeholder="Contoh: Juara 1 Karate" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label"><i class="bi bi-bar-chart"></i> Tingkat Prestasi</label>
                                                    <input type="text" class="form-control rounded-3" name="tingkat"
                                                        placeholder="Contoh: Kabupaten / Nasional" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label"><i class="bi bi-file-earmark-pdf"></i> Upload Sertifikat</label>
                                                    <input type="file" class="form-control rounded-3" name="sertifikat" required>
                                                    <div class="form-text mt-1">Format: PDF/JPG/PNG, Max: 2MB</div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label"><i class="bi bi-calendar-check"></i> Tanggal Wawancara</label>
                                                    <input type="date" class="form-control rounded-3" name="jadwal_wawancara"
                                                        min="<?= $mulaiSeleksi ?>" max="<?= $selesaiSeleksi ?>" required>
                                                    <div class="form-text mt-2">
                                                        <i class="bi bi-info-circle small"></i>
                                                        <span class="fw-bold"><?= date('d M Y', strtotime($mulaiSeleksi)) ?></span> - 
                                                        <span class="fw-bold"><?= date('d M Y', strtotime($selesaiSeleksi)) ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label"><i class="bi bi-journal-text"></i> Kemampuan Membaca Al-Qur'an</label>
                                                    <select class="form-select rounded-3" name="kemampuan_quran" required>
                                                        <option value="" disabled selected>-- Pilih Kemampuan --</option>
                                                        <option value="Lancar">Lancar</option>
                                                        <option value="Cukup">Cukup</option>
                                                        <option value="Belum Lancar">Belum Lancar</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label"><i class="bi bi-chat-left-text"></i> Deskripsi Prestasi</label>
                                                    <textarea class="form-control rounded-3" name="deskripsi" rows="3"
                                                        placeholder="Ceritakan detail prestasi Anda..." required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php endif; ?>

                            <div class="text-center mt-5">
                                <button type="button" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm d-inline-flex align-items-center gap-2" id="btnSimpan">
                                    <i class="bi bi-cloud-arrow-up"></i> Simpan & Kirim Data
                                </button>
                            </div>
                        </form>
                <?php else: ?>
                        <div class="card card-custom border-info shadow-none bg-light-info">
                            <div class="card-body p-5 text-center">
                                <div class="mb-4">
                                    <i class="bi bi-check-circle-fill text-info" style="font-size: 4rem;"></i>
                                </div>
                                <h4 class="text-info fw-bold">Data Seleksi Telah Terkirim</h4>
                                <p class="text-muted fs-5">Anda telah melengkapi formulir seleksi untuk jalur <strong><?= $jalur ?></strong>. 
                                    <br>Silakan pantau status pendaftaran Anda di menu dashboard.</p>
                                <a href="dashboard.php" class="btn btn-info text-white rounded-pill px-4 mt-3">Kembali ke Dashboard</a>
                            </div>
                        </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        echo "<script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: '{$alert['type']}',
                    title: '{$alert['message']}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#435ebe',
                    showClass: { popup: '' },
                    hideClass: { popup: '' }
                });
            });
        </script>";
        unset($_SESSION['alert']);
    }
    ?>

    <script>
        document.getElementById('btnSimpan')?.addEventListener('click', function () {
            Swal.fire({
                title: 'Kirim Data Seleksi?',
                text: "Pastikan data yang Anda masukkan sudah benar. Data yang sudah dikirim tidak dapat diubah kembali.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#435ebe',
                cancelButtonColor: '#6c757d',
                showClass: { popup: '' },
                hideClass: { popup: '' }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                }
            });
        });
    </script>
</body>

</html>


