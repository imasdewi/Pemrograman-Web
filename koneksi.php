<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "akademik";

$cnn = mysqli_connect($host, $user, $pass, $db);

if(!$cnn){
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>