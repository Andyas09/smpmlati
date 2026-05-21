<?php
session_start();
include '../koneksi.php';

$id = $_POST['id'];
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$wa = mysqli_real_escape_string($conn, $_POST['whatsapp']);
$role = $_POST['role'];
$status = $_POST['status'];

if ($id) {
    $query = "UPDATE users SET nama='$nama', whatsapp='$wa', role='$role', status='$status' WHERE id=$id";
    $pesan = 'Data berhasil diperbarui!';
} else {
    $query = "INSERT INTO users (nama, whatsapp, role, status) VALUES ('$nama', '$wa', '$role', '$status')";
    $pesan = 'Data berhasil ditambahkan!';
}

if (mysqli_query($conn, $query)) {
    $_SESSION['alert'] = [
        'type' => 'success',
        'message' => $pesan
    ];
} else {
    $_SESSION['alert'] = [
        'type' => 'error',
        'message' => 'Gagal menyimpan data!'
    ];
}

header("Location: manajemen_akun.php");
exit();
