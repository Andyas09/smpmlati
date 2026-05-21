<?php
session_start();
include '../koneksi.php';
include 'menu.php';
$id = intval($_GET['id']);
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
    echo "Data tidak ditemukan.";
    exit;
}
$jalur = $data['jalur_pendaftaran'];
$id_siswa = intval($data['id_siswa']);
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
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin || Data Detail Pendaftar</title>



    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC"
        type="image/png">

    <link rel="stylesheet" href="assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">


    <link rel="stylesheet" href="./assets/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="./assets/compiled/css/app.css">
    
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
                        <h3>Data Pendaftar</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Data Detail Pendaftar</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="container">
                    <div class="card shadow-sm p-4">
                        <table class="table table-bordered">
                            <h4><span class="badge bg-primary">Data Diri</span></h4>
                            <tr>
                                <th>Jalur Pendaftaran</th>
                                <td><?= htmlspecialchars($data['jalur_pendaftaran']) ?></td>
                            </tr>
                            <tr>
                                <th>Jadwal Seleksi</th>
                                <td><?= date('d M Y', strtotime($jadwal)) ?></td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td><?= htmlspecialchars($data['nama_lengkap']) ?></td>
                            </tr>
                            <tr>
                                <th>Tempat Lahir</th>
                                <td><?= htmlspecialchars($data['tempat_lahir']) ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td><?= htmlspecialchars($data['tanggal_lahir']) ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                            </tr>
                            <tr>
                                <th>Agama</th>
                                <td><?= htmlspecialchars($data['agama']) ?></td>
                            </tr>
                            <tr>
                                <th>NIK</th>
                                <td><?= htmlspecialchars($data['nik']) ?></td>
                            </tr>
                            <tr>
                                <th>NISN</th>
                                <td><?= htmlspecialchars($data['nisn']) ?></td>
                            </tr>
                            <tr>
                                <th>Alamat Lengkap</th>
                                <td>
                                    <?= htmlspecialchars($data['alamat']) ?>,
                                    Kelurahan <?= htmlspecialchars($data['desa_nama']) ?>,
                                    Kecamatan <?= htmlspecialchars($data['kecamatan_nama']) ?>,
                                    <?= htmlspecialchars($data['kabupaten_nama']) ?>,
                                    Provinsi <?= htmlspecialchars($data['provinsi_nama']) ?>
                                </td>
                            </tr>

                        </table>
                        <table class="table table-bordered">
                            <h4><span class="badge bg-primary">Data Orang Tua</span></h4>
                            <tr>
                                <th>Nama Orang Tua (Wali)</th>
                                <td><?= htmlspecialchars($data['nama_ortu']) ?></td>
                            </tr>
                            <tr>
                                <th>Pekerjaan</th>
                                <td><?= htmlspecialchars($data['pekerjaan']) ?></td>
                            </tr>
                            <tr>
                                <th>Penghasilan Per-Bulan</th>
                                <td>Rp. <?= htmlspecialchars($data['penghasilan']) ?></td>
                            </tr>
                            <tr>
                                <th>Berkas KTP</th>
                                <td>
                                    <a href="<?= htmlspecialchars($berkas['ktp_ortu']) ?>" target="_blank"
                                        class="btn btn-info">
                                        <i data-feather="info"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        </table>
                        <table class="table table-bordered">
                            <h4><span class="badge bg-primary">Data Sekolah</span></h4>
                            <tr>
                                <th>Nama Sekolah</th>
                                <td><?= htmlspecialchars($data['nama_sekolah']) ?></td>
                            </tr>
                            <tr>
                                <th>NPSN</th>
                                <td><?= htmlspecialchars($data['npsn']) ?></td>
                            </tr>
                            <tr>
                                <th>Alamat Sekolah</th>
                                <td><?= htmlspecialchars($data['alamat_sekolah']) ?></td>
                            </tr>
                        </table>
                        <table class="table table-bordered">
                            <h4><span class="badge bg-success">Data Nilai Rapor</span></h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Mata Pelajaran</th>
                                        <th>Semester 1</th>
                                        <th>Semester 2</th>
                                        <th>Semester 3</th>
                                        <th>Semester 4</th>
                                        <th>Semester 5</th>
                                    </tr>
                                </thead>
                                <tbody>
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
                                    <thead>
                                        <tr>
                                            <th>Berkas Rapor</th>
                                            <td>
                                                <a href="<?= htmlspecialchars($data['file_rapor']) ?>" target="_blank"
                                                    class="btn icon icon-left btn-info">
                                                    <i data-feather="info"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    </thead>
                                </tbody>
                            </table>
                        </table>
                        <table class="table table-bordered">
                            <h4><span class="badge bg-success">Data Berkas</span></h4>
                            <?php
                            $no = 1;
                            foreach ($foto_list as $nama_file): ?>
                                <tr>
                                    <th>Foto3x4 <?= $no++ ?></th>
                                    <td>
                                        <a href="<?= htmlspecialchars($nama_file['nama_file']) ?>" target="_blank"
                                            class="btn icon icon-left btn-info">
                                            <i data-feather="info"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                        <table class="table table-bordered">
                            <tr>
                                <th>Kartu Keluarga</th>
                                <td>
                                    <a href="<?= htmlspecialchars($berkas['kk']) ?>" target="_blank"
                                        class="btn btn-info">
                                        <i data-feather="info"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Akta Kelahiran</th>
                                <td>
                                    <a href="<?= htmlspecialchars($berkas['akta']) ?>" target="_blank"
                                        class="btn btn-info">
                                        <i data-feather="info"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Ijazah</th>
                                <td>
                                    <a href="<?= htmlspecialchars($berkas['skl']) ?>" target="_blank"
                                        class="btn btn-info">
                                        <i data-feather="info"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <a href="pendaftar.php" class="btn btn-secondary mt-3">Kembali</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
    </div>
    </script>
    <script src="assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>


    <script src="assets/compiled/js/app.js"></script>



    <script src="assets/extensions/jquery/jquery.min.js"></script>
    <script src="assets/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/static/js/pages/datatables.js"></script>

</body>

</html>
