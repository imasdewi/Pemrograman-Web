<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body style="font-family:arial; padding:20px;">
    <h1>Selamat Datang, <?php echo $_SESSION['user']; ?>!</h1>
    <hr>
    <h3>Menu Navigasi:</h3>
    <ul>
        <li><a href="data_mahasiswa.php">Kelola Data Mahasiswa</a></li>
        <li><a href="data_matakuliah.php">Kelola Data Matakuliah</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>