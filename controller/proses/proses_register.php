<?php
// Memasukkan file konfigurasi untuk koneksi database
include '../config/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi jika username sudah ada
    $check_user = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $check_user);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Username sudah terdaftar. Silakan gunakan username lain.'); window.location.href = '/views/register.php';</script>";
        exit;
    }

    // Simpan username dan password ke database
    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Registrasi berhasil. Silakan login.'); window.location.href = '/views/login.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat registrasi.'); window.location.href = '/views/register.php';</script>";
        }
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

// Tutup koneksi
mysqli_close($conn);
?>