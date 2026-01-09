<?php
include '../config/config.php';

// Pastikan metode HTTP adalah POST
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data JSON dari request body
    $input = json_decode(file_get_contents('php://input'), true);

    // Validasi input riwayat_id
    if (!isset($input['riwayat_id']) || !is_numeric($input['riwayat_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Data riwayat_id tidak valid']);
        exit;
    }

    $riwayat_id = intval($input['riwayat_id']);
    $current_time = date('Y-m-d H:i:s');

    // Lakukan soft delete dengan mengupdate kolom deleted_at
    $query = "UPDATE riwayat_perbaikan SET deleted_at = ? WHERE id = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("si", $current_time, $riwayat_id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Riwayat berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mempersiapkan query: ' . $conn->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode HTTP tidak diizinkan']);
}

$conn->close();
exit;
?>