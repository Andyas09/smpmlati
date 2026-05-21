<?php
session_start();
include '../koneksi.php';

if (!isset($_GET['id'])) {
    $_SESSION['alert'] = [
        'type' => 'error',
        'message' => 'ID pengguna tidak ditemukan.'
    ];
    header("Location: manajemen_akun.php");
    exit();
}

$id = intval($_GET['id']);
$tables = [
    'pendaftaran' => 'id_siswa',
    'pengumuman' => 'id_siswa',
    'seleksi_reguler' => 'id_siswa',
    'seleksi_prestasi' => 'id_siswa'
];
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

foreach ($tables as $table => $column) {
    mysqli_query($conn, "DELETE FROM $table WHERE $column = $id");
}
mysqli_query($conn, "DELETE FROM users WHERE id = $id");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");

$_SESSION['alert'] = [
    'type' => 'success',
    'message' => 'Akun berhasil dihapus.'
];
header("Location: manajemen_akun.php");
exit();
