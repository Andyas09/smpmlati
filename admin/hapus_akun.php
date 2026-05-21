<?php
session_start();
require '../koneksi.php';
if (!isset($_SESSION['user_login'])) {
    header("Location: ../login.php");
    exit();
}
$id_user = $_SESSION['user_login']['id'];
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
$tables = [
    'pendaftaran' => 'id_siswa',
    'pengumuman' => 'id_siswa',
    'seleksi_reguler' => 'id_siswa',
    'seleksi_prestasi' => 'id_siswa',
    'nilai_rapor' => 'id_siswa'
];
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

foreach ($tables as $table => $column) {
    $stmt = $conn->prepare("DELETE FROM $table WHERE $column = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $stmt->close();
}
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->close();
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
session_destroy();
header("Location: ../index.php?pesan=akun_terhapus");
exit();
