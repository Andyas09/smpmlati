<?php
session_start();
require_once '../koneksi.php';

$id_siswa = $_SESSION['user_login']['id'];
$query = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE id_siswa = '$id_siswa' LIMIT 1");

if (!$query) {
    die("Query error: " . mysqli_error($conn));
}

$id_pendaftaran = mysqli_fetch_assoc($query);
if ($id_pendaftaran) {
    $pendaftaran_id = $id_pendaftaran['id'];
} else {
    die("Data pendaftaran tidak ditemukan.");
}


// Ambil data input
$nama = $_POST['nama_lengkap'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$nik = $_POST['nik'];
$provinsi = $_POST['provinsi'];
$kota = $_POST['kota'];
$kecamatan = $_POST['kecamatan'];
$desa = $_POST['desa'];
$alamat = $_POST['alamat'];
$nisn = $_POST['nisn'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];

$nama_sekolah = $_POST['nama_sekolah'];
$npsn = $_POST['npsn'];
$alamat_sekolah = $_POST['alamat_sekolah'];

$nama_ortu = $_POST['nama_ortu'];
$pekerjaan_ortu = $_POST['pekerjaan_ortu'];
$penghasilan = $_POST['penghasilan'];

// Cek apakah ada file baru yang diupload
$file_rapor_sql = "";
if (!empty($_FILES['berkas_rapor']['name'])) {
    $rapor_name = $_FILES['berkas_rapor']['name'];
    $rapor_tmp = $_FILES['berkas_rapor']['tmp_name'];
    $rapor_dir = '../assets/berkas/';
    $rapor_path = $rapor_dir . time() . '_' . basename($rapor_name);

    if (!is_dir($rapor_dir)) {
        mkdir($rapor_dir, 0777, true);
    }

    if (move_uploaded_file($rapor_tmp, $rapor_path)) {
        $file_rapor_sql = ", file_rapor = '$rapor_path'";
    } else {
        $_SESSION['alert'] = [
            'type' => 'danger',
            'title' => 'Upload Gagal',
            'text' => 'Gagal mengupload file rapor.'
        ];
        header("Location: formulir.php");
        exit;
    }
}

// UPDATE data utama
$sql = "UPDATE pendaftaran SET
            nama_lengkap = '$nama',
            tempat_lahir = '$tempat_lahir',
            tanggal_lahir = '$tanggal_lahir',
            nik = '$nik',
            provinsi = '$provinsi',
            kota = '$kota',
            kecamatan = '$kecamatan',
            desa = '$desa',
            alamat = '$alamat',
            nisn = '$nisn',
            jenis_kelamin = '$jenis_kelamin',
            agama = '$agama',
            nama_sekolah = '$nama_sekolah',
            npsn = '$npsn',
            status = 'Belum Diverifikasi',
            alamat_sekolah = '$alamat_sekolah',
            nama_ortu = '$nama_ortu',
            pekerjaan = '$pekerjaan_ortu',
            penghasilan = '$penghasilan'
            $file_rapor_sql
        WHERE id_siswa = '$id_siswa'";

if (mysqli_query($conn, $sql)) {
    $nilai = $_POST['nilai'];
    $id_siswa = $_SESSION['user_login']['id'];
    $q = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE id_siswa = '$id_siswa' LIMIT 1");
    $data = mysqli_fetch_assoc($q);
    $id_pendaftaran = $data['id'] ?? null;

    if (!$id_pendaftaran) {
        $_SESSION['alert'] = [
            'type' => 'danger',
            'title' => 'Gagal',
            'text' => 'ID Pendaftaran tidak ditemukan.'
        ];
        exit;
    }

    foreach ($nilai as $i => $mapel) {
        $iv1 = $mapel['iv1'];
        $iv2 = $mapel['iv2'];
        $v1 = $mapel['v1'];
        $v2 = $mapel['v2'];
        $vi1 = $mapel['vi1'];

        $nama_mapel = '';
        switch ($i) {
            case 0:
                $nama_mapel = 'Pendidikan Pancasila';
                break;
            case 1:
                $nama_mapel = 'Bahasa Indonesia';
                break;
            case 2:
                $nama_mapel = 'Matematika';
                break;
            case 3:
                $nama_mapel = 'IPA';
                break;
        }

        $cek = mysqli_query($conn, "SELECT id FROM nilai_rapor WHERE pendaftaran_id = '$id_pendaftaran' AND mapel = '$nama_mapel'");
        if (mysqli_num_rows($cek) > 0) {

            $sql_update = "UPDATE nilai_rapor SET 
                            iv1 = '$iv1', 
                            iv2 = '$iv2', 
                            v1 = '$v1', 
                            v2 = '$v2', 
                            vi1 = '$vi1' 
                           WHERE pendaftaran_id = '$id_pendaftaran' AND mapel = '$nama_mapel'";
            mysqli_query($conn, $sql_update);
        } else {
            $sql_insert = "INSERT INTO nilai_rapor (
                            pendaftaran_id, mapel, iv1, iv2, v1, v2, vi1
                          ) VALUES (
                            '$id_pendaftaran', '$nama_mapel', '$iv1', '$iv2', '$v1', '$v2', '$vi1'
                          )";
            mysqli_query($conn, $sql_insert);
        }
    }

    $_SESSION['alert'] = [
        'type' => 'success',
        'title' => 'Berhasil',
        'text' => 'Data berhasil diperbarui.'
    ];
} else {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'title' => 'Gagal',
        'text' => 'Gagal memperbarui data. ' . mysqli_error($conn)
    ];
}
header("Location: formulir.php");
exit;


