<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "zerowaste";

$koneksi = new mysqli("localhost", "root", "", "zerowaste");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>