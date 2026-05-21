<?php
require '../koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_seleksi   = intval($_POST['id']);
    $rata_rapor   = floatval($_POST['rata_rata']);
    $matematika   = intval($_POST['matematika']);
    $bindo        = intval($_POST['bindo']);
    $pai          = intval($_POST['pai']);
    $quran        = intval($_POST['quran']);

    $query = "INSERT INTO hasil_seleksi_prestasi 
                (id_seleksi, rata_rapor, nilai_matematika, nilai_bindo, nilai_pai, nilai_quran) 
              VALUES 
                (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("idiiii", $id_seleksi, $rata_rapor, $matematika, $bindo, $pai, $quran);

    if ($stmt->execute()) {
        $conn->query("UPDATE seleksi_prestasi SET status = 'Diseleksi' WHERE id = $id_seleksi");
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
