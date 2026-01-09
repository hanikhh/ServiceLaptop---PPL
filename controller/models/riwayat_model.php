<?php
function getRiwayatData($conn, $search, $status_filter, $sort_column, $sort_order, $page = 1, $items_per_page = 10) {
    // Implementasi logika query di sini
    // ...
}


function getTotalRiwayatCount($conn, $search, $status_filter) {
    $query = "SELECT COUNT(*) FROM riwayat_perbaikan rp JOIN pelanggan p ON rp.pelanggan_id = p.id WHERE rp.deleted_at IS NULL";

    if (!empty($search)) {
        $query .= " AND p.nama LIKE ?";
    }

    if (!empty($status_filter)) {
        $query .= " AND rp.status = ?";
    }

    $stmt = $conn->prepare($query);

    if (!empty($search) && !empty($status_filter)) {
        $search_param = "%" . $search . "%";
        $stmt->bind_param("ss", $search_param, $status_filter);
    } else if (!empty($search)) {
        $search_param = "%" . $search . "%";
        $stmt->bind_param("s", $search_param);
    } else if (!empty($status_filter)) {
        $stmt->bind_param("s", $status_filter);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    return (int)$row['COUNT(*)'];
}

// Fungsi-fungsi lain yang mungkin diperlukan