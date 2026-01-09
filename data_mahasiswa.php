<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

// Tambah Data
if(isset($_POST['simpan'])){
    $nim = $_POST['nim']; $nama = $_POST['nama'];
    $alamat = $_POST['alamat']; $telp = $_POST['telp'];
    mysqli_query($cnn, "INSERT INTO mahasiswa VALUES ('$nim','$nama','$alamat','$telp')");
    header("Location: data_mahasiswa.php");
}

// Hapus Data
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($cnn, "DELETE FROM mahasiswa WHERE nim='$id'");
    header("Location: data_mahasiswa.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Data Mahasiswa</title></head>
<body style="font-family:sans-serif; padding:20px;">
    <h2>Manajemen Data Mahasiswa | <a href="dasboardakademik.php">Kembali</a></h2>
    <form method="POST" style="background:#f4f4f4; padding:15px; border:1px solid #ccc; display:inline-block;">
        NIM: <input type="text" name="nim" required> 
        Nama: <input type="text" name="nama" required> 
        Alamat: <input type="text" name="alamat" required> 
        Telp: <input type="text" name="telp" required>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <table border="1" width="100%" style="margin-top:20px; border-collapse:collapse;">
        <tr bgcolor="#ddd"><th>NIM</th><th>Nama</th><th>Alamat</th><th>Telp</th><th>Aksi</th></tr>
        <?php 
        $res = mysqli_query($cnn, "SELECT * FROM mahasiswa");
        while($row = mysqli_fetch_array($res)){
            echo "<tr>
                <td>{$row['nim']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['telp']}</td>
                <td><a href='?hapus={$row['nim']}' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a></td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>