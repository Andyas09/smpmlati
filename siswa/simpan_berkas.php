<?php
session_start();
include '../koneksi.php';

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

$target_dir = "../assets/berkas/";
if (isset($_FILES['foto3x4'])) {
    $delete = $conn->prepare("DELETE FROM foto3x4 WHERE id_pendaftaran = ?");
    $delete->bind_param("i", $pendaftaran_id);
    $delete->execute();
    foreach ($_FILES['foto3x4']['tmp_name'] as $key => $tmp_name) {
        $nama_file = basename($_FILES['foto3x4']['name'][$key]);
        $tmp_file = $_FILES['foto3x4']['tmp_name'][$key];
        $target_file = $target_dir . time() . '_' . $nama_file;

        if (move_uploaded_file($tmp_file, $target_file)) {
            $stmt = $conn->prepare("INSERT INTO foto3x4 (id_pendaftaran, nama_file) VALUES (?, ?)");
            $stmt->bind_param("is", $pendaftaran_id, $target_file);
            $stmt->execute();
        }
    }
}

$fields = ['kk', 'akta', 'ktp_ortu', 'skl'];
$updateData = [];

foreach ($fields as $field) {
    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === 0) {
        $nama_file = basename($_FILES[$field]['name']);
        $tmp_file = $_FILES[$field]['tmp_name'];
        $target_file = $target_dir . time() . '_' . $nama_file;

        if (move_uploaded_file($tmp_file, $target_file)) {
            $updateData[$field] = $target_file;
        }
    }
}
$cek = mysqli_query($conn, "SELECT id FROM berkas WHERE id_pendaftaran = '$pendaftaran_id'");
$exists = mysqli_num_rows($cek) > 0;

if (!empty($updateData)) {
    $fields_sql = [];
    foreach ($updateData as $field => $path) {
        $fields_sql[] = "$field = '$path'";
    }

    if ($exists) {
        $sql = "UPDATE berkas SET " . implode(', ', $fields_sql) . " WHERE id_pendaftaran = $pendaftaran_id";
    } else {
        $columns = implode(', ', array_keys($updateData));
        $values = implode("', '", array_values($updateData));
        $sql = "INSERT INTO berkas (id_pendaftaran, $columns) VALUES ('$pendaftaran_id', '$values')";
    }

    $conn->query($sql);
}
$_SESSION['berhasil_upload'] = "Berkas berhasil disimpan!";
header("Location: berkas.php");
exit;
?>


