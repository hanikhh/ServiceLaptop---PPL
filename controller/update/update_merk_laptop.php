<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['pelanggan_id']) || !isset($data['merk_laptop'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak lengkap'
    ]);
    exit;
}

$pelanggan_id = $data['pelanggan_id'];
$merk_laptop = $data['merk_laptop'];

$stmt = $conn->prepare("UPDATE pelanggan SET merk_laptop = ? WHERE id = ?");
$stmt->bind_param("si", $merk_laptop, $pelanggan_id);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Merk Laptop berhasil diperbarui'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui Merk Laptop: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
?>
