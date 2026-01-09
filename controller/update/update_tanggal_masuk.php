<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['riwayat_id'], $data['tgl_masuk'])) {
    $riwayat_id = $data['riwayat_id'];
    $tgl_masuk = $data['tgl_masuk'];

    // Validasi format tanggal (opsional)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_masuk)) {
        echo json_encode(['status' => 'error', 'message' => 'Format tanggal harus yyyy-mm-dd']);
        exit;
    }

    $query = "UPDATE riwayat_perbaikan SET tgl_masuk = ? WHERE id = ?";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("si", $tgl_masuk, $riwayat_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Tanggal masuk berhasil diperbarui.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui tanggal masuk: ' . $conn->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid.']);
}
$conn->close();
?>
