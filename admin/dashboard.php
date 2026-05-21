<?php
session_start();
require_once '../koneksi.php';

$id = intval($_GET['id'] ?? 0);
$data = null;
$error_message = null;

// Buat tabel pengaturan jika belum ada
$cek_table = mysqli_query($conn, "SHOW TABLES LIKE 'pengaturan'");
if (mysqli_num_rows($cek_table) == 0) {
    mysqli_query($conn, "CREATE TABLE pengaturan (id INT AUTO_INCREMENT PRIMARY KEY, nama_pengaturan VARCHAR(100), nilai VARCHAR(255))");
    mysqli_query($conn, "INSERT INTO pengaturan (nama_pengaturan, nilai) VALUES ('kuota_pendaftaran', '20')");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_kuota'])) {
    $kuota_baru = intval($_POST['kuota']);
    mysqli_query($conn, "UPDATE pengaturan SET nilai = '$kuota_baru' WHERE nama_pengaturan = 'kuota_pendaftaran'");
    $_SESSION['alert'] = ['type' => 'success', 'title' => 'Berhasil', 'text' => 'Kuota berhasil diperbarui!'];
    header('Location: dashboard.php');
    exit;
}

$q_kuota = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama_pengaturan = 'kuota_pendaftaran'");
$kuota = mysqli_fetch_assoc($q_kuota)['nilai'] ?? 20;

if ($id > 0) {
    $query = "
    SELECT 
        p.*,
        u.jalur AS jalur_pendaftaran,
        prov.name AS provinsi_nama,
        kab.name AS kabupaten_nama,
        kec.name AS kecamatan_nama,
        des.name AS desa_nama
    FROM pendaftaran p
    LEFT JOIN users u ON u.id = p.id_siswa
    LEFT JOIN provinces prov ON prov.id = p.provinsi
    LEFT JOIN regencies kab ON kab.id = p.kota
    LEFT JOIN districts kec ON kec.id = p.kecamatan
    LEFT JOIN villages des ON des.id = p.desa
    WHERE p.id = $id
    LIMIT 1
    ";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        $error_message = "Data pendaftar dengan ID $id tidak ditemukan.";
    } else {
        $jalur = $data['jalur_pendaftaran'];
        $id_siswa = intval($data['id_siswa']);
        $jadwal = null;
        $jadwal_query = null;

        if ($jalur == 'Reguler') {
            $jadwal_query = mysqli_query($conn, "SELECT jadwal FROM seleksi_reguler WHERE id_siswa = $id_siswa LIMIT 1");
        } elseif ($jalur == 'Prestasi') {
            $jadwal_query = mysqli_query($conn, "SELECT jadwal FROM seleksi_prestasi WHERE id_siswa = $id_siswa LIMIT 1");
        }

        if ($jadwal_query && mysqli_num_rows($jadwal_query) > 0) {
            $row = mysqli_fetch_assoc($jadwal_query);
            $jadwal = $row['jadwal'];
        }

        $foto_query = mysqli_query($conn, "SELECT nama_file FROM foto3x4 WHERE id_pendaftaran = $id");
        $foto_list = [];
        while ($row = mysqli_fetch_assoc($foto_query)) {
            $foto_list[] = $row;
        }

        $rapor_list = [];
        $rapor_query = mysqli_query($conn, "SELECT * FROM nilai_rapor WHERE pendaftaran_id = $id");
        if ($rapor_query) {
            while ($row = mysqli_fetch_assoc($rapor_query)) {
                $rapor_list[] = $row;
            }
        }

        $berkas_query = mysqli_query($conn, "SELECT * FROM berkas WHERE id_pendaftaran = $id");
        $berkas = mysqli_fetch_assoc($berkas_query);
    }
} else {
    // Overview Statistics
    $total_pendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran"))['total'];
    $total_diverifikasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status = 'Diverifikasi'"))['total'];
    $total_belum_verifikasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status = 'Belum Diverifikasi'"))['total'];
    $total_lulus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status = 'Lulus'"))['total'];
    $total_tidak_lulus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status = 'Tidak Lulus'"))['total'];

    // Additional Stats: Jalur Counts
    $total_reguler = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'Siswa' AND jalur = 'Reguler'"))['total'];
    $total_prestasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'Siswa' AND jalur = 'Prestasi'"))['total'];

    // 10 Recent Registrations
    $recent_pendaftaran = mysqli_query($conn, "SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC LIMIT 10");

    // Chart Data: Status Distribution
    $chart_status_data = [
        'Diverifikasi' => $total_diverifikasi,
        'Belum Diverifikasi' => $total_belum_verifikasi,
        'Lulus' => $total_lulus,
        'Tidak Lulus' => $total_tidak_lulus
    ];

    // Chart Data: 7-Day Trend
    $chart_trend_data = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE DATE(tanggal_daftar) = '$date'"))['total'];
        $chart_trend_data[] = ['date' => $date, 'count' => $count];
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin || Dashboard</title>

    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="./assets/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="./assets/compiled/css/app.css">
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
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3><?= $id > 0 ? 'Detail Pendaftar' : 'Dashboard' ?></h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <?php if ($id > 0): ?>
                                    <li class="breadcrumb-item active" aria-current="page">Detail Pendaftar</li>
                                <?php endif; ?>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section class="section">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Gagal!</h4>
                        <p><?= htmlspecialchars($error_message) ?></p>
                        <hr>
                        <a href="dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a>
                    </div>
                <?php elseif ($id == 0): ?>
                    <!-- Overview Dashboard Stats -->
                    <div class="row">
                        <div class="col-6 col-lg-2 col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon purple mb-2">
                                                <i class="bi bi-people-fill"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold text-truncate">Pendaftar</h6>
                                            <h6 class="font-extrabold mb-0"><?= number_format($total_pendaftar) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-2 col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon blue mb-2">
                                                <i class="bi bi-check-circle-fill"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold text-truncate">Diverifikasi</h6>
                                            <h6 class="font-extrabold mb-0"><?= number_format($total_diverifikasi) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-2 col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon yellow mb-2">
                                                <i class="bi bi-clock-fill"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold text-truncate">Pending</h6>
                                            <h6 class="font-extrabold mb-0"><?= number_format($total_belum_verifikasi) ?>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-2 col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon green mb-2">
                                                <i class="bi bi-mortarboard-fill"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold text-truncate">Lulus</h6>
                                            <h6 class="font-extrabold mb-0"><?= number_format($total_lulus) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-2 col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon red mb-2">
                                                <i class="bi bi-journal-check"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold text-truncate">Reguler</h6>
                                            <h6 class="font-extrabold mb-0"><?= number_format($total_reguler) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-2 col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon cyan mb-2">
                                                <i class="bi bi-star-fill"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold text-truncate">Prestasi</h6>
                                            <h6 class="font-extrabold mb-0"><?= number_format($total_prestasi) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="row">
                        <div class="col-12 col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Tren Pendaftaran (7 Hari Terakhir)</h4>
                                </div>
                                <div class="card-body">
                                    <div id="chart-registration-trend"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Distribusi Status</h4>
                                </div>
                                <div class="card-body">
                                    <div id="chart-status-distribution"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengaturan Section -->
                    <div class="row">
                        <div class="col-12 col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Pengaturan Kuota</h4>
                                </div>
                                <div class="card-body">
                                    <form action="" method="POST">
                                        <div class="form-group">
                                            <label>Batas Kuota Pendaftaran (Siswa)</label>
                                            <input type="number" name="kuota" class="form-control mt-2" value="<?= $kuota ?>" min="1" required>
                                        </div>
                                        <button type="submit" name="update_kuota" class="btn btn-primary mt-3 w-100">Simpan Perubahan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Pendaftar Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mt-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0">Pendaftar Terbaru</h4>
                                    <a href="pendaftar.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-lg">
                                            <thead>
                                                <tr>
                                                    <th>Nama Lengkap</th>
                                                    <th>NISN</th>
                                                    <th>Sekolah Asal</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($rp = mysqli_fetch_assoc($recent_pendaftaran)): ?>
                                                    <tr>
                                                        <td class="col-3">
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-md">
                                                                    <img src="assets/compiled/jpg/1.jpg">
                                                                </div>
                                                                <p class="font-bold ms-3 mb-0"><?= htmlspecialchars($rp['nama_lengkap']) ?></p>
                                                            </div>
                                                        </td>
                                                        <td class="col-auto">
                                                            <p class=" mb-0"><?= htmlspecialchars($rp['nisn']) ?></p>
                                                        </td>
                                                        <td class="col-auto">
                                                            <p class=" mb-0"><?= htmlspecialchars($rp['nama_sekolah']) ?></p>
                                                        </td>
                                                        <td class="col-auto">
                                                            <?php
                                                            $st = strtolower($rp['status']);
                                                            $badge = 'bg-secondary';
                                                            if ($st == 'lulus') $badge = 'bg-success';
                                                            elseif ($st == 'tidak lulus') $badge = 'bg-danger';
                                                            elseif ($st == 'diverifikasi') $badge = 'bg-primary';
                                                            elseif ($st == 'belum diverifikasi') $badge = 'bg-warning text-dark';
                                                            ?>
                                                            <span class="badge <?= $badge ?>"><?= $rp['status'] ?></span>
                                                        </td>
                                                        <td class="col-auto">
                                                            <a href="dashboard.php?id=<?= $rp['id'] ?>" class="btn btn-sm btn-info">
                                                                <i class="bi bi-eye"></i> Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Detail View -->
                    <div class="container">
                        <div class="card shadow-sm p-4">
                            <table class="table table-bordered">
                                <h4><span class="badge bg-primary">Data Diri</span></h4>
                                <tr>
                                    <th>Jalur Pendaftaran</th>
                                    <td><?= htmlspecialchars($data['jalur_pendaftaran'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Jadwal Seleksi</th>
                                    <td><?= $jadwal ? date('d M Y', strtotime($jadwal)) : '<span class="text-danger">Belum ada jadwal</span>' ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td><?= htmlspecialchars($data['nama_lengkap'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Tempat Lahir</th>
                                    <td><?= htmlspecialchars($data['tempat_lahir'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td><?= htmlspecialchars($data['tanggal_lahir'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td><?= htmlspecialchars($data['jenis_kelamin'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Agama</th>
                                    <td><?= htmlspecialchars($data['agama'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>NIK</th>
                                    <td><?= htmlspecialchars($data['nik'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>NISN</th>
                                    <td><?= htmlspecialchars($data['nisn'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Alamat Lengkap</th>
                                    <td>
                                        <?= htmlspecialchars($data['alamat'] ?? '-') ?>,
                                        Kelurahan <?= htmlspecialchars($data['desa_nama'] ?? '-') ?>,
                                        Kecamatan <?= htmlspecialchars($data['kecamatan_nama'] ?? '-') ?>,
                                        <?= htmlspecialchars($data['kabupaten_nama'] ?? '-') ?>,
                                        Provinsi <?= htmlspecialchars($data['provinsi_nama'] ?? '-') ?>
                                    </td>
                                </tr>
                            </table>

                            <table class="table table-bordered">
                                <h4><span class="badge bg-primary">Data Orang Tua</span></h4>
                                <tr>
                                    <th>Nama Orang Tua (Wali)</th>
                                    <td><?= htmlspecialchars($data['nama_ortu'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Pekerjaan</th>
                                    <td><?= htmlspecialchars($data['pekerjaan'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Penghasilan Per-Bulan</th>
                                    <td>Rp. <?= htmlspecialchars($data['penghasilan'] ?? '0') ?></td>
                                </tr>
                                <tr>
                                    <th>Berkas KTP</th>
                                    <td>
                                        <?php if (!empty($berkas['ktp_ortu'])): ?>
                                            <a href="<?= htmlspecialchars($berkas['ktp_ortu']) ?>" target="_blank"
                                                class="btn btn-info">
                                                <i class="bi bi-info-circle"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-danger">Belum diunggah</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>

                            <table class="table table-bordered">
                                <h4><span class="badge bg-primary">Data Sekolah</span></h4>
                                <tr>
                                    <th>Nama Sekolah</th>
                                    <td><?= htmlspecialchars($data['nama_sekolah'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>NPSN</th>
                                    <td><?= htmlspecialchars($data['npsn'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Alamat Sekolah</th>
                                    <td><?= htmlspecialchars($data['alamat_sekolah'] ?? '-') ?></td>
                                </tr>
                            </table>

                            <h4><span class="badge bg-success">Data Nilai Rapor</span></h4>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Mata Pelajaran</th>
                                            <th>Smt 1</th>
                                            <th>Smt 2</th>
                                            <th>Smt 3</th>
                                            <th>Smt 4</th>
                                            <th>Smt 5</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($rapor_list)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Data nilai tidak tersedia.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($rapor_list as $r): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($r['mapel']) ?></td>
                                                    <td><?= htmlspecialchars($r['iv1']) ?></td>
                                                    <td><?= htmlspecialchars($r['iv2']) ?></td>
                                                    <td><?= htmlspecialchars($r['v1']) ?></td>
                                                    <td><?= htmlspecialchars($r['v2']) ?></td>
                                                    <td><?= htmlspecialchars($r['vi1']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <tr>
                                            <th>Berkas Rapor</th>
                                            <td colspan="5">
                                                <?php if (!empty($data['file_rapor'])): ?>
                                                    <a href="<?= htmlspecialchars($data['file_rapor']) ?>" target="_blank"
                                                        class="btn btn-info btn-sm">
                                                        <i class="bi bi-info-circle"></i> Lihat
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-danger">Belum diunggah</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h4><span class="badge bg-success">Data Berkas</span></h4>
                            <table class="table table-bordered">
                                <?php if (empty($foto_list)): ?>
                                    <tr>
                                        <td><span class="text-danger">Tidak ada foto diunggah</span></td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1;
                                    foreach ($foto_list as $foto): ?>
                                        <tr>
                                            <th>Foto 3x4 (<?= $no++ ?>)</th>
                                            <td>
                                                <a href="<?= htmlspecialchars($foto['nama_file']) ?>" target="_blank"
                                                    class="btn btn-info btn-sm">
                                                    <i class="bi bi-info-circle"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </table>

                            <table class="table table-bordered">
                                <tr>
                                    <th>Kartu Keluarga</th>
                                    <td>
                                        <?php if (!empty($berkas['kk'])): ?>
                                            <a href="<?= htmlspecialchars($berkas['kk']) ?>" target="_blank"
                                                class="btn btn-info btn-sm">
                                                <i class="bi bi-info-circle"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-danger">Belum diunggah</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Akta Kelahiran</th>
                                    <td>
                                        <?php if (!empty($berkas['akta'])): ?>
                                            <a href="<?= htmlspecialchars($berkas['akta']) ?>" target="_blank"
                                                class="btn btn-info btn-sm">
                                                <i class="bi bi-info-circle"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-danger">Belum diunggah</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Ijazah / SKL</th>
                                    <td>
                                        <?php if (!empty($berkas['skl'])): ?>
                                            <a href="<?= htmlspecialchars($berkas['skl']) ?>" target="_blank"
                                                class="btn btn-info btn-sm">
                                                <i class="bi bi-info-circle"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-danger">Belum diunggah</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>

                            <a href="pendaftar.php" class="btn btn-secondary mt-3">Kembali ke Daftar Pendaftar</a>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <script src="assets/compiled/js/app.js"></script>
    <script src="assets/extensions/jquery/jquery.min.js"></script>
    
    <?php if ($id == 0): ?>
    <script src="assets/extensions/apexcharts/apexcharts.min.js"></script>
    <script>
        // Trend Chart
        var optionsTrend = {
            chart: {
                type: 'area',
                height: 350,
                animations: { enabled: false },
                toolbar: { show: false }
            },
            series: [{
                name: 'Pendaftar',
                data: <?= json_encode(array_column($chart_trend_data, 'count')) ?>
            }],
            xaxis: {
                categories: <?= json_encode(array_map(function($d) { return date('d M', strtotime($d)); }, array_column($chart_trend_data, 'date'))) ?>,
                labels: { rotate: -45 }
            },
            colors: ['#435ebe'],
            stroke: { curve: 'smooth' },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.9, stops: [0, 90, 100] }
            }
        };
        var chartTrend = new ApexCharts(document.querySelector("#chart-registration-trend"), optionsTrend);
        chartTrend.render();

        // Distribution Chart
        var optionsDist = {
            chart: {
                type: 'donut',
                width: '100%',
                height: 350,
                animations: { enabled: false }
            },
            series: <?= json_encode(array_values($chart_status_data)) ?>,
            labels: <?= json_encode(array_keys($chart_status_data)) ?>,
            colors: ['#435ebe', '#f39c12', '#198754', '#dc3545'],
            legend: { position: 'bottom' },
            plotOptions: {
                pie: {
                    donut: { size: '65%' }
                }
            }
        };
        var chartDist = new ApexCharts(document.querySelector("#chart-status-distribution"), optionsDist);
        chartDist.render();
    </script>
    <?php endif; ?>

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
</body>

</html>
