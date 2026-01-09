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

    // Hapus permanent data yang sudah ada di trash
    $query = "DELETE FROM riwayat_perbaikan WHERE id = ? AND deleted_at IS NOT NULL";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("i", $riwayat_id);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus permanen']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan atau sudah aktif']);
            }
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