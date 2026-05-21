<?php
require_once '../koneksi.php';

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM regencies WHERE province_id = $id");

echo '<option value="">Pilih Kota/Kabupaten</option>';
while ($row = mysqli_fetch_assoc($query)) {
    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
}
?>


