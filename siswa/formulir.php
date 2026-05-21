<?php
include 'auth_pembayaran.php';
include_once '../koneksi.php';

$id_siswa = $_SESSION['user_login']['id'];
$sql = "SELECT * FROM pendaftaran WHERE id_siswa = '$id_siswa' LIMIT 1";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $pendaftaran = mysqli_fetch_assoc($result);
    $id_pendaftaran = $pendaftaran['id'];
    $query_nilai = mysqli_query($conn, "SELECT * FROM nilai_rapor WHERE pendaftaran_id = '$id_pendaftaran'");
    $nilai_rapor = [];
    while ($row_nilai = mysqli_fetch_assoc($query_nilai)) {
        $nilai_rapor[$row_nilai['mapel']] = [
            'iv1' => $row_nilai['iv1'],
            'iv2' => $row_nilai['iv2'],
            'v1' => $row_nilai['v1'],
            'v2' => $row_nilai['v2'],
            'vi1' => $row_nilai['vi1']
        ];
    }
} else {
    $_SESSION['alert'] = [
        'type' => 'warning',
        'title' => 'Data Tidak Ditemukan',
        'text' => 'Anda belum melakukan pendaftaran.'
    ];
    header("Location: logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir | Siswa</title>
    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .card-custom {
            border: none;
            border-top: 5px solid;
            border-radius: 1rem !important;
            margin-bottom: 2rem;
        }
        .form-label, .form-group label {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4b4b4b;
            margin-bottom: 0.5rem;
        }
        .form-label i, .form-group label i {
            color: #6c757d;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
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
            <div class="page-title mb-4">
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3 class="d-flex align-items-center gap-2">
                             Formulir Pendaftaran
                        </h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Formulir Pendaftaran</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section id="multiple-column-form">
                <form class="form" action="simpan.php" method="POST" enctype="multipart/form-data" id="formPendaftaran">
                    <div class="row match-height">
                        <!-- Data Diri -->
                        <div class="col-12">
                            <div class="card card-custom border-success shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-success mb-0">
                                        <i class="bi bi-person-circle"></i> Data Diri Calon Siswa
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="nama_lengkap"><i class="bi bi-person"></i> Nama Lengkap</label>
                                                <input type="text"
                                                    value="<?= isset($_SESSION['user_login']['nama']) ? htmlspecialchars($_SESSION['user_login']['nama']) : 'Nama Siswa'; ?>"
                                                    id="nama_lengkap" class="form-control rounded-3 bg-light"
                                                    placeholder="Nama Lengkap" name="nama_lengkap" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="tempat_lahir"><i class="bi bi-geo"></i> Tempat Lahir</label>
                                                <input type="text" id="tempat_lahir" class="form-control rounded-3"
                                                    placeholder="Tempat Lahir"
                                                    value="<?= $pendaftaran['tempat_lahir']; ?>"
                                                    name="tempat_lahir" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="tanggal_lahir"><i class="bi bi-calendar-date"></i> Tanggal Lahir</label>
                                                <input type="date" id="tanggal_lahir" class="form-control rounded-3"
                                                    value="<?= $pendaftaran['tanggal_lahir']; ?>"
                                                    name="tanggal_lahir" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="nik"><i class="bi bi-card-text"></i> NIK</label>
                                                <input type="number" id="nik" class="form-control rounded-3"
                                                    placeholder="16 Digit NIK" value="<?= $pendaftaran['nik']; ?>"
                                                    name="nik" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="nisn"><i class="bi bi-hash"></i> NISN</label>
                                                <input type="number" id="nisn" class="form-control rounded-3"
                                                    name="nisn" value="<?= $pendaftaran['nisn']; ?>"
                                                    placeholder="10 Digit NISN" required>
                                            </div>
                                        </div>
                                        
                                        <!-- Alamat Selection -->
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="provinsi"><i class="bi bi-map"></i> Provinsi</label>
                                                <select name="provinsi" class="form-select rounded-3" id="provinsi" required>
                                                    <option value="">Pilih Provinsi</option>
                                                    <?php
                                                    // Removed hardcoded $conn since it is already included at the top
                                                    $provinsi = mysqli_query($conn, "SELECT * FROM provinces");
                                                    $id_provinsi_terpilih = $pendaftaran['provinsi'];
                                                    while ($row = mysqli_fetch_assoc($provinsi)) {
                                                        $selected = ($row['id'] == $id_provinsi_terpilih) ? 'selected' : '';
                                                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="kota"><i class="bi bi-building"></i> Kota/Kabupaten</label>
                                                <select name="kota" class="form-select rounded-3" id="kota" required>
                                                    <option value="">Pilih Kota/Kabupaten</option>
                                                    <?php
                                                    $kota = mysqli_query($conn, "SELECT * FROM regencies WHERE province_id = '$id_provinsi_terpilih'");
                                                    $id_kota_terpilih = $pendaftaran['kota'];
                                                    while ($row = mysqli_fetch_assoc($kota)) {
                                                        $selected = ($row['id'] == $id_kota_terpilih) ? 'selected' : '';
                                                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="kecamatan"><i class="bi bi-signpost"></i> Kecamatan</label>
                                                <select name="kecamatan" class="form-select rounded-3" id="kecamatan" required>
                                                    <option value="">Pilih Kecamatan</option>
                                                    <?php
                                                    $id_kecamatan_terpilih = $pendaftaran['kecamatan'];
                                                    $id_kota_terpilih = $pendaftaran['kota'];
                                                    $kecamatan = mysqli_query($conn, "SELECT * FROM districts WHERE regency_id = '$id_kota_terpilih'");
                                                    while ($row = mysqli_fetch_assoc($kecamatan)) {
                                                        $selected = ($row['id'] == $id_kecamatan_terpilih) ? 'selected' : '';
                                                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="desa"><i class="bi bi-house"></i> Desa/Kelurahan</label>
                                                <select name="desa" class="form-select rounded-3" id="desa" required>
                                                    <option value="">Pilih Desa</option>
                                                    <?php
                                                    $id_kecamatan_terpilih = $pendaftaran['kecamatan'];
                                                    $id_desa_terpilih = $pendaftaran['desa'];
                                                    $desa = mysqli_query($conn, "SELECT * FROM villages WHERE district_id = '$id_kecamatan_terpilih'");
                                                    while ($row = mysqli_fetch_assoc($desa)) {
                                                        $selected = ($row['id'] == $id_desa_terpilih) ? 'selected' : '';
                                                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="alamat"><i class="bi bi-geo-alt"></i> Alamat Lengkap</label>
                                                <textarea class="form-control rounded-3"
                                                    placeholder="Nama Jalan, No. Rumah, RT/RW"
                                                    id="alamat" name="alamat"
                                                    rows="3" required><?= htmlspecialchars($pendaftaran['alamat']); ?></textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="jenis_kelamin"><i class="bi bi-gender-ambiguous"></i> Jenis Kelamin</label>
                                                <select class="form-select rounded-3" name="jenis_kelamin" id="jenis_kelamin" required>
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="Laki-Laki"
                                                        <?= $pendaftaran['jenis_kelamin'] == 'Laki-Laki' ? 'selected' : '' ?>>Laki-Laki</option>
                                                    <option value="Perempuan"
                                                        <?= $pendaftaran['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="agama"><i class="bi bi-moon-stars"></i> Agama</label>
                                                <select class="form-select rounded-3" name="agama" id="agama" required>
                                                    <option value="">Pilih Agama</option>
                                                    <option value="Islam" <?= $pendaftaran['agama'] == 'Islam' ? 'selected' : '' ?>>Islam</option>
                                                    <option value="Kristen" <?= $pendaftaran['agama'] == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                                                    <option value="Katolik" <?= $pendaftaran['agama'] == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                                                    <option value="Hindu" <?= $pendaftaran['agama'] == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                                                    <option value="Buddha" <?= $pendaftaran['agama'] == 'Buddha' ? 'selected' : '' ?>>Buddha</option>
                                                    <option value="Konghucu" <?= $pendaftaran['agama'] == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                                                    <option value="Lainnya" <?= $pendaftaran['agama'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Asal Sekolah -->
                        <div class="col-12">
                            <div class="card card-custom border-primary shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-primary mb-0">
                                        <i class="bi bi-mortarboard"></i> Data Asal Sekolah
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="nama_sekolah"><i class="bi bi-book"></i> Nama Sekolah Asal</label>
                                                <input type="text" id="nama_sekolah" class="form-control rounded-3"
                                                    placeholder="SD/MI Asal"
                                                    value="<?= $pendaftaran['nama_sekolah']; ?>"
                                                    name="nama_sekolah" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="npsn"><i class="bi bi-building-check"></i> NPSN Sekolah</label>
                                                <input type="number" id="npsn" class="form-control rounded-3"
                                                    placeholder="Input NPSN" value="<?= $pendaftaran['npsn']; ?>"
                                                    name="npsn" required>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="form-group">
                                                <label for="alamat_sekolah"><i class="bi bi-geo-alt"></i> Alamat Sekolah</label>
                                                <textarea class="form-control rounded-3" placeholder="Alamat lengkap sekolah asal"
                                                    id="alamat_sekolah" name="alamat_sekolah"
                                                    rows="2" required><?= htmlspecialchars($pendaftaran['alamat_sekolah']); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Orang Tua -->
                        <div class="col-12">
                            <div class="card card-custom border-info shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-info mb-0">
                                        <i class="bi bi-people"></i> Data Orang Tua / Wali
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-4 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="nama_ortu"><i class="bi bi-person-check"></i> Nama Lengkap</label>
                                                <input type="text" id="nama_ortu" class="form-control rounded-3"
                                                    placeholder="Nama Ayah/Ibu/Wali"
                                                    value="<?= $pendaftaran['nama_ortu']; ?>" name="nama_ortu" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="pekerjaan_ortu"><i class="bi bi-briefcase"></i> Pekerjaan</label>
                                                <select class="form-select rounded-3" name="pekerjaan_ortu" id="pekerjaan_ortu" required>
                                                    <option value="">Pilih Pekerjaan</option>
                                                    <?php
                                                    $jobs = ['Petani', 'Pedagang', 'PNS', 'TNI/Polri', 'Karyawan Swasta', 'Guru/Dosen', 'Wiraswasta', 'Buruh', 'Nelayan', 'Tidak Bekerja', 'Sudah Meninggal', 'Lainnya'];
                                                    foreach ($jobs as $job) {
                                                        $selected = ($pendaftaran['pekerjaan'] == $job) ? 'selected' : '';
                                                        echo "<option value=\"$job\" $selected>$job</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12 mb-3">
                                            <div class="form-group">
                                                <label for="penghasilan"><i class="bi bi-wallet2"></i> Penghasilan Perbulan</label>
                                                <select class="form-select rounded-3" name="penghasilan" id="penghasilan" required>
                                                    <option value="">Pilih Rentang Penghasilan</option>
                                                    <option value="< 500.000" <?= $pendaftaran['penghasilan'] == '< 500.000' ? 'selected' : '' ?>>< Rp 500.000</option>
                                                    <option value="500.000 - 1.000.000" <?= $pendaftaran['penghasilan'] == '500.000 - 1.000.000' ? 'selected' : '' ?>>Rp 500.000 - Rp 1.000.000</option>
                                                    <option value="1.000.001 - 2.000.000" <?= $pendaftaran['penghasilan'] == '1.000.001 - 2.000.000' ? 'selected' : '' ?>>Rp 1.000.001 - Rp 2.000.000</option>
                                                    <option value="2.000.001 - 3.000.000" <?= $pendaftaran['penghasilan'] == '2.000.001 - 3.000.000' ? 'selected' : '' ?>>Rp 2.000.001 - Rp 3.000.000</option>
                                                    <option value="3.000.001 - 5.000.000" <?= $pendaftaran['penghasilan'] == '3.000.001 - 5.000.000' ? 'selected' : '' ?>>Rp 3.000.001 - Rp 5.000.000</option>
                                                    <option value="5.000.001 - 10.000.000" <?= $pendaftaran['penghasilan'] == '5.000.001 - 10.000.000' ? 'selected' : '' ?>>Rp 5.000.001 - Rp 10.000.000</option>
                                                    <option value="> 10.000.000" <?= $pendaftaran['penghasilan'] == '> 10.000.000' ? 'selected' : '' ?>>> Rp 10.000.000</option>
                                                    <option value="Tidak Ada" <?= $pendaftaran['penghasilan'] == 'Tidak Ada' ? 'selected' : '' ?>>Tidak Ada</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nilai Rapor -->
                        <div class="col-12">
                            <div class="card card-custom border-warning shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-warning mb-0">
                                        <i class="bi bi-journal-check"></i> Input Nilai Rapor
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="alert alert-light-warning text-dark border-0 mb-4">
                                        <i class="bi bi-info-circle-fill text-warning me-2"></i>
                                        Masukkan nilai skala 0 - 100 untuk setiap semester yang diminta.
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered text-center align-middle">
                                            <thead class="table-light text-nowrap">
                                                <tr>
                                                    <th rowspan="2" class="align-middle">Mata Pelajaran</th>
                                                    <th colspan="2">Kelas IV</th>
                                                    <th colspan="2">Kelas V</th>
                                                    <th>Kelas VI</th>
                                                    <th rowspan="2" class="align-middle bg-light">Rata-rata</th>
                                                </tr>
                                                <tr>
                                                    <th>Smt 1</th>
                                                    <th>Smt 2</th>
                                                    <th>Smt 1</th>
                                                    <th>Smt 2</th>
                                                    <th>Smt 1</th>
                                                </tr>
                                            </thead>
                                            <tbody id="nilai-rapor-body">
                                                <?php
                                                $mapel = ['Pendidikan Pancasila', 'Bahasa Indonesia', 'Matematika', 'IPA'];
                                                foreach ($mapel as $i => $nama):
                                                    $nilai = isset($nilai_rapor[$nama]) ? $nilai_rapor[$nama] : [];
                                                    ?>
                                                        <tr>
                                                            <td class="text-start fw-bold"><?= $nama ?></td>
                                                            <?php foreach (['iv1', 'iv2', 'v1', 'v2', 'vi1'] as $s): ?>
                                                                    <td style="width: 100px;">
                                                                        <input type="number"
                                                                               name="nilai[<?= $i ?>][<?= $s ?>]"
                                                                               class="form-control text-center rounded-3 nilai-mapel nilai-<?= $s ?> nilai-mapel-<?= $i ?>"
                                                                               min="0" max="100"
                                                                               value="<?= isset($nilai[$s]) ? htmlspecialchars($nilai[$s]) : '' ?>" required>
                                                                    </td>
                                                            <?php endforeach; ?>
                                                            <td class="bg-light" style="width: 100px;">
                                                                <input type="text"
                                                                       name="rata_mapel[<?= $i ?>]"
                                                                       class="form-control text-center border-0 bg-transparent fw-bold rata-mapel"
                                                                       readonly>
                                                            </td>
                                                        </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot class="table-light fw-bold">
                                                <tr>
                                                    <td class="text-start">Rerata Per Semester</td>
                                                    <?php foreach (['iv1', 'iv2', 'v1', 'v2', 'vi1'] as $s): ?>
                                                            <td><input type="text" name="rata_<?= $s ?>"
                                                                    id="rata-<?= $s ?>" class="form-control text-center border-0 bg-transparent fw-bold" readonly>
                                                            </td>
                                                    <?php endforeach; ?>
                                                    <td class="bg-success text-white">
                                                        <input type="text" id="rata-total" name="rata_total"
                                                            class="form-control text-center border-0 bg-transparent text-white fw-bold" readonly>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="berkas_rapor"><i class="bi bi-cloud-upload"></i> Berkas Scan Rapor (PDF)</label>
                                                <div class="p-3 border rounded-4 bg-light-secondary mb-2">
                                                    <small class="d-block text-muted mb-2">Unggah file PDF gabungan rapor Kelas 4 (Smt 1&2), Kelas 5 (Smt 1&2), dan Kelas 6 (Smt 1).</small>
                                                    <input type="file" id="berkas_rapor" class="form-control rounded-3" name="berkas_rapor" <?= empty($pendaftaran['file_rapor']) ? 'required' : '' ?>>
                                                </div>
                                                <?php if (!empty($pendaftaran['file_rapor'])): ?>
                                                        <div class="d-flex align-items-center gap-2 mt-2">
                                                            <span class="badge bg-success"><i class="bi bi-check-lg"></i> Berkas Terunggah</span>
                                                            <a href="<?= $pendaftaran['file_rapor'] ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                                                <i class="bi bi-eye"></i> Lihat File
                                                            </a>
                                                        </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-center mb-5">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow d-inline-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle"></i> Simpan Pendaftaran
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapelCount = document.querySelectorAll('#nilai-rapor-body tr').length;
            const semesterKeys = ['iv1', 'iv2', 'v1', 'v2', 'vi1'];

            function hitungRata() {
                let jumlahPerSemester = { iv1: 0, iv2: 0, v1: 0, v2: 0, vi1: 0 };
                let totalSemuaNilai = 0;
                let totalNilaiCount = 0;

                for (let i = 0; i < mapelCount; i++) {
                    let totalMapel = 0;
                    let jumlahNilai = 0;

                    semesterKeys.forEach((s) => {
                        const el = document.querySelector(`.nilai-${s}.nilai-mapel-${i}`);
                        const val = parseFloat(el.value) || 0;

                        totalMapel += val;
                        if(el.value !== '') jumlahNilai++;

                        jumlahPerSemester[s] += val;
                        if(el.value !== '') {
                            totalSemuaNilai += val;
                            totalNilaiCount++;
                        }
                    });

                    const rataMapel = jumlahNilai ? (totalMapel / jumlahNilai).toFixed(2) : '0.00';
                    document.querySelector(`input[name="rata_mapel[${i}]"]`).value = rataMapel;
                }

                semesterKeys.forEach((s) => {
                    const rata = mapelCount ? (jumlahPerSemester[s] / mapelCount).toFixed(2) : '0.00';
                    document.getElementById(`rata-${s}`).value = rata;
                });

                const rataTotal = totalNilaiCount ? (totalSemuaNilai / totalNilaiCount).toFixed(2) : '0.00';
                document.getElementById('rata-total').value = rataTotal;
            }

            document.querySelectorAll('.nilai-mapel').forEach(input => {
                input.addEventListener('input', hitungRata);
            });
            hitungRata();
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#provinsi').change(function () {
                var idProv = $(this).val();
                $.get('get_regency.php', { id: idProv }, function (data) {
                    $('#kota').html(data);
                    $('#kecamatan').html('<option value="">Pilih Kecamatan</option>');
                    $('#desa').html('<option value="">Pilih Desa</option>');
                });
            });

            $('#kota').change(function () {
                var idKota = $(this).val();
                $.get('get_district.php', { id: idKota }, function (data) {
                    $('#kecamatan').html(data);
                    $('#desa').html('<option value="">Pilih Desa</option>');
                });
            });

            $('#kecamatan').change(function () {
                var idKec = $(this).val();
                $.get('get_villages.php', { id: idKec }, function (data) {
                    $('#desa').html(data);
                });
            });

            // Confirmation on submit
            $('#formPendaftaran').submit(function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Simpan Perubahan?',
                    text: "Pastikan semua data yang diinput sudah sesuai.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Cek Kembali',
                    confirmButtonColor: '#435ebe',
                    cancelButtonColor: '#6c757d',
                    showClass: { popup: '' },
                    hideClass: { popup: '' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
    <?php if (isset($_SESSION['alert'])): ?>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: '<?= $_SESSION['alert']['type'] ?>',
                    title: '<?= $_SESSION['alert']['title'] ?>',
                    text: '<?= $_SESSION['alert']['text'] ?>',
                    confirmButtonColor: '#435ebe',
                    showClass: { popup: '' },
                    hideClass: { popup: '' }
                });
            </script>
            <?php unset($_SESSION['alert']);
    endif; ?>
</body>

</html>


