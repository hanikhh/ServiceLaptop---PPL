<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['riwayat_id']) || !isset($data['kelengkapan'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak lengkap'
    ]);
    exit;
}

$riwayat_id = $data['riwayat_id'];
$kelengkapan = $data['kelengkapan'];

$stmt = $conn->prepare("UPDATE riwayat_perbaikan SET kelengkapan = ? WHERE id = ?");
$stmt->bind_param("si", $kelengkapan, $riwayat_id);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Kelengkapan berhasil diperbarui'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui kelengkapan: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();