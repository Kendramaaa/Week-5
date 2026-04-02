<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "agrilink";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>