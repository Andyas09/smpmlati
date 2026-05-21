<?php
include 'auth_pembayaran.php';
include_once '../koneksi.php';

$id_siswa = $_SESSION['user_login']['id'];
$id_siswa = $_SESSION['user_login']['id'];
$jalur = $_SESSION['user_login']['jalur'];
$status = 'BELUM_DAFTAR';
$seleksi_status = 'Belum Diseleksi';
if ($jalur == 'Reguler') {
    $query = "SELECT s.status AS hasil_status, hs.*
              FROM seleksi_reguler s
              LEFT JOIN hasil_seleksi_reguler hs ON hs.id_seleksi = s.id
              WHERE s.id_siswa = ?";
} else if ($jalur == 'Prestasi') {
    $query = "SELECT s.status, hs.*
              FROM seleksi_prestasi s
              LEFT JOIN hasil_seleksi_prestasi hs ON hs.id_seleksi = s.id
              WHERE s.id_siswa = ?";
} else {
    $query = null;
}
if ($query) {
    $id_siswa_esc = mysqli_real_escape_string($conn, $id_siswa);
    // Replace ? with actual value since we are using mysqli_query
    $final_query = str_replace("?", "'$id_siswa_esc'", $query);
    $result = mysqli_query($conn, $final_query);

    if ($row = mysqli_fetch_assoc($result)) {
        $status = $row['hasil_status'] ?? 'Belum Diseleksi';
        $seleksi_status = $row['hasil_status'] ?? 'Belum Diseleksi';
    }
}
// Hitung rata-rata nilai rapor dari tabel nilai_rapor
$q_rata = mysqli_query($conn, "
    SELECT AVG((iv1 + iv2 + v1 + v2 + vi1) / 5) as rata_rata 
    FROM nilai_rapor 
    WHERE pendaftaran_id = (SELECT id FROM pendaftaran WHERE id_siswa = $id_siswa_esc LIMIT 1)
");
$rata_data = mysqli_fetch_assoc($q_rata);
$nilai_rapor = number_format($rata_data['rata_rata'] ?? 0, 2);

$nilai_matematika = $row['nilai_matematika'] ?? '-';
$nilai_bindo = $row['nilai_bindo'] ?? '-';
$nilai_pai = $row['nilai_pai'] ?? '-';
$nilai_quran = $row['nilai_quran'] ?? '-';
switch ($status) {
    case 'Diseleksi':
        $warna = 'success';
        $icon = 'search';
        $judul = 'Di Seleksi';
        $pesan = 'Berkas dan Data Pendaftaran Serta Wawancara Anda sudah di seleksi. Nilai dapat Anda cek dibawah ini.';
        break;

    case 'Belum Diseleksi':
    default:
        $warna = 'secondary';
        $icon = 'info-circle';
        $judul = 'Belum Diseleksi';
        $pesan = 'Berkas Anda belum masuk ke tahap seleksi.';
        break;
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status | Siswa</title>

    <link rel="shortcut icon"
        href="data:image/svg+xml,%3csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2033%2034'%20fill-rule='evenodd'%20stroke-linejoin='round'%20stroke-miterlimit='2'%20xmlns:v='https://vecta.io/nano'%3e%3cpath%20d='M3%2027.472c0%204.409%206.18%205.552%2013.5%205.552%207.281%200%2013.5-1.103%2013.5-5.513s-6.179-5.552-13.5-5.552c-7.281%200-13.5%201.103-13.5%205.513z'%20fill='%23435ebe'%20fill-rule='nonzero'/%3e%3ccircle%20cx='16.5'%20cy='8.8'%20r='8.8'%20fill='%2341bbdd'/%3e%3c/svg%3e"
        type="image/x-icon">
    <link rel="shortcut icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC"
        type="image/png">

    <link rel="stylesheet" crossorigin href="../admin/assets/compiled/css/app.css">
    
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
                        <h3>Status Seleksi</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Status Seleksi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="container">
                    <div class="card border-start border-4 border-<?= $warna ?> shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-<?= $warna ?>">
                                <i class="bi bi-<?= $icon ?> me-2"></i>Status: <?= $judul ?>
                            </h5>
                            <p class="card-text mb-0"><?= $pesan ?></p>
                        </div>
                    </div>
                    <?php if ($status == 'Diseleksi'): ?>
                        <div class="card mt-3 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Detail Nilai Seleksi</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th scope="row" style="width: 30%"> Rata Rata Nilai Rapor</th>
                                                <td><?= $nilai_rapor ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Nilai Tes Matematika</th>
                                                <td><?= $nilai_matematika ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Nilai Tes Bahasa Indonesia</th>
                                                <td><?= $nilai_bindo ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Nilai Tes Pendidikan Agama Islam</th>
                                                <td><?= $nilai_pai ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Nilai Kemampuan Membaca AL Quran</th>
                                                <td><?= $nilai_quran ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
        </div>
    </div>
</body>

</html>


