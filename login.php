<?php
session_start();
// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
// Data login contoh (nanti bisa dari database)
$user_benar = "admin";
$pass_benar = "12345";
// validasi
if(($username == $user_benar && $password == $pass_benar)) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("location: dashboard.php");
    exit;
} else {
    echo "<script>
    alert('Username/Email atau password salah!');
    window.location='index.php';
    </script>";
}