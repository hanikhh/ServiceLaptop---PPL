<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['pelanggan_id']) || !isset($data['kontak'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak lengkap'
    ]);
    exit;
}

$pelanggan_id = $data['pelanggan_id'];
$kontak = $data['kontak'];

$stmt = $conn->prepare("UPDATE pelanggan SET kontak = ? WHERE id = ?");
$stmt->bind_param("si", $kontak, $pelanggan_id);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Nomor HP berhasil diperbarui'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui nomor HP: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();