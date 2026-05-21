<?php
include 'c:/xampp/htdocs/ppdb_aisya/koneksi.php';
include 'c:/xampp/htdocs/ppdb_aisya/whatsapp_helper.php';

$res = sendWhatsApp('6285845577856', 'Test MPWA');
print_r($res);
?>
