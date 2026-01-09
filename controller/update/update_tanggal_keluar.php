<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['riwayat_id'], $data['tgl_keluar'])) {
    $riwayat_id = $data['riwayat_id'];
    $tgl_keluar = $data['tgl_keluar'];

    $query = "UPDATE riwayat_perbaikan SET tgl_keluar = ? WHERE id = ?";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("si", $tgl_keluar, $riwayat_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Tanggal Keluar berhasil diperbarui.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui Tanggal Keluar.']);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid.']);
}
$conn->close();
?>
