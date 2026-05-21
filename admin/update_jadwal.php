<?php
include '../koneksi.php';

$id = $_POST['id'];
$pendaftaran_mulai = $_POST['pendaftaran_mulai'];
$pendaftaran_selesai = $_POST['pendaftaran_selesai'];
$seleksi_mulai = $_POST['seleksi_mulai'];
$seleksi_selesai = $_POST['seleksi_selesai'];
$pengumuman_mulai = $_POST['pengumuman'];
$daftarulang_mulai = $_POST['daftarulang_mulai'];
$daftarulang_selesai = $_POST['daftarulang_selesai'];

mysqli_query($conn, "UPDATE jadwal SET 
  m_daftar='$pendaftaran_mulai',
  s_daftar='$pendaftaran_selesai',
  m_seleksi='$seleksi_mulai',
  s_seleksi='$seleksi_selesai',
  pengumuman='$pengumuman_mulai',
  m_ulang='$daftarulang_mulai',
  s_ulang='$daftarulang_selesai'
  WHERE id='$id'
");

header("Location: informasi.php?update=success");
exit;
?>
