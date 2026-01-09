<?php
include '../controller/config/config.php';
$search = isset($_POST['search']) ? '%' . $_POST['search'] . '%' : '%';
$stmt = $conn->prepare("SELECT nama FROM pelanggan WHERE nama LIKE ?");
$stmt->bind_param("s", $search);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo "<p>" . htmlspecialchars($row['nama']) . "</p>";
}
?>
