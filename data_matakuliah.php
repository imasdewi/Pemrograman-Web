<?php
include 'koneksi.php';
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['user'])){ 
    header("Location: login.php"); 
    exit; 
}

// --- PROSES SIMPAN DATA ---
if(isset($_POST['simpan'])){
    $kode = $_POST['kode_mk']; 
    $nama = $_POST['nama_mk']; 
    $sks  = $_POST['sks'];
    
    // Perintah SQL simpan
    $sql_ins = "INSERT INTO matakuliah (kode_mk, nama_mk, sks) VALUES ('$kode', '$nama', '$sks')";
    
    if(mysqli_query($cnn, $sql_ins)){
        // PERBAIKAN: Arahkan kembali ke file ini sendiri (data_matakuliah.php)
        header("Location: data_matakuliah.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($cnn);
    }
}

// --- PROSES HAPUS DATA ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($cnn, "DELETE FROM matakuliah WHERE kode_mk='$id'");
    header("Location: data_matakuliah.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Matakuliah</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-box { background: #eef; padding: 20px; border: 1px solid #ccc; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Manajemen Matakuliah | <a href="dasboardakademik.php">Kembali ke Dashboard</a></h2>

    <div class="form-box">
        <form method="POST">
            Kode MK: <input type="text" name="kode_mk" required> 
            Nama MK: <input type="text" name="nama_mk" required> 
            SKS: <input type="number" name="sks" required style="width:50px;">
            <button type="submit" name="simpan">Simpan Data</button>
        </form>
    </div>

    <h3>Daftar Matakuliah Terdaftar</h3>
    <table>
        <tr>
            <th>Kode MK</th>
            <th>Nama Matakuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $sql_tampil = "SELECT * FROM matakuliah";
        $res = mysqli_query($cnn, $sql_tampil);
        while($row = mysqli_fetch_array($res)){
        ?>
        <tr>
            <td><?php echo $row['kode_mk']; ?></td>
            <td><?php echo $row['nama_mk']; ?></td>
            <td><?php echo $row['sks']; ?></td>
            <td>
                <a href="?hapus=<?php echo $row['kode_mk']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>