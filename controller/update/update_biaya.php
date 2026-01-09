<?php
header('Content-Type: application/json');
include '../config/config.php';

$response = ["status" => "error", "message" => "Terjadi kesalahan."];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['riwayat_id'], $data['biaya']) && is_numeric($data['biaya'])) {
        $riwayat_id = $data['riwayat_id'];
        $biaya      = $data['biaya'];

        $query = "UPDATE riwayat_perbaikan SET biaya = ? WHERE id = ?";
        $stmt  = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("di", $biaya, $riwayat_id);
            if ($stmt->execute()) {
                $response["status"]  = "success";
                $response["message"] = "Biaya berhasil diperbarui.";
            } else {
                $response["message"] = "Gagal memperbarui biaya.";
            }
            $stmt->close();
        } else {
            $response["message"] = "Kesalahan dalam mempersiapkan query.";
        }
    } else {
        $response["message"] = "Data tidak valid.";
    }
} else {
    $response["message"] = "Metode HTTP tidak didukung.";
}

echo json_encode($response);
?>
