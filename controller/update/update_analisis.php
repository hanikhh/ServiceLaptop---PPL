<?php
include '../config/config.php';
header('Content-Type: application/json');

// Aktifkan error reporting (opsional, untuk debug)
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['riwayat_id']) || !isset($data['analisis'])) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

$riwayat_id = intval($data['riwayat_id']);
$analisis   = trim($data['analisis']);

$query = "UPDATE riwayat_perbaikan SET analisis_kasus = ? WHERE id = ?";
$stmt  = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("si", $analisis, $riwayat_id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Analisis kasus berhasil diperbarui']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui analisis kasus: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mempersiapkan query: ' . $conn->error]);
}

$conn->close();
exit;
?>
