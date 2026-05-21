<?php
include 'auth_pembayaran.php';
include_once '../koneksi.php';

$id_siswa = $_SESSION['user_login']['id'] ?? null;
$id_pendaftaran = null;
if ($id_siswa) {
    $q = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE id_siswa = '$id_siswa' LIMIT 1");
    $row = mysqli_fetch_assoc($q);
    $id_pendaftaran = $row['id'] ?? null;
}
$berkas = [];
$foto3x4 = [];
if ($id_pendaftaran) {
    $berkas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berkas WHERE id_pendaftaran = $id_pendaftaran"));
    $foto_q = mysqli_query($conn, "SELECT nama_file FROM foto3x4 WHERE id_pendaftaran = $id_pendaftaran");
    while ($f = mysqli_fetch_assoc($foto_q)) {
        $foto3x4[] = $f['nama_file'];
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkas | Siswa</title>



    <link rel="stylesheet" href="../admin/assets/compiled/css/app.css">
    
    <link rel="stylesheet" href="../admin/assets/extensions/filepond/filepond.css">
    <link rel="stylesheet" href="../admin/assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.css">
    <link rel="stylesheet" href="../admin/assets/extensions/toastify-js/src/toastify.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .card-custom {
            border: none;
            border-top: 5px solid;
            border-radius: 1rem !important;
            margin-bottom: 2rem;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .uploaded-label {
            font-weight: 600;
            color: #4b4b4b;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 0.5rem;
        }
        .instruction-box {
            background-color: #f8f9fa;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            border-left: 4px solid #dee2e6;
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
                             Upload Berkas Persyaratan
                        </h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Upload Berkas</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section class="section">
                <form action="simpan_berkas.php" method="POST" enctype="multipart/form-data" id="formBerkas">
                    <div class="row">
                        <!-- FOTO 3X4 -->
                        <div class="col-12">
                            <div class="card card-custom border-primary shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-primary mb-0">
                                        <i class="bi bi-image"></i> Pas Foto 3x4
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="instruction-box border-primary-subtle">
                                        <i class="bi bi-info-circle text-primary me-2"></i>
                                        Unggah 1-3 foto ukuran 3x4 dengan latar belakang biru. Format: JPG/PNG, Maks 2MB.
                                    </div>
                                    <input type="file" name="foto3x4[]" class="multiple-files-filepond" multiple>

                                    <?php if (!empty($foto3x4)): ?>
                                            <div class="mt-4">
                                                <label class="uploaded-label"><i class="bi bi-check-circle-fill text-success"></i> Foto Terunggah:</label>
                                                <div class="d-flex flex-wrap gap-3">
                                                    <?php foreach ($foto3x4 as $foto): ?>
                                                            <div class="position-relative">
                                                                <img src="<?= $foto ?>" width="110" class="img-thumbnail rounded-3 shadow-sm border-0">
                                                            </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- KARTU KELUARGA -->
                        <div class="col-md-6 col-12">
                            <div class="card card-custom border-success shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-success mb-0">
                                        <i class="bi bi-people"></i> Kartu Keluarga
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="instruction-box border-success-subtle">
                                        <i class="bi bi-info-circle text-success me-2"></i>
                                        Pastikan data KK terbaru dan terlihat jelas.
                                    </div>
                                    <input type="file" name="kk" class="image-preview-filepond">
                                    <?php if (!empty($berkas['kk'])): ?>
                                            <div class="d-flex align-items-center justify-content-between mt-3 p-2 bg-light rounded-3">
                                                <span class="text-success fw-bold"><i class="bi bi-file-earmark-check"></i> File Tersimpan</span>
                                                <a href="<?= $berkas['kk'] ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill">
                                                    <i class="bi bi-eye"></i> Lihat Berkas
                                                </a>
                                            </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- AKTA -->
                        <div class="col-md-6 col-12">
                            <div class="card card-custom border-info shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-info mb-0">
                                        <i class="bi bi-file-earmark-person"></i> Akta Kelahiran
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="instruction-box border-info-subtle">
                                        <i class="bi bi-info-circle text-info me-2"></i>
                                        Scan asli Akta Kelahiran calon siswa.
                                    </div>
                                    <input type="file" name="akta" class="image-exif-filepond">
                                    <?php if (!empty($berkas['akta'])): ?>
                                            <div class="d-flex align-items-center justify-content-between mt-3 p-2 bg-light rounded-3">
                                                <span class="text-info fw-bold"><i class="bi bi-file-earmark-check"></i> File Tersimpan</span>
                                                <a href="<?= $berkas['akta'] ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill">
                                                    <i class="bi bi-eye"></i> Lihat Berkas
                                                </a>
                                            </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- KTP ORTU -->
                        <div class="col-md-6 col-12">
                            <div class="card card-custom border-warning shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-warning mb-0">
                                        <i class="bi bi-card-heading"></i> KTP Orang Tua
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="instruction-box border-warning-subtle">
                                        <i class="bi bi-info-circle text-warning me-2"></i>
                                        Upload KTP Ayah / Ibu / Wali.
                                    </div>
                                    <input type="file" name="ktp_ortu" class="image-filter-filepond">
                                    <?php if (!empty($berkas['ktp_ortu'])): ?>
                                            <div class="d-flex align-items-center justify-content-between mt-3 p-2 bg-light rounded-3">
                                                <span class="text-warning fw-bold"><i class="bi bi-file-earmark-check"></i> File Tersimpan</span>
                                                <a href="<?= $berkas['ktp_ortu'] ?>" target="_blank" class="btn btn-sm btn-outline-warning rounded-pill">
                                                    <i class="bi bi-eye"></i> Lihat Berkas
                                                </a>
                                            </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- SKL -->
                        <div class="col-md-6 col-12">
                            <div class="card card-custom border-secondary shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h4 class="section-title text-secondary mb-0">
                                        <i class="bi bi-journal-check"></i> Ijazah / SKL
                                    </h4>
                                </div>
                                <div class="card-body p-4">
                                    <div class="instruction-box border-secondary-subtle">
                                        <i class="bi bi-info-circle text-secondary me-2"></i>
                                        Ijazah SD/MI atau Surat Keterangan Lulus.
                                    </div>
                                    <input type="file" name="skl" class="image-resize-filepond">
                                    <?php if (!empty($berkas['skl'])): ?>
                                            <div class="d-flex align-items-center justify-content-between mt-3 p-2 bg-light rounded-3">
                                                <span class="text-secondary fw-bold"><i class="bi bi-file-earmark-check"></i> File Tersimpan</span>
                                                <a href="<?= $berkas['skl'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                                    <i class="bi bi-eye"></i> Lihat Berkas
                                                </a>
                                            </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-center mb-5 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow d-inline-flex align-items-center gap-2">
                            <i class="bi bi-cloud-upload"></i> Simpan Berkas
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
    <script src="../admin/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../admin/assets/compiled/js/app.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-image-filter/filepond-plugin-image-filter.min.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js"></script>
    <script src="../admin/assets/extensions/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js"></script>
    <script src="../admin/assets/extensions/filepond/filepond.js"></script>
    <script src="../admin/assets/extensions/toastify-js/src/toastify.js"></script>
    <script src="../admin/assets/static/js/pages/filepond.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Confirmation on submit
        document.getElementById('formBerkas').addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Simpan Berkas?',
                text: "Pastikan semua file yang dipilih sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Upload',
                cancelButtonText: 'Batal',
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
    </script>
    <?php if (isset($_SESSION['berhasil_upload'])): ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '<?= $_SESSION['berhasil_upload']; ?>',
                    showConfirmButton: false,
                    timer: 2000,
                    showClass: { popup: '' },
                    hideClass: { popup: '' }
                });
            </script>
            <?php unset($_SESSION['berhasil_upload']); ?>
    <?php endif; ?>
        </div>
    </div>
</body>

</html>


