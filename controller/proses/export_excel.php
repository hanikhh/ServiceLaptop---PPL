<?php
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include '../config/config.php';

// Ambil parameter filter
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) && !empty($_GET['tahun']) ? $_GET['tahun'] : 'all';  // 'all' untuk semua tahun
$status_export = isset($_GET['status_export']) ? $_GET['status_export'] : '';

// Siapkan query dasar
$query = "SELECT p.nama, p.kontak, p.merk_laptop, r.kelengkapan, r.kasus, r.analisis_kasus, r.tgl_masuk, r.tgl_keluar, r.biaya, r.status 
          FROM pelanggan p 
          JOIN riwayat_perbaikan r ON p.id = r.pelanggan_id 
          WHERE 1=1";  // 1=1 selalu benar, memungkinkan kita untuk menambahkan kondisi lain dengan AND

// Tambahkan filter tahun jika bukan 'all'
if($tahun !== 'all') {
    $query .= " AND YEAR(r.tgl_masuk) = ?";
}
// Tambahkan filter bulan jika ada
if(!empty($bulan)) {
    $query .= " AND MONTH(r.tgl_masuk) = ?";
}

// Tambahkan filter status jika ada
if(!empty($status_export)) {
    $query .= " AND r.status = ?";
}

// Siapkan statement dan bind parameter sesuai dengan filter yang aktif
$stmt = $conn->prepare($query);

// Array untuk menyimpan parameter
$params = [];
$types = '';

// Bind parameter sesuai dengan filter yang aktif
if($tahun !== 'all') {
    $params[] = $tahun;
    $types .= 'i';
}
if(!empty($bulan)) {
    $params[] = $bulan;
    $types .= 'i';
}
if(!empty($status_export)) {
    $params[] = $status_export;
    $types .= 's';
}

// Bind parameter jika ada
if(!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Buat file Excel baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set header kolom
$sheet->setCellValue('A1', 'Nama');
$sheet->setCellValue('B1', 'Kontak');
$sheet->setCellValue('C1', 'Merk Laptop');
$sheet->setCellValue('D1', 'Kelengkapan');
$sheet->setCellValue('E1', 'Kasus');
$sheet->setCellValue('F1', 'Analisis Kasus');
$sheet->setCellValue('G1', 'Tanggal Masuk');
$sheet->setCellValue('H1', 'Tanggal Keluar');
$sheet->setCellValue('I1', 'Biaya');
$sheet->setCellValue('J1', 'Status');

// Isi data dari database ke Excel
$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNum, $row['nama']);
    $sheet->setCellValue('B' . $rowNum, $row['kontak']);
    $sheet->setCellValue('C' . $rowNum, $row['merk_laptop']);
    $sheet->setCellValue('D' . $rowNum, $row['kelengkapan']);
    $sheet->setCellValue('E' . $rowNum, $row['kasus']);
    $sheet->setCellValue('F' . $rowNum, $row['analisis_kasus']);
    $sheet->setCellValue('G' . $rowNum, $row['tgl_masuk']);
    $sheet->setCellValue('H' . $rowNum, $row['tgl_keluar']);
    $sheet->setCellValue('I' . $rowNum, $row['biaya']);
    $sheet->setCellValue('J' . $rowNum, $row['status']);
    $rowNum++;
}

// Tentukan nama file berdasarkan filter yang diterapkan
$namaFile = "riwayat_perbaikan";
$namaFile .= ($tahun !== 'all') ? "_" . $tahun : "_semua_tahun";
$namaFile .= !empty($bulan) ? "_" . str_pad($bulan, 2, "0", STR_PAD_LEFT) : "_semua_bulan";
$namaFile .= !empty($status_export) ? "_" . str_replace(" ", "_", $status_export) : "_semua_status";
$namaFile .= ".xlsx";

// Set header untuk download file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $namaFile . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>
