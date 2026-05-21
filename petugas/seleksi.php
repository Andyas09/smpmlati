<?php
session_start();
include '../koneksi.php';
include 'menu.php';
$query_prestasi = "
SELECT 
  p.id, 
  p.nama_lengkap, 
  p.nisn, 
  p.nama_sekolah, 
  p.status AS status_pendaftaran,
  sp.status AS status_seleksi,
  sp.jadwal,
  sp.id AS id_seleksi
FROM seleksi_prestasi sp
JOIN pendaftaran p ON sp.id_siswa = p.id_siswa
WHERE p.nama_lengkap IS NOT NULL AND p.nama_lengkap != ''
  AND p.nisn IS NOT NULL AND p.nisn != ''
  AND p.nama_sekolah IS NOT NULL AND p.nama_sekolah != ''
  AND p.status IS NOT NULL AND p.status != ''
ORDER BY p.id DESC
LIMIT 10
";

$result_prestasi = mysqli_query($conn, $query_prestasi);

$query_reguler = "
SELECT 
  p.id, 
  p.nama_lengkap, 
  p.nisn, 
  p.nama_sekolah, 
  p.status AS status_pendaftaran,
  sp.status AS status_seleksi,
  sp.jadwal,
  sp.id AS id_seleksi
FROM seleksi_reguler sp
JOIN pendaftaran p ON sp.id_siswa = p.id_siswa
WHERE p.nama_lengkap IS NOT NULL AND p.nama_lengkap != ''
  AND p.nisn IS NOT NULL AND p.nisn != ''
  AND p.nama_sekolah IS NOT NULL AND p.nama_sekolah != ''
  AND p.status IS NOT NULL AND p.status != ''
ORDER BY p.id DESC
LIMIT 10
";

$result_reguler = mysqli_query($conn, $query_reguler);

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas | Data Seleksi</title>



    <link rel="shortcut icon" href="../admin/assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC"
        type="image/png">

    <link rel="stylesheet" href="../admin/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">


    <link rel="stylesheet" href="../admin/assets/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
    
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
                        <h3>Seleksi Pendaftar</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Seleksi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <h4>Jalur Reguler</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive datatable-minimal">
                            <table class="table" id="table-reguler">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NISN</th>
                                        <th>Tanggal Seleksi</th>
                                        <th>Status Seleksi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result_reguler)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                            <td><?= htmlspecialchars($row['nisn']) ?></td>
                                            <?php
                                            setlocale(LC_TIME, 'id_ID.UTF-8');
                                            setlocale(LC_TIME, 'IND');
                                            $tanggal = strtotime($row['jadwal']);
                                            $format = strftime('%A, %d %B %Y', $tanggal);
                                            ?>
                                            <td><?= htmlspecialchars(ucwords($format)) ?></td>

                                            <td>
                                                <?php
                                                $status = strtolower($row['status_seleksi']);
                                                if ($status == 'diseleksi') {
                                                    echo '<span class="badge bg-success">Diseleksi</span>';
                                                } elseif ($status == 'belum seleksi') {
                                                    echo '<span class="badge bg-danger">Belum Seleksi</span>';
                                                } else {
                                                    echo '<span class="badge bg-secondary">' . ucfirst($row['status_seleksi']) . '</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if (strtolower($row['status_seleksi']) === 'diseleksi'): ?>
                                                    <span class="badge bg-success">Sudah Diseleksi</span>
                                                <?php else: ?>
                                                    <button class="btn btn-success"
                                                        onclick="bukaModalSeleksi(<?= $row['id_seleksi'] ?>)">
                                                        <i data-feather="check-circle" class="me-1"></i> Seleksi
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <h4>Jalur Prestasi</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive datatable-minimal">
                            <table class="table" id="table-prestasi">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NISN</th>
                                        <th>Tanggal Seleksi</th>
                                        <th>Status Seleksi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result_prestasi)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                            <td><?= htmlspecialchars($row['nisn']) ?></td>
                                            <?php
                                            setlocale(LC_TIME, 'id_ID.UTF-8');
                                            setlocale(LC_TIME, 'IND');
                                            $tanggal = strtotime($row['jadwal']);
                                            $format = strftime('%A, %d %B %Y', $tanggal);
                                            ?>
                                            <td><?= htmlspecialchars(ucwords($format)) ?></td>

                                            <td>
                                                <?php
                                                $status = strtolower($row['status_seleksi']);
                                                if ($status == 'diseleksi') {
                                                    echo '<span class="badge bg-success">Diseleksi</span>';
                                                } elseif ($status == 'belum seleksi') {
                                                    echo '<span class="badge bg-danger">Belum Seleksi</span>';
                                                } else {
                                                    echo '<span class="badge bg-secondary">' . ucfirst($row['status_seleksi']) . '</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="detail_prestasi.php?id=<?= $row['id_seleksi'] ?>"
                                                    class="btn icon icon-left btn-info">
                                                    <i data-feather="info"></i> Lihat Data
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Modal Seleksi (Moved Outside Loop) -->
        <div class="modal fade" id="modalSeleksi" tabindex="-1" aria-labelledby="modalSeleksiLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-3">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="modalSeleksiLabel">Input Nilai Seleksi</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="simpan_reguler.php" method="POST" id="formSeleksi">
                        <div class="modal-body">
                            <input type="hidden" name="id" id="seleksiId">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="matematika" class="form-label">🧮 Matematika</label>
                                    <input type="number" name="matematika" class="form-control" id="matematika" min="0" max="100" placeholder="0 - 100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="bindo" class="form-label">📘 Bahasa Indonesia</label>
                                    <input type="number" name="bindo" class="form-control" id="bindo" min="0" max="100" placeholder="0 - 100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="pai" class="form-label">📖 PAI</label>
                                    <input type="number" name="pai" placeholder="0 - 100" class="form-control" id="pai" min="0" max="100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="quran" class="form-label">🕌 Kemampuan Membaca Qur'an</label>
                                    <input type="number" name="quran" class="form-control" id="quran" min="0" max="100" placeholder="0 - 100" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-success" id="btnSimpanSeleksi">
                                Simpan & Seleksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </script>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>


    <script src="../admin/assets/compiled/js/app.js"></script>



    <script src="../admin/assets/extensions/jquery/jquery.min.js"></script>
    <script src="../admin/assets/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../admin/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="../admin/assets/static/js/pages/datatables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function bukaModalSeleksi(id) {
            document.getElementById('seleksiId').value = id;
            let modal = new bootstrap.Modal(document.getElementById('modalSeleksi'));
            modal.show();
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
        $(document).ready(function () {
            $('#table-reguler').DataTable();
            $('#table-prestasi').DataTable();
        });
    </script>
    <script>
        document.getElementById("btnSimpanSeleksi").addEventListener("click", function () {
            Swal.fire({
                title: 'Yakin ingin menyimpan seleksi?',
                text: "Data nilai akan disimpan dan status akan menjadi 'diseleksi'.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("formSeleksi").submit();
                }
            });
        });
    </script>





        </div>
    </div>
</body>

</html>
