<?php
$required = ['nama', 'kontak', 'merk_laptop', 'tgl_masuk', 'kasus', 'kelengkapan'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        $errors[$field] = "Field ini wajib diisi";
    }
}

$nama = trim($_POST['nama']);
$kontak = trim($_POST['kontak']);
$merk_laptop = trim($_POST['merk_laptop']);
$tgl_masuk = $_POST['tgl_masuk'];
$kasus = trim($_POST['kasus']);
$kelengkapan = trim($_POST['kelengkapan']);
$biaya = !empty($_POST['biaya']) ? (float)$_POST['biaya'] : 0;
$status = "Diproses";

$conn->begin_transaction();

$sql_cek = "SELECT id FROM pelanggan WHERE nama = ? AND kontak = ? AND merk_laptop = ?";

$sql_riwayat = "INSERT INTO riwayat_perbaikan 
                (pelanggan_id, kasus, kelengkapan, tgl_masuk, status, biaya) 
                VALUES (?, ?, ?, ?, ?, ?)";

                $conn->commit();
$_SESSION['notification'] = [
    'message' => 'Data berhasil disimpan!',
    'type' => 'success'
];

$_SESSION['notification'] = [
    'message' => 'Data berhasil disimpan!',
    'type' => 'success'
];
