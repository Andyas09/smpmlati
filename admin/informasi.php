<?php
session_start();
require_once '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM informasi");
$info = mysqli_fetch_array($query);
$jadwal = mysqli_query($conn, "SELECT * FROM jadwal");
$visimisi = mysqli_query($conn, "SELECT * FROM visimisi");
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Landing Page</title>



    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC"
        type="image/png">

    <link rel="stylesheet" href="assets/extensions/simple-datatables/style.css">


    <link rel="stylesheet" href="./assets/compiled/css/table-datatable.css">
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
                            <h3>Kelola Landing Page</h3>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Kelola</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Visi & Misi</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Visi</th>
                                        <th>Misi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($vm = mysqli_fetch_assoc($visimisi)): ?>
                                        <tr>
                                            <td><?= $vm['visi'] ?></td>
                                            <td><?= $vm['misi'] ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#editModal<?= $vm['id'] ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal<?= $vm['id'] ?>" tabindex="-1"
                                            aria-labelledby="modalLabel<?= $vm['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <form action="update_visimisi.php" method="POST">
                                                    <input type="hidden" name="id" value="<?= $vm['id'] ?>">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="modalLabel<?= $vm['id'] ?>">Edit
                                                                Visi & Misi</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group mb-3">
                                                                <label for="visi<?= $vm['id'] ?>">Visi</label>
                                                                <textarea class="form-control visi-editor"
                                                                    id="visi<?= $vm['id'] ?>" name="visi"
                                                                    rows="4"><?= htmlspecialchars($vm['visi']) ?></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="misi<?= $vm['id'] ?>">Misi</label>
                                                                <textarea class="form-control misi-editor"
                                                                    id="misi<?= $vm['id'] ?>" name="misi"
                                                                    rows="4"><?= htmlspecialchars($vm['misi']) ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-success">Simpan</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Informasi Pendaftaran</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Persyaratan</th>
                                        <th>Biaya Pendidikan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?= $info['syarat'] ?></td>
                                        <td><?= $info['biaya'] ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#editInformasiModal">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Modal Edit -->
                <div class="modal fade" id="editInformasiModal" tabindex="-1" aria-labelledby="editInformasiLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <form action="update_informasi.php" method="POST">
                            <input type="hidden" name="id" value="<?= $info['id'] ?>">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Informasi Pendaftaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group mb-3">
                                        <label for="persyaratan">Persyaratan</label>
                                        <textarea name="syarat" id="persyaratan"
                                            class="form-control"><?= $info['syarat'] ?></textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="biaya">Biaya Pendidikan</label>
                                        <textarea name="biaya" id="biaya"
                                            class="form-control"><?= $info['biaya'] ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <?php
                $jadwal = mysqli_query($conn, "SELECT * FROM jadwal");
                ?>

                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Jadwal Pendaftaran</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Pendaftaran</th>
                                        <th>Seleksi</th>
                                        <th>Pengumuman</th>
                                        <th>Daftar Ulang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($j = mysqli_fetch_assoc($jadwal)): ?>
                                        <tr>
                                            <td><?= date('d-m-Y', strtotime($j['m_daftar'])) ?> s/d
                                                <?= date('d-m-Y', strtotime($j['s_daftar'])) ?>
                                            </td>
                                            <td><?= date('d-m-Y', strtotime($j['m_seleksi'])) ?> s/d
                                                <?= date('d-m-Y', strtotime($j['s_seleksi'])) ?>
                                            </td>
                                            <td><?= date('d-m-Y', strtotime($j['pengumuman'])) ?></td>
                                            <td><?= date('d-m-Y', strtotime($j['m_ulang'])) ?> s/d
                                                <?= date('d-m-Y', strtotime($j['s_ulang'])) ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#editModalJadwal<?= $j['id'] ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="editModalJadwal<?= $j['id'] ?>" tabindex="-1"
                                            aria-labelledby="editLabel<?= $j['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <form action="update_jadwal.php" method="POST">
                                                    <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editLabel<?= $j['id'] ?>">Edit
                                                                Jadwal</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body row g-3">
                                                            <div class="col-md-6">
                                                                <label>Pendaftaran Mulai</label>
                                                                <input type="date" name="pendaftaran_mulai"
                                                                    value="<?= $j['m_daftar'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Pendaftaran Selesai</label>
                                                                <input type="date" name="pendaftaran_selesai"
                                                                    value="<?= $j['s_daftar'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Seleksi Mulai</label>
                                                                <input type="date" name="seleksi_mulai"
                                                                    value="<?= $j['m_seleksi'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Seleksi Selesai</label>
                                                                <input type="date" name="seleksi_selesai"
                                                                    value="<?= $j['s_seleksi'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Pengumuman</label>
                                                                <input type="date" name="pengumuman"
                                                                    value="<?= $j['pengumuman'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Daftar Ulang Mulai</label>
                                                                <input type="date" name="daftarulang_mulai"
                                                                    value="<?= $j['m_ulang'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Daftar Ulang Selesai</label>
                                                                <input type="date" name="daftarulang_selesai"
                                                                    value="<?= $j['s_ulang'] ?>" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-success">Simpan</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    </script>
    <script src="assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>


    <script src="assets/compiled/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




    <script src="assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
    <script src="assets/static/js/pages/simple-datatables.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let initializedEditors = new Set();

            const handleCKEditorInit = (selector) => {
                const el = document.querySelector(selector);
                if (el && !initializedEditors.has(el.id)) {
                    ClassicEditor
                        .create(el)
                        .then(() => {
                            initializedEditors.add(el.id);
                        })
                        .catch(error => console.error(error));
                }
            };

            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('shown.bs.modal', function () {
                    const id = this.getAttribute('id');
                    handleCKEditorInit(`#visi${id.replace('editModal', '')}`);
                    handleCKEditorInit(`#misi${id.replace('editModal', '')}`);
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            ClassicEditor
                .create(document.querySelector('#persyaratan'))
                .catch(error => console.error(error));

            ClassicEditor
                .create(document.querySelector('#biaya'))
                .catch(error => console.error(error));
        });
    </script>

    <?php if (isset($_SESSION['pesan']) && $_SESSION['pesan'] == 'update_berhasil'): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Visi & Misi berhasil diperbarui!',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
        <?php unset($_SESSION['pesan']); endif; ?>
    <?php if (isset($_GET['update']) && $_GET['update'] === 'success'): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jadwal berhasil diperbarui.',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    <?php endif; ?>



        </div>
    </div>
</body>

</html>
