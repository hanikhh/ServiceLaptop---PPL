<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Tambahkan koneksi database
require_once '../controller/config/config.php';

// Menangani notifikasi dari session
$notification_message = '';
$notification_type = 'success';

if (isset($_SESSION['notification'])) {
    $notification_message = $_SESSION['notification']['message'];
    $notification_type = $_SESSION['notification']['type'] ?? 'success';
    // Hapus notifikasi dari session setelah diambil
    unset($_SESSION['notification']);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan - Service Laptop</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/pelanggan.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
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
        <div class="section-wrapper table table-striped">
            <h3 class="text-center mb-3">Tambah Pelanggan</h3>
            <form action="../controller/config/proses.php" method="POST" class="form-container" id="customerForm" novalidate>
                <div class="mb-3">
                    <label for="nama">Nama Pelanggan</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        required
                        pattern="[A-Za-z\s]+"
                        title="Hanya huruf dan spasi yang diperbolehkan"
                        placeholder="Masukkan nama pelanggan">
                    <div class="error-message" id="nama-error"></div>
                </div>

                <div class="mb-3">
                    <label for="kontak">Nomor Kontak</label>
                    <input
                        type="tel"
                        class="form-control"
                        id="kontak"
                        name="kontak"
                        required
                        pattern="[0-9]+"
                        title="Hanya angka yang diperbolehkan"
                        placeholder="Masukkan nomor kontak">
                    <div class="error-message" id="kontak-error"></div>
                </div>

                <div class="mb-3">
                    <label for="merk_laptop">Merk Laptop</label>
                    <input
                        type="text"
                        class="form-control"
                        id="merk_laptop"
                        name="merk_laptop"
                        required
                        pattern="[A-Za-z0-9\s]+"
                        title="Hanya huruf, angka, dan spasi yang diperbolehkan"
                        placeholder="Contoh: Asus, Lenovo">
                    <div class="error-message" id="merk_laptop-error"></div>
                </div>

                <div class="mb-3">
                    <label for="tgl_masuk">Tanggal Masuk</label>
                    <input
                        type="date"
                        class="form-control date-picker"
                        id="tgl_masuk"
                        name="tgl_masuk"
                        required
                        value="<?php echo date('Y-m-d'); ?>">
                    <div class="error-message" id="tgl_masuk-error"></div>
                </div>

                <div class="mb-3">
                    <label for="kasus">Deskripsi Kerusakan</label>
                    <input
                        type="text"
                        class="form-control"
                        id="kasus"
                        name="kasus"
                        required
                        pattern="[A-Za-z0-9\s.,]+"
                        title="Hanya huruf, angka, spasi, titik, dan koma yang diperbolehkan"
                        placeholder="Jelaskan kerusakan laptop">
                    <div class="error-message" id="kasus-error"></div>
                </div>

                <div class="mb-3">
                    <label for="kelengkapan">Kelengkapan Barang</label>
                    <input
                        type="text"
                        class="form-control"
                        id="kelengkapan"
                        name="kelengkapan"
                        required
                        pattern="[A-Za-z0-9\s,.]+"
                        title="Hanya huruf, angka, spasi, titik, dan koma yang diperbolehkan"
                        placeholder="Contoh: Charger, Mouse">
                    <div class="error-message" id="kelengkapan-error"></div>
                </div>

                <button type="submit" class="btn-primary">Simpan Data</button>
            </form>
        </div>

        <div>
            <div class="section-wrapper">
                <h3 class="text-center mb-2">Data Pelanggan dengan Status Belum Selesai</h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kontak</th>
                            <th>Merk Laptop</th>
                            <th>Kasus</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $unfinished_query = "SELECT p.nama, p.kontak, p.merk_laptop, r.kasus, r.tgl_masuk, r.status 
                                                 FROM pelanggan p 
                                                 JOIN riwayat_perbaikan r ON p.id = r.pelanggan_id
                                                 WHERE r.status != 'selesai' AND r.deleted_at IS NULL
                                                 ORDER BY r.tgl_masuk DESC";
                        $unfinished_result = $conn->query($unfinished_query);
                        if ($unfinished_result && $unfinished_result->num_rows > 0) {
                            while ($row = $unfinished_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['kontak']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['merk_laptop']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['kasus']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['tgl_masuk']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Tidak ada data pelanggan dengan status belum selesai.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="section-wrapper">
                <h3 class="text-center mb-2">Ringkasan Status Pelanggan</h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $status_query = "SELECT status, COUNT(*) as count 
                                             FROM riwayat_perbaikan 
                                             WHERE deleted_at IS NULL
                                             GROUP BY status";
                        $status_result = $conn->query($status_query);
                        if ($status_result && $status_result->num_rows > 0) {
                            while ($row = $status_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                                echo "<td>" . $row['count'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2'>Tidak ada data status pelanggan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Toast Notification Container -->
    <div id="toast-notification" class="toast-notification <?php echo !empty($notification_message) ? 'show ' . $notification_type : ''; ?>">
        <?php echo $notification_message; ?>
    </div>

    <script>
        // Fungsi untuk menampilkan notifikasi
        function showToast(message, type = 'success', duration = 3000) {
            const toast = document.getElementById('toast-notification');

            if (!toast) {
                console.error('Toast element not found!');
                return;
            }

            // Remove any existing classes except toast-notification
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

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('customerForm');
            
            // Form validation function
            function validateForm(e) {
                let isValid = true;
                
                // Validate nama (only letters and spaces)
                const nama = document.getElementById('nama');
                const namaError = document.getElementById('nama-error');
                if (!nama.value.match(/^[A-Za-z\s]+$/)) {
                    namaError.textContent = 'Nama hanya boleh mengandung huruf dan spasi';
                    isValid = false;
                } else {
                    namaError.textContent = '';
                }
                
                // Validate kontak (only numbers)
                const kontak = document.getElementById('kontak');
                const kontakError = document.getElementById('kontak-error');
                if (!kontak.value.match(/^[0-9]+$/)) {
                    kontakError.textContent = 'Nomor kontak hanya boleh berisi angka';
                    isValid = false;
                } else {
                    kontakError.textContent = '';
                }
                
                // Validate merk_laptop (letters, numbers, spaces)
                const merkLaptop = document.getElementById('merk_laptop');
                const merkLaptopError = document.getElementById('merk_laptop-error');
                if (!merkLaptop.value.match(/^[A-Za-z0-9\s]+$/)) {
                    merkLaptopError.textContent = 'Merk laptop hanya boleh mengandung huruf, angka, dan spasi';
                    isValid = false;
                } else {
                    merkLaptopError.textContent = '';
                }
                
                // Validate kasus (letters, numbers, spaces, periods, commas)
                const kasus = document.getElementById('kasus');
                const kasusError = document.getElementById('kasus-error');
                if (!kasus.value.match(/^[A-Za-z0-9\s.,]+$/)) {
                    kasusError.textContent = 'Deskripsi kerusakan hanya boleh mengandung huruf, angka, spasi, titik, dan koma';
                    isValid = false;
                } else {
                    kasusError.textContent = '';
                }
                
                // Validate kelengkapan (letters, numbers, spaces, periods, commas)
                const kelengkapan = document.getElementById('kelengkapan');
                const kelengkapanError = document.getElementById('kelengkapan-error');
                if (!kelengkapan.value.match(/^[A-Za-z0-9\s.,]+$/)) {
                    kelengkapanError.textContent = 'Kelengkapan barang hanya boleh mengandung huruf, angka, spasi, titik, dan koma';
                    isValid = false;
                } else {
                    kelengkapanError.textContent = '';
                }
                
                if (!isValid) {
                    e.preventDefault();
                    showToast('Form tidak valid. Mohon periksa kembali input Anda.', 'error');
                }
                
                return isValid;
            }
            
            // Add event listener to form submission
            form.addEventListener('submit', validateForm);
            
            // Real-time validation for each input field
            const inputs = form.querySelectorAll('input[pattern]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const errorId = this.id + '-error';
                    const errorElement = document.getElementById(errorId);
                    
                    if (this.validity.patternMismatch) {
                        errorElement.textContent = this.title;
                        this.classList.add('invalid');
                    } else {
                        errorElement.textContent = '';
                        this.classList.remove('invalid');
                    }
                });
            });

            // Menampilkan notifikasi saat halaman dimuat jika ada pesan
            <?php if (!empty($notification_message)): ?>
                showToast('<?php echo addslashes($notification_message); ?>', '<?php echo $notification_type; ?>');
            <?php endif; ?>

            // Pastikan input tanggal menggunakan datepicker
            const dateInput = document.getElementById('tgl_masuk');

            // Menangani klik pada input tanggal untuk memastikan datepicker muncul
            dateInput.addEventListener('click', function() {
                this.showPicker();
            });

            // Menangani focus pada input tanggal
            dateInput.addEventListener('focus', function() {
                this.showPicker();
            });
        });
    </script>
</body>

</html>