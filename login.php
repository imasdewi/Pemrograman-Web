<?php
include 'koneksi.php';
session_start(); // MEMULAI SESSION

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($cnn, $sql);
    
    if(mysqli_num_rows($result) > 0){
        // MEMBERIKAN IZIN MASUK
        $_SESSION['user'] = $user; 
        header("Location: dasboardakademik.php");
        exit;
    } else {
        echo "<script>alert('Login Gagal! Username atau Password Salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login Akademik</title></head>
<body style="text-align:center; padding-top:100px; font-family:arial;">
    <form method="POST" style="display:inline-block; border:1px solid #ccc; padding:20px;">
        <h2>LOGIN ADMIN</h2>
        Username: <br><input type="text" name="username" required><br><br>
        Password: <br><input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>