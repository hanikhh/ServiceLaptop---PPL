<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
include '../controller/config/config.php';
include '../controller/models/riwayat_model.php';

function getNextSortOrder($column, $current_column, $current_order)
{
    if ($current_column !== $column) {
        return 'ASC';
    }

    switch ($current_order) {
        case '': 
            return 'ASC';
        case 'ASC': 
            return 'DESC';
        case 'DESC': 
            return ''; 
        default:
            return 'ASC';
    }
}


function getSortIcon($column, $current_column, $current_order)
{
    if ($current_column !== $column) {
        return '<i class="fas fa-sort sort-icon"></i>';
    }

    switch ($current_order) {
        case 'ASC':
            return '<i class="fas fa-sort-up sort-icon"></i>';
        case 'DESC':
            return '<i class="fas fa-sort-down sort-icon"></i>';
        default:
            return '<i class="fas fa-sort sort-icon"></i>';
    }
}

$sort_column = isset($_GET['sort']) ? $_GET['sort'] : '';
$sort_order = isset($_GET['order']) ? $_GET['order'] : '';
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$search_display = htmlspecialchars($search); 
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';


$items_per_page = 10; 


$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$allowed_columns = [
    'nama' => 'p.nama',
    'kontak' => 'p.kontak',
    'merk_laptop' => 'p.merk_laptop',
    'kelengkapan' => 'r.kelengkapan',
    'kasus' => 'r.kasus',
    'analisis_kasus' => 'r.analisis_kasus',
    'tgl_masuk' => 'r.tgl_masuk',
    'tgl_keluar' => 'r.tgl_keluar',
    'biaya' => 'r.biaya',
    'status' => 'r.status'
];

$query = "SELECT p.id AS pelanggan_id, p.nama, p.kontak, p.merk_laptop,
                 r.kelengkapan, r.kasus, r.analisis_kasus, r.tgl_masuk, 
                 r.tgl_keluar, r.biaya, r.status 
          FROM pelanggan p 
          JOIN riwayat_perbaikan r ON p.id = r.pelanggan_id
          WHERE r.deleted_at IS NULL";



if (!empty($search)) {
    $query .= " AND p.nama LIKE ?";
}


if (!empty($status_filter)) {
    $query .= " AND r.status = ?";
}


if (!empty($sort_column) && array_key_exists($sort_column, $allowed_columns) && !empty($sort_order)) {

    $actual_sort_column = $allowed_columns[$sort_column];
    $actual_sort_order = $sort_order;
} else {

    $actual_sort_column = 'r.tgl_masuk';
    $actual_sort_order = 'DESC';
}
$query .= " ORDER BY $actual_sort_column $actual_sort_order";

$stmt = $conn->prepare($query);


$params = [];
$types = '';


if (!empty($search)) {
    $search = '%' . $search . '%';
    $params[] = $search;
    $types .= 's';
}

if (!empty($status_filter)) {
    $params[] = $status_filter;
    $types .= 's';
}


if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}


$stmt->execute();


$result = $stmt->get_result();


$total_items = $result->num_rows;
$total_pages = ($total_items > 0) ? ceil($total_items / $items_per_page) : 1;


$page = max(1, min($page, $total_pages));

$offset = ($page - 1) * $items_per_page;
$result->data_seek($offset);
$page_results = [];
for ($i = 0; $i < $items_per_page && $row = $result->fetch_assoc(); $i++) {
    $page_results[] = $row;
}



$url_params =
    (!empty($search) ? '&search=' . urlencode($search) : '') .
    (!empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '') .
    (!empty($sort_column) ? '&sort=' . urlencode($sort_column) : '') .
    (!empty($sort_order) ? '&order=' . urlencode($sort_order) : '');



?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Perbaikan</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/riwayat.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>


<body class="deafult-theme">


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
            <button id="filterToggle" class="filter-toggle">
                <i class="fas fa-filter"></i> Filter
            </button>
            
            <div id="filterSidebar" class="filter-sidebar">
                <h2>Filter</h2>
                <form method="GET">
                    <h6>Filter berdasarkan Status</h6>
                    <select name="status_filter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="selesai" <?= $status_filter === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="diproses" <?= $status_filter === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="menunggu sparepart" <?= $status_filter === 'menunggu sparepart' ? 'selected' : '' ?>>Menunggu Sparepart</option>
                        <option value="SL" <?= $status_filter === 'SL' ? 'selected' : '' ?>>SL</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="?" class="btn btn-outline-secondary">Reset</a>
                </form>
            </div>

            <form method="POST" class="mb-4" action="riwayat.php">
                <div class="group">
                    <svg viewBox="0 0 24 24" aria-hidden="true" class="search-icon">
                        <g>
                            <path d="M21.53 20.47l-3.66-3.66C19.195 15.24 20 13.214 20 11c0-4.97-4.03-9-9-9s-9 4.03-9 9 4.03 9 9 9c2.215 0 4.24-.804 5.808-2.13l3.66 3.66c.147.146.34.22.53.22s.385-.073.53-.22c.295-.293.295-.767.002-1.06zM3.5 11c0-4.135 3.365-7.5 7.5-7.5s7.5 3.365 7.5 7.5-3.365 7.5-7.5 7.5-7.5-3.365-7.5-7.5z"></path>
                        </g>
                    </svg>
                    <input type="text" class="input" name="search" placeholder="Masukkan nama pelanggan..." value="<?= $search_display ?>">
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort_column) ?>">
                    <input type="hidden" name="order" value="<?= htmlspecialchars($sort_order) ?>">
                    <?php if (!empty($status_filter)): ?>
                        <input type="hidden" name="status_filter" value="<?= htmlspecialchars($status_filter) ?>">
                    <?php endif; ?>
                    <button type="submit" class="search-submit-btn">Cari</button>
                </div>
            </form>

            
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=1<?= $url_params ?>" aria-label="First">
                            <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= max(1, $page - 1) ?><?= $url_params ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 4); $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= $url_params ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= min($total_pages, $page + 1) ?><?= $url_params ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $total_pages ?><?= $url_params ?>" aria-label="Last">
                            <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>

            
            <table class="table table-striped">
                <thead class="font">
                    <tr>
                        <th>
                            <a href="?sort=nama&order=<?= getNextSortOrder('nama', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Nama
                                <?= getSortIcon('nama', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=kontak&order=<?= getNextSortOrder('kontak', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Nomor HP
                                <?= getSortIcon('kontak', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=merk_laptop&order=<?= getNextSortOrder('merk_laptop', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Merk Laptop
                                <?= getSortIcon('merk_laptop', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=kelengkapan&order=<?= getNextSortOrder('kelengkapan', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Kelengkapan
                                <?= getSortIcon('kelengkapan', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=kasus&order=<?= getNextSortOrder('kasus', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Kasus
                                <?= getSortIcon('kasus', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=analisis_kasus&order=<?= getNextSortOrder('analisis_kasus', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Analisis Kasus
                                <?= getSortIcon('analisis_kasus', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=tgl_masuk&order=<?= getNextSortOrder('tgl_masuk', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Tanggal Masuk
                                <?= getSortIcon('tgl_masuk', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=tgl_keluar&order=<?= getNextSortOrder('tgl_keluar', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Tanggal Keluar
                                <?= getSortIcon('tgl_keluar', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=biaya&order=<?= getNextSortOrder('biaya', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Biaya
                                <?= getSortIcon('biaya', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                        <th>
                            <a href="?sort=status&order=<?= getNextSortOrder('status', $sort_column, $sort_order) ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($status_filter) ? '&status_filter=' . urlencode($status_filter) : '' ?>" class="sort-link">
                                Status
                                <?= getSortIcon('status', $sort_column, $sort_order) ?>
                            </a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($page_results)) : ?>
                        <?php foreach ($page_results as $row) : ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['kontak']) ?></td>
                                <td><?= htmlspecialchars($row['merk_laptop']) ?></td>
                                <td><?= htmlspecialchars($row['kelengkapan']) ?></td>
                                <td><?= htmlspecialchars($row['kasus']) ?></td>
                                <td><?= htmlspecialchars($row['analisis_kasus'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['tgl_masuk']) ?></td>
                                <td><?= empty($row['tgl_keluar']) || $row['tgl_keluar'] == '0000-00-00' ? '-' : htmlspecialchars($row['tgl_keluar']) ?></td>
                                <td>
                                    <?= !empty($row['biaya'])
                                        ? number_format($row['biaya'], 0, ',', '.')
                                        : '-' ?>
                                </td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="10" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>

        
        <div class="text-end mb-3">
            <form action="../controller/proses/export_excel.php" method="GET" class="d-inline-flex gap-2 align-items-center justify-content-end">
                <select name="bulan" class="form-select" style="width: auto;">
                    <option value="">Semua Bulan</option>
                    <?php
                    $bulan_list = [
                        '1' => 'Januari',
                        '2' => 'Februari',
                        '3' => 'Maret',
                        '4' => 'April',
                        '5' => 'Mei',
                        '6' => 'Juni',
                        '7' => 'Juli',
                        '8' => 'Agustus',
                        '9' => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember'
                    ];
                    foreach ($bulan_list as $nomor => $nama) {
                        echo "<option value=\"$nomor\">$nama</option>";
                    }
                    ?>
                </select>
                <select name="tahun" class="form-select" style="width: auto;">
                    <option value="">Semua Tahun</option>
                    <?php
                    $tahunSekarang = date('Y');
                    for ($tahun = $tahunSekarang; $tahun >= $tahunSekarang - 5; $tahun--) {
                        echo "<option value=\"$tahun\">$tahun</option>";
                    }
                    ?>
                </select>
                <select name="status_export" class="form-select" style="width: auto;">
                    <option value="">Semua Status</option>
                    <option value="selesai">Selesai</option>
                    <option value="diproses">Diproses</option>
                    <option value="menunggu sparepart">Menunggu Sparepart</option>
                    <option value="SL">SL</option>
                </select>
                <?php if (!empty($status_filter)): ?>
                    <input type="hidden" name="status_filter" value="<?= htmlspecialchars($status_filter) ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-success">Unduh Excel</button>
            </form>
        </div>

    </main>

    
    <script src="../assets/js/riwayat.js"></script>

</body>

</html>