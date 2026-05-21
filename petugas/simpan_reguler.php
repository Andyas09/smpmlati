<?php
require '../koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_seleksi   = intval($_POST['id']);
    $matematika   = intval($_POST['matematika']);
    $bindo        = intval($_POST['bindo']);
    $pai          = intval($_POST['pai']);
    $quran        = intval($_POST['quran']);

    $query = "INSERT INTO hasil_seleksi_reguler 
                (id_seleksi, nilai_matematika, nilai_bindo, nilai_pai, nilai_quran) 
              VALUES 
                (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("idiii", $id_seleksi, $matematika, $bindo, $pai, $quran);

    if ($stmt->execute()) {
        $conn->query("UPDATE seleksi_reguler SET status = 'Diseleksi' WHERE id = $id_seleksi");
        $_SESSION['success'] = 'Data seleksi berhasil disimpan.';
    } else {
        $_SESSION['error'] = 'Gagal menyimpan data seleksi: ' . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: seleksi.php");
    exit;
}
?>
