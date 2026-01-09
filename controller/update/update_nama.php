<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['pelanggan_id']) || empty($data['nama'])) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Data pelanggan ID dan nama tidak boleh kosong'
    ]);
    exit;
}

$pelanggan_id = $data['pelanggan_id'];
$nama = $data['nama'];

// Periksa apakah pelanggan dengan ID ini ada dalam database
$check_stmt = $conn->prepare("SELECT id FROM pelanggan WHERE id = ?");
$check_stmt->bind_param("i", $pelanggan_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        'status' => 'error',
        'message' => 'Pelanggan tidak ditemukan'
    ]);
    exit;
}

// Update nama pelanggan
$update_stmt = $conn->prepare("UPDATE pelanggan SET nama = ? WHERE id = ?");
$update_stmt->bind_param("si", $nama, $pelanggan_id);

if ($update_stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Nama pelanggan berhasil diperbarui'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui nama pelanggan'
    ]);
}
?>
