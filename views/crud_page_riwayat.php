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
                 r.tgl_keluar, r.biaya, r.status 
          FROM pelanggan p 
          JOIN riwayat_perbaikan r ON p.id = r.pelanggan_id
          WHERE r.deleted_at IS NULL";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
  $search = trim($_GET['search']);
  $query .= " AND p.nama LIKE ?";
}

$stmt = $conn->prepare($query);

if (!empty($search)) {
  $param = "%" . $search . "%";
  $stmt->bind_param("s", $param);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/update.css">
  <title>Update Perbaikan</title>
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

  <main class="content">
    <div class="main-container">

      <!-- New Search Bar Style -->
      <form method="GET" class="group">
        <svg viewBox="0 0 24 24" aria-hidden="true" class="search-icon">
          <g>
            <path d="M21.53 20.47l-3.66-3.66C19.195 15.24 20 13.214 20 11c0-4.97-4.03-9-9-9s-9 4.03-9 9 4.03 9 9 9c2.215 0 4.24-.804 5.808-2.13l3.66 3.66c.147.146.34.22.53.22s.385-.073.53-.22c.295-.293.295-.767.002-1.06zM3.5 11c0-4.135 3.365-7.5 7.5-7.5s7.5 3.365 7.5 7.5-3.365 7.5-7.5 7.5-7.5-3.365-7.5-7.5z"></path>
          </g>
        </svg>
        <input
          type="text"
          class="input"
          name="search"
          placeholder="Masukkan nama pelanggan"
          value="<?= htmlspecialchars($search) ?>" />
      </form>

      <div class="table-responsive">
        <table class="table table-striped editable-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Nomor HP</th>
              <th>Merk Laptop</th>
              <th>Kelengkapan</th>
              <th>Kasus</th>
              <th>Analisis Kasus</th>
              <th>Tgl Masuk</th>
              <th>Tgl Keluar</th>
              <th>Biaya</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0) : ?>
              <?php while ($row = $result->fetch_assoc()) : ?>
                <tr>
                  <td><input type="text" class="form-control nama" value="<?= htmlspecialchars($row['nama']) ?>"></td>
                  <td><input type="text" class="form-control kontak" value="<?= htmlspecialchars($row['kontak']) ?>"></td>
                  <td><input type="text" class="form-control merk_laptop" value="<?= htmlspecialchars($row['merk_laptop']) ?>"></td>
                  <td><input type="text" class="form-control kelengkapan" value="<?= htmlspecialchars($row['kelengkapan']) ?>"></td>
                  <td><input type="text" class="form-control kasus" value="<?= htmlspecialchars($row['kasus']) ?>"></td>
                  <td><input type="text" class="form-control analisis_kasus" value="<?= htmlspecialchars($row['analisis_kasus'] ?? '') ?>"></td>
                  <td><input type="date" class="form-control tgl_masuk" value="<?= htmlspecialchars($row['tgl_masuk'] ?? '') ?>"></td>
                  <td><input type="date" class="form-control tgl_keluar" value="<?= htmlspecialchars($row['tgl_keluar'] ?? '') ?>"></td>
                  <td><input type="number" class="form-control biaya" value="<?= htmlspecialchars($row['biaya']) ?>"></td>
                  <td>
                    <select class="form-select status">
                      <option value="Selesai" <?= $row['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                      <option value="Diproses" <?= $row['status'] === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                      <option value="Menunggu Sparepart" <?= $row['status'] === 'Menunggu Sparepart' ? 'selected' : '' ?>>Menunggu Sparepart</option>
                      <option value="SL" <?= $row['status'] === 'SL' ? 'selected' : '' ?>>SL</option>
                    </select>
                  </td>
                  <td>
                    <div class="action-btns">
                      <input type="hidden" class="riwayat_id" value="<?= htmlspecialchars($row['riwayat_id']) ?>">
                      <input type="hidden" class="pelanggan_id" value="<?= htmlspecialchars($row['pelanggan_id']) ?>">

                      <button type="button" class="btn btn-sm btn-warning update-btn">Update</button>
                      <button type="button" class="btn btn-sm btn-danger" onclick="deleteRiwayat(<?= htmlspecialchars($row['riwayat_id']) ?>)">Hapus</button>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else : ?>
              <tr>
                <td colspan="11" class="text-center">Data tidak ditemukan.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- Toast Notification Container -->
  <div id="toast-notification" class="toast-notification"></div>
  <script>
    document.querySelectorAll('.update-btn').forEach(button => {
      button.addEventListener('click', function() {
        let row = this.closest('tr');
        let data = {
          riwayat_id: row.querySelector('.riwayat_id').value,
          pelanggan_id: row.querySelector('.pelanggan_id').value,
          nama: row.querySelector('.nama').value,
          kontak: row.querySelector('.kontak').value,
          merk_laptop: row.querySelector('.merk_laptop').value,
          kelengkapan: row.querySelector('.kelengkapan').value,
          kasus: row.querySelector('.kasus').value,
          analisis: row.querySelector('.analisis_kasus').value,
          tgl_masuk: row.querySelector('.tgl_masuk').value,
          tgl_keluar: row.querySelector('.tgl_keluar').value,
          biaya: row.querySelector('.biaya').value,
          status: row.querySelector('.status').value
        };

        fetch('../controller/update/update_all.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
          })
          .then(response => response.json())
          .then(result => {
            if (result.status === 'success') {
              showToast(result.message, 'success');
              setTimeout(() => {
                location.reload();
              }, 1500);
            } else {
              showToast('Gagal memperbarui data: ' + result.message, 'error');
            }
          })
          .catch(error => {
            showToast('Terjadi kesalahan.', 'error');
            console.error(error);
          });
      });
    });

    function deleteRiwayat(id) {
      if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        fetch('../controller/proses/delete_riwayat.php', {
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
              showToast(result.message, 'success');
              setTimeout(() => {
                location.reload();
              }, 1500);
            } else {
              showToast(`Gagal menghapus data: ${result.message}`, 'error');
            }
          })
          .catch(error => {
            showToast('Terjadi kesalahan saat menghapus data.', 'error');
            console.error(error);
          });
      }
    }

    // Function to show toast notification
    function showToast(message, type = 'success', duration = 3000) {
      const toast = document.getElementById('toast-notification');

      // Remove any existing classes
      toast.className = 'toast-notification';

      // Add the type class
      toast.classList.add(type);

      // Set the message
      toast.textContent = message;

      // Show the toast
      toast.classList.add('show');

      // Hide after the specified duration
      setTimeout(() => {
        toast.classList.remove('show');
      }, duration);
    }

    // Check if there's a notification message to display on page load
    <?php if (!empty($notification_message)): ?>
      document.addEventListener('DOMContentLoaded', function() {
        showToast('<?php echo $notification_message; ?>', '<?php echo $notification_type; ?>');
      });
    <?php endif; ?>

  </script>
</body>

</html>