<?php
session_start(); // Add session_start() to manage notifications
include 'config.php';

try {
    // Validasi input wajib
    $required = ['nama', 'kontak', 'merk_laptop', 'tgl_masuk', 'kasus', 'kelengkapan'];
    $errors = [];
    
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $errors[$field] = "Field ini wajib diisi";
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['notification'] = [
            'message' => 'Gagal menyimpan data. Harap isi semua field yang diperlukan.',
            'type' => 'error'
        ];
        header('Location: ../../views/pelanggan.php');
        exit();
    }

    // Bersihkan data input
    $nama = trim($_POST['nama']);
    $kontak = trim($_POST['kontak']);
    $merk_laptop = trim($_POST['merk_laptop']);
    $tgl_masuk = $_POST['tgl_masuk'];
    $kasus = trim($_POST['kasus']);
    $kelengkapan = trim($_POST['kelengkapan']);
    $biaya = !empty($_POST['biaya']) ? (float)$_POST['biaya'] : 0;
    $status = "Diproses";

    // Mulai transaksi
    $conn->begin_transaction();

    // Cek apakah pelanggan sudah ada dengan kombinasi nama+kontak+merk
    $sql_cek = "SELECT id FROM pelanggan 
                WHERE nama = ? 
                AND kontak = ? 
                AND merk_laptop = ?";
                
    $stmt = $conn->prepare($sql_cek);
    $stmt->bind_param("sss", $nama, $kontak, $merk_laptop);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Jika sudah ada, gunakan ID yang ada
        $row = $result->fetch_assoc();
        $pelanggan_id = $row['id'];
    } else {
        // Jika belum ada, buat pelanggan baru
        $sql_pelanggan = "INSERT INTO pelanggan (nama, kontak, merk_laptop, tgl_masuk) 
                         VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql_pelanggan);
        $stmt->bind_param("ssss", $nama, $kontak, $merk_laptop, $tgl_masuk);
        
        if (!$stmt->execute()) {
            throw new Exception("Gagal menyimpan pelanggan: " . $stmt->error);
        }
        
        $pelanggan_id = $conn->insert_id;
    }

    // Simpan riwayat perbaikan
    $sql_riwayat = "INSERT INTO riwayat_perbaikan 
                    (pelanggan_id, kasus, kelengkapan, tgl_masuk, status, biaya) 
                    VALUES (?, ?, ?, ?, ?, ?)";
                    
    $stmt = $conn->prepare($sql_riwayat);
    $stmt->bind_param(
        "issssd",
        $pelanggan_id,
        $kasus,
        $kelengkapan,
        $tgl_masuk,
        $status,
        $biaya
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Gagal menyimpan riwayat: " . $stmt->error);
    }

    // Commit transaksi
    $conn->commit();
    
    // Set notifikasi sukses ke session
    $_SESSION['notification'] = [
        'message' => 'Data berhasil disimpan!',
        'type' => 'success'
    ];
    
    // Redirect ke halaman pelanggan
    header('Location: ../../views/pelanggan.php');
    exit();

} catch (Exception $e) {
    $conn->rollback();
    
    // Set notifikasi error ke session
    $_SESSION['notification'] = [
        'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
        'type' => 'error'
    ];
    
    // Redirect ke halaman pelanggan
    header('Location: ../../views/pelanggan.php');
    exit();
}

function validateInput($data) {
    $errors = [];
    
    // Validate nama pelanggan (only letters and spaces)
    if (!preg_match('/^[A-Za-z\s]+$/', $data['nama'])) {
        $errors[] = 'Nama pelanggan hanya boleh mengandung huruf dan spasi.';
    }
    
    // Validate kontak (only numbers)
    if (!preg_match('/^[0-9]+$/', $data['kontak'])) {
        $errors[] = 'Nomor kontak hanya boleh berisi angka.';
    }
    
    // Validate merk laptop (letters, numbers, spaces)
    if (!preg_match('/^[A-Za-z0-9\s]+$/', $data['merk_laptop'])) {
        $errors[] = 'Merk laptop hanya boleh mengandung huruf, angka, dan spasi.';
    }
    
    // Validate kasus (letters, numbers, spaces, periods, commas)
    if (!preg_match('/^[A-Za-z0-9\s.,]+$/', $data['kasus'])) {
        $errors[] = 'Deskripsi kerusakan hanya boleh mengandung huruf, angka, spasi, titik, dan koma.';
    }
    
    // Validate kelengkapan (letters, numbers, spaces, periods, commas)
    if (!preg_match('/^[A-Za-z0-9\s.,]+$/', $data['kelengkapan'])) {
        $errors[] = 'Kelengkapan barang hanya boleh mengandung huruf, angka, spasi, titik, dan koma.';
    }
    
    return $errors;
}