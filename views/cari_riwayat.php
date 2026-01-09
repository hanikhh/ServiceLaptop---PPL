<?php include '/controller/config/config.php'; ?>

<form method="GET" action="">
    <label>Masukkan Nama Pelanggan:</label>
    <input type="text" name="nama" required>
    <button type="submit">Cari</button>
</form>

<?php
if (isset($_GET['nama'])) {
    $nama = $_GET['nama'];
    $sql = "SELECT p.id, p.nama, pb.keluhan, pb.solusi, pb.biaya, pb.tanggal_perbaikan
            FROM pelanggan p
            LEFT JOIN perbaikan pb ON p.id = pb.pelanggan_id
            WHERE p.nama LIKE '%$nama%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>Riwayat Perbaikan untuk '$nama'</h2>";
        echo "<table border='1'>
                <tr>
                    <th>ID Pelanggan</th>
                    <th>Nama</th>
                    <th>Keluhan</th>
                    <th>Solusi</th>
                    <th>Biaya</th>
                    <th>Tanggal Perbaikan</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['keluhan']}</td>
                    <td>{$row['solusi']}</td>
                    <td>{$row['biaya']}</td>
                    <td>{$row['tanggal_perbaikan']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "Riwayat perbaikan tidak ditemukan.";
    }
}
?>
