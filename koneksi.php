<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ppdb_aisya";
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

define('MPWA_API_KEY', 'Po9tyKh9ZRveDOThzMSk1FzOYExlwu');
define('MPWA_SENDER', '6285845577856');
define('BASE_URL', 'https://5d94-182-8-249-46.ngrok-free.app/ppdb_aisya/');
?>