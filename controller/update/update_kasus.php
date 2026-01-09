<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['riwayat_id']) || !isset($data['kasus'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak lengkap'
    ]);
    exit;
}

$riwayat_id = $data['riwayat_id'];
$kasus = $data['kasus'];

$stmt = $conn->prepare("UPDATE riwayat_perbaikan SET kasus = ? WHERE id = ?");
$stmt->bind_param("si", $kasus, $riwayat_id);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Kasus berhasil diperbarui'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui kasus: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();