<?php
session_start();
include '../koneksi.php';

$id  = $_POST['id'];
$visi = $_POST['visi'];
$misi = $_POST['misi'];

mysqli_query($conn, "UPDATE visimisi SET visi='$visi', misi='$misi' WHERE id='$id'");

// Simpan pesan sukses di session
$_SESSION['pesan'] = 'update_berhasil';

header("Location: informasi.php");
exit;
