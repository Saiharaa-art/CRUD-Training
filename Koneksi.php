<?php
$koneksi = mysqli_connect("localhost", "root", "", "crud_latihan_naffdz");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
