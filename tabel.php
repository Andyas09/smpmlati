<?php
$koneksi = mysqli_connect("localhost", "root", "", "ppdb_aisya");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
$query = mysqli_query($koneksi, "
    SELECT *
    FROM users
    JOIN pendaftaran
    ON pendaftaran.id_siswa = users.id
");

echo "<h2>Data Join Users dan Pendaftaran</h2>";

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>";

$fields = mysqli_fetch_fields($query);

foreach ($fields as $field) {
    echo "<th>" . $field->name . "</th>";
}

echo "</tr>";

while ($row = mysqli_fetch_assoc($query)) {

    echo "<tr>";

    foreach ($row as $data) {
        echo "<td>" . $data . "</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>