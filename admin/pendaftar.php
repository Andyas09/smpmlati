<?php
session_start();
include '../koneksi.php';
$query = "SELECT id, nama_lengkap, status_pembayaran, bukti, nisn, nama_sekolah, status 
          FROM pendaftaran 
          WHERE nama_lengkap IS NOT NULL AND nama_lengkap != ''
            AND nisn IS NOT NULL AND nisn != ''
            AND nama_sekolah IS NOT NULL AND nama_sekolah != ''
            AND status IN ('Belum Diverifikasi', 'Diverifikasi', 'Tidak Lulus', 'Lulus')
            AND status_pembayaran = 'Berhasil'
          ORDER BY id DESC 
          LIMIT 10";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Data Pendaftar</title>



    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC"
        type="image/png">

    <link rel="stylesheet" href="assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">


    <link rel="stylesheet" href="./assets/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="./assets/compiled/css/app.css">
    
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
                        <h3>Data Pendaftar</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Data Pendaftar</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <h4>Data Pendaftar Terbaru</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive datatable-minimal">
                            <table class="table" id="table2">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NISN</th>
                                        <th>Asal Sekolah</th>
                                        <th>Status</th>
                                        <th>Status Pembayaran</th>
                                        <th>Bukti Pembayaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                            <td><?= htmlspecialchars($row['nisn']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_sekolah']) ?></td>
                                            <td>
                                                <?php
                                                $status = strtolower($row['status']);
                                                if ($status == 'lulus') {
                                                    echo '<span class="badge bg-success">Lulus</span>';
                                                } elseif ($status == 'tidak lulus') {
                                                    echo '<span class="badge bg-danger">Tidak Lulus</span>';
                                                } elseif ($status == 'belum diverifikasi') {
                                                    echo '<span class="badge bg-warning text-dark">Belum Diverifikasi</span>';
                                                } elseif ($status == 'diverifikasi') {
                                                    echo '<span class="badge bg-primary">Diverifikasi</span>';
                                                } else {
                                                    echo '<span class="badge bg-secondary">' . ucfirst($row['status']) . '</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $status = strtolower($row['status_pembayaran']);
                                                if ($status == 'berhasil') {
                                                    echo '<span class="badge bg-success">Berhasil</span>';
                                                } elseif ($status == 'gagal') {
                                                    echo '<span class="badge bg-danger">Gagal</span>';
                                                } elseif ($status == 'pending') {
                                                    echo '<span class="badge bg-warning text-dark">Pending</span>';
                                                } else {
                                                    echo '<span class="badge bg-secondary">' . ucfirst($row['status_pembayaran']) . '</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="../assets/pembayaran/<?= htmlspecialchars($row['bukti']) ?>" target="_blank"
                                                    class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-file-earmark-image"></i> Lihat
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="detail_pendaftar.php?id=<?= $row['id'] ?>"
                                                        class="btn btn-sm icon btn-info" title="Lihat Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    <?php if (strtolower($row['status']) != 'lulus'): ?>
                                                        <?php if (strtolower($row['status']) == 'diverifikasi'): ?>
                                                            <button class="btn btn-sm icon btn-warning"
                                                                onclick="verifikasi(<?= $row['id'] ?>, '<?= $row['status'] ?>')" title="Batal Verifikasi">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                        <?php else: ?>
                                                            <button class="btn btn-sm icon btn-success"
                                                                onclick="verifikasi(<?= $row['id'] ?>, '<?= $row['status'] ?>')" title="Verifikasi">
                                                                <i class="bi bi-check-circle"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <div class="mt-4">
                                <a href="#" onclick="kirimPengumuman()" class="btn icon icon-left btn-primary rounded-pill shadow">
                                    <i class="bi bi-send-fill"></i> Kirim Undangan Seleksi
                                </a>
                            </div>
                        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function verifikasi(id, status) {
            if (status.toLowerCase() === 'diverifikasi') {
                Swal.fire({
                    title: 'Batalkan Verifikasi?',
                    text: "Status akan diubah menjadi Belum Diverifikasi.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, batalkan'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'verifikasi.php?id=' + id + '&aksi=batal';
                    }
                });
            } else {
                // Verifikasi
                Swal.fire({
                    title: 'Verifikasi Pendaftar?',
                    text: "Status akan diubah menjadi Diverifikasi.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, verifikasi'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'verifikasi.php?id=' + id + '&aksi=verifikasi';
                    }
                });
            }
        }
    </script>
    <?php if (isset($_SESSION['success'])): ?>
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: '<?= $_SESSION['success'] ?>',
                icon: 'success'
            });
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php elseif (isset($_SESSION['error'])): ?>
        <script>
            Swal.fire({
                title: 'Gagal!',
                text: '<?= $_SESSION['error'] ?>',
                icon: 'error'
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <script>
        function kirimPengumuman() {
            Swal.fire({
                title: 'Kirim Semua Undangan?',
                text: 'Semua pendaftar yang sudah diverifikasi akan dikirimkan undangan seleksi Wawancara.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Sedang Memproses...',
                        html: 'Sistem sedang membuat dokumen PDF dan mengirimkannya via WhatsApp.<br><b>Mohon jangan tutup halaman ini.</b>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    window.location.href = 'kirim_pengumuman.php';
                }
            });
        }
    </script>



        </div>
    </div>
</body>

</html>
