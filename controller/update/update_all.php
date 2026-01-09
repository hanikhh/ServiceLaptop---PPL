<?php
include '../config/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['pelanggan_id'], $data['riwayat_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

$pelanggan_id = intval($data['pelanggan_id']);
$riwayat_id = intval($data['riwayat_id']);
$nama = trim($data['nama']);
$kontak = trim($data['kontak']);
$merk_laptop = trim($data['merk_laptop']);
$kelengkapan = trim($data['kelengkapan']);
$kasus = trim($data['kasus']);
$analisis = trim($data['analisis']);
$tgl_masuk = trim($data['tgl_masuk']);
$tgl_keluar = trim($data['tgl_keluar']);
$biaya = floatval($data['biaya']);
$status = trim($data['status']);

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("UPDATE pelanggan SET nama = ?, kontak = ?, merk_laptop = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nama, $kontak, $merk_laptop, $pelanggan_id);
    $stmt->execute();
    
    $stmt = $conn->prepare("UPDATE riwayat_perbaikan SET kelengkapan = ?, kasus = ?, analisis_kasus = ?, tgl_masuk = ?, tgl_keluar = ?, biaya = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssssdsi", $kelengkapan, $kasus, $analisis, $tgl_masuk, $tgl_keluar, $biaya, $status, $riwayat_id);
    $stmt->execute();
    
    $conn->commit();
    echo json_encode(['status' => 'success', 'message' => 'Data berhasil diperbarui']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui data: ' . $e->getMessage()]);
}
$conn->close();
?>