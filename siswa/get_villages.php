<?php
require_once '../koneksi.php';

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM villages WHERE district_id = $id");

echo '<option value="">Pilih Desa</option>';
while ($row = mysqli_fetch_assoc($query)) {
    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
}
?>


