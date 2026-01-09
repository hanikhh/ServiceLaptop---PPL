<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['riwayat_id']) || !isset($data['status'])) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

$riwayat_id = intval($data['riwayat_id']);
$status     = trim($data['status']);

$query = "UPDATE riwayat_perbaikan SET status = ? WHERE id = ?";
$stmt  = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("si", $status, $riwayat_id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Status berhasil diperbarui']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mempersiapkan query: ' . $conn->error]);
}

$conn->close();
exit;
?>
