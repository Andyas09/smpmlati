<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['user_login'])) {
    header('Location: ../login.php');
    exit;
}

$id = $_SESSION['user_login']['id'];
$nama = trim($_POST['nama']);
$whatsapp = trim($_POST['whatsapp']);
$password = trim($_POST['password']);

if ($nama === '' || $whatsapp === '') {
    $_SESSION['swal'] = [
        'icon' => 'error',
        'title' => 'Gagal!',
        'text' => 'Nama dan WhatsApp tidak boleh kosong.'
    ];
    header('Location: akun.php');
    exit;
}

if ($password === '') {
    $query = "UPDATE users SET nama = ?, whatsapp = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $nama, $whatsapp, $id);
} else {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = "UPDATE users SET nama = ?, whatsapp = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $nama, $whatsapp, $password_hash, $id);
}

if ($stmt->execute()) {
    $_SESSION['user_login']['nama'] = $nama;
    $_SESSION['user_login']['whatsapp'] = $whatsapp;

    $_SESSION['swal'] = [
        'icon' => 'success',
        'title' => 'Berhasil!',
        'text' => 'Akun berhasil diperbarui.'
    ];
} else {
    $_SESSION['swal'] = [
        'icon' => 'error',
        'title' => 'Gagal!',
        'text' => 'Gagal memperbarui akun: ' . $stmt->error
    ];
}

$stmt->close();
$conn->close();

header('Location: akun.php');
exit;


