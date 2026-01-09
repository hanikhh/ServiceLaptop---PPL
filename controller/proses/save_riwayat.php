<?php
include '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $kontak = $conn->real_escape_string($_POST['kontak']);
    $merk_laptop = $conn->real_escape_string($_POST['merk_laptop']);
    $keluhan = $conn->real_escape_string($_POST['keluhan']);

    $query = "INSERT INTO pelanggan (nama, kontak, merk_laptop) VALUES ('$nama', '$kontak', '$merk_laptop')";
    if ($conn->query($query)) {
        $pelanggan_id = $conn->insert_id; // Ambil ID pelanggan yang baru dibuat
        $query_riwayat = "INSERT INTO riwayat_perbaikan (pelanggan_id, keluhan) VALUES ('$pelanggan_id', '$keluhan')";
        if ($conn->query($query_riwayat)) {
            header("Location: /views/riwayat.php");
        } else {
            echo "Gagal menyimpan riwayat: " . $conn->error;
        }
    } else {
        echo "Gagal menyimpan pelanggan: " . $conn->error;
    }
}
?>
