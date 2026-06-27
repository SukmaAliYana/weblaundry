<?php
session_start();
include 'koneksi.php';

// Jika sudah login, redirect ke admin
if (isset($_SESSION['username']) && $_SESSION['status'] == 'login') {
    header("Location: admin/index.php");
    exit;
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // atau menggunakan password_hash
    
    // Cek admin
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);
    $cek = mysqli_num_rows($result);
    
    if ($cek > 0) {
        $_SESSION['username'] = $username;
        $_SESSION['status'] = "login";
        header("Location: admin/index.php");
        exit;
    } else {
        header("Location: index.php?pesan=gagal");
        exit;
    }
}
?>