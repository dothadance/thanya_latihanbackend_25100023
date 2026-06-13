<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "thanya_kelaskopionline_25100023";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>