<?php
session_start();
include '../config/config.php'; // Koneksi database

// Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// Query cek username dan password
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    // Login berhasil, simpan session
    $_SESSION['user'] = $username;
    header("Location: ../../views/pelanggan.php"); // Redirect ke index.php
    exit();
} else {
    // Login gagal, kembali ke login
    header("Location: ../../views/login.php?error=1");
    exit();
}
?>