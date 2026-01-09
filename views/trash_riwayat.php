<?php
session_start();
include '../controller/config/config.php';

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// Memproses data pencarian
$search = "";
$query = "SELECT r.id AS riwayat_id, p.id AS pelanggan_id, p.nama, p.kontak, p.merk_laptop, 
                 r.kelengkapan, r.kasus, r.analisis_kasus, r.tgl_masuk, 
                 r.tgl_keluar, r.biaya, r.status, r.deleted_at
          FROM pelanggan p 
          JOIN riwayat_perbaikan r ON p.id = r.pelanggan_id
          WHERE r.deleted_at IS NOT NULL";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
  $search = trim($_GET['search']);
  $query .= " AND p.nama LIKE ?";
}

// Sorting
$query .= " ORDER BY r.deleted_at DESC";

$stmt = $conn->prepare($query);

if (!empty($search)) {
  $param = "%" . $search . "%";
  $stmt->bind_param("s", $param);
}

$stmt->execute();
$result = $stmt->get_result();

// Check for notification messages from URL parameters
$notification = isset($_GET['notification']) ? $_GET['notification'] : '';
$notificationType = isset($_GET['type']) ? $_GET['type'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/trash_riwayat.css">
  <title>Data Terhapus - Riwayat Perbaikan</title>
</head>

<body class="default-theme">

  <!-- Header -->
  <header class="header-container">
    <div class="user-info">
      <p>Hi, <strong><?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
      <a href="../controller/proses/logout.php" class="logout-icon">
        <img src="../assets/image/icons/logout.svg" alt="Logout">
      </a>
    </div>

    <nav class="navbar">
      <ul>
        <li><a href="pelanggan.php">Tambah Pelanggan</a></li>
        <li><a href="riwayat.php">Riwayat Perbaikan</a></li>
        <li><a href="crud_page_riwayat.php">Kelola Data</a></li>
        <li><a href="trash_riwayat.php">Lihat Data Terhapus</a></li>
      </ul>
    </nav>
  </header>
    <!-- Notification Element (initially hidden) -->
    <div id="notification" class="notification" style="display: none;">
    <span class="notification-icon">✓</span>
    <span class="notification-message" id="notification-text"></span>
    <button class="notification-close" onclick="hideNotification()">×</button>
  </div>

  <main class="content">
    <div class="container-fluid">

      <!-- New search bar with the desired style -->
      <div class="search-wrapper">
        <form method="GET" class="search-form">
          <div class="group">
            <svg viewBox="0 0 24 24" aria-hidden="true" class="search-icon">
              <g>
                <path
                  d="M21.53 20.47l-3.66-3.66C19.195 15.24 20 13.214 20 11c0-4.97-4.03-9-9-9s-9 4.03-9 9 4.03 9 9 9c2.215 0 4.24-.804 5.808-2.13l3.66 3.66c.147.146.34.22.53.22s.385-.073.53-.22c.295-.293.295-.767.002-1.06zM3.5 11c0-4.135 3.365-7.5 7.5-7.5s7.5 3.365 7.5 7.5-3.365 7.5-7.5 7.5-7.5-3.365-7.5-7.5z"
                ></path>
              </g>
            </svg>
            <input type="search" class="input" name="search" placeholder="Masukkan nama pelanggan" value="<?= htmlspecialchars($search) ?>">
          </div>
        </form>
      </div>

      <div class="table-container">
        <div class="table-responsive">
          <table class="table table-striped editable-table">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Nomor HP</th>
                <th>Merk Laptop</th>
                <th>Kasus</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Keluar</th>
                <th>Biaya</th>
                <th>Status</th>
                <th>Dihapus Pada</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($result->num_rows > 0) : ?>
                <?php while ($row = $result->fetch_assoc()) : ?>
                  <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['kontak']) ?></td>
                    <td><?= htmlspecialchars($row['merk_laptop']) ?></td>
                    <td><?= htmlspecialchars($row['kasus']) ?></td>
                    <td><?= htmlspecialchars($row['tgl_masuk'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['tgl_keluar'] ?? '-') ?></td>
                    <td><?= !empty($row['biaya']) ? number_format($row['biaya'], 0, ',', '.') : '-' ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($row['deleted_at']))) ?></td>
                    <td>
                      <div class="action-btns">
                        <button type="button" class="btn btn-sm btn-success" onclick="restoreRiwayat(<?= htmlspecialchars($row['riwayat_id']) ?>)">
                          Restore
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="permanentDeleteRiwayat(<?= htmlspecialchars($row['riwayat_id']) ?>)">
                          Hapus Permanen
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else : ?>
                <tr>
                  <td colspan="10" class="text-center">Tidak ada data terhapus.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <script>
    // Show notification function
    function showNotification(message, type = 'success') {
      const notification = document.getElementById('notification');
      const notificationText = document.getElementById('notification-text');
      
      notification.className = 'notification ' + type;
      notificationText.textContent = message;
      notification.style.display = 'flex';
      
      // Hide notification after 4 seconds
      setTimeout(() => {
        hideNotification();
      }, 4000);
    }
    
    // Hide notification function
    function hideNotification() {
      const notification = document.getElementById('notification');
      notification.style.display = 'none';
    }
    
    // Check for URL parameters to show notification
    document.addEventListener('DOMContentLoaded', function() {
      <?php if (!empty($notification)): ?>
        showNotification('<?= htmlspecialchars($notification) ?>', '<?= htmlspecialchars($notificationType) ?>');
      <?php endif; ?>
    });

    function restoreRiwayat(id) {
      if (confirm('Apakah Anda yakin ingin memulihkan data ini?')) {
        fetch('../controller/proses/restore_riwayat.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({
              riwayat_id: id
            })
          })
          .then(response => response.json())
          .then(result => {
            if (result.status === 'success') {
              // Show both alert and visual notification
              alert(result.message);
              showNotification('Data berhasil dipulihkan!', 'success');
              
              // Reload the page after a short delay
              setTimeout(() => {
                location.reload();
              }, 1000);
            } else {
              alert(`Gagal memulihkan data: ${result.message}`);
              showNotification(`Gagal memulihkan data: ${result.message}`, 'error');
            }
          })
          .catch(error => {
            alert('Terjadi kesalahan saat memulihkan data.');
            showNotification('Terjadi kesalahan saat memulihkan data.', 'error');
            console.error(error);
          });
      }
    }

    function permanentDeleteRiwayat(id) {
      if (confirm('PERHATIAN! Data akan dihapus permanen dan tidak dapat dipulihkan. Lanjutkan?')) {
        fetch('../controller/proses/permanent_delete_riwayat.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({
              riwayat_id: id
            })
          })
          .then(response => response.json())
          .then(result => {
            if (result.status === 'success') {
              // Show both alert and visual notification
              alert(result.message);
              showNotification('Data berhasil dihapus permanen!', 'success');
              
              // Reload the page after a short delay
              setTimeout(() => {
                location.reload();
              }, 1000);
            } else {
              alert(`Gagal menghapus permanen: ${result.message}`);
              showNotification(`Gagal menghapus permanen: ${result.message}`, 'error');
            }
          })
          .catch(error => {
            alert('Terjadi kesalahan saat menghapus data permanen.');
            showNotification('Terjadi kesalahan saat menghapus data permanen.', 'error');
            console.error(error);
          });
      }
    }
  </script>
</body>

</html>