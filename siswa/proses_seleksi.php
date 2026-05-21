<?php
session_start();
include '../koneksi.php';
$id_siswa = $_SESSION['user_login']['id'];
$jalur = $_SESSION['user_login']['jalur'];

if ($jalur == 'Reguler') {
    $jadwalWawancara = $_POST['jadwal_wawancara'];
    $kemampuanQuran = $_POST['kemampuan_quran'];
    $query = "INSERT INTO seleksi_reguler (id_siswa, jadwal, quran) 
              VALUES ('$id_siswa', '$jadwalWawancara', '$kemampuanQuran')";

} elseif ($jalur == 'Prestasi') {
    $jenisPrestasi = $_POST['jenis_prestasi'];
    $tingkat = $_POST['tingkat'];
    $deskripsi = $_POST['deskripsi'];
    $jadwalWawancara = $_POST['jadwal_wawancara'];
    $kemampuanQuran = $_POST['kemampuan_quran'];

    $fileName = $_FILES['sertifikat']['name'];
    $tmpName = $_FILES['sertifikat']['tmp_name'];
    $uploadDir = '../assets/berkas/';
    $uploadPath = $uploadDir . basename($fileName);

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (move_uploaded_file($tmpName, $uploadPath)) {
        $query = "INSERT INTO seleksi_prestasi (id_siswa, jadwal, jenis_prestasi, tingkat, sertifikat, deskripsi, quran) 
                  VALUES ('$id_siswa', '$jadwalWawancara', '$jenisPrestasi', '$tingkat', '$fileName', '$deskripsi', '$kemampuanQuran')";
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'message' => 'Gagal mengupload sertifikat. Pastikan file valid.'
        ];
        header('Location: dashboard.php');
        exit;
    }
} else {
    $_SESSION['alert'] = [
        'type' => 'error',
        'message' => 'Jalur pendaftaran tidak dikenali.'
    ];
    header('Location: dashboard.php');
    exit;
}
$result = mysqli_query($conn, $query);
if ($result) {
    $_SESSION['alert'] = [
        'type' => 'success',
        'message' => 'Data seleksi berhasil disimpan.'
    ];
} else {
    $_SESSION['alert'] = [
        'type' => 'error',
        'message' => 'Terjadi kesalahan saat menyimpan data: ' . mysqli_error($conn)
    ];
}

header('Location: jalur.php');
exit;


