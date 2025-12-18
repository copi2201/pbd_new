<?php
// Ambil pengadaan yang belum diterima
function getPengadaanPending(mysqli $db) {
    $sql = "
        SELECT 
            p.idpengadaan, 
            v.nama_vendor
        FROM pengadaan p
        LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
        WHERE p.status = 0
        ORDER BY p.idpengadaan DESC
    ";
    return $db->query($sql);
}

// Ambil semua penerimaan
function getPenerimaan(mysqli $db) {
    return $db->query("
        SELECT pr.idpenerimaan, pr.created_at, u.username AS user_input,
               p.idpengadaan, v.nama_vendor, pr.status
        FROM penerimaan pr
        LEFT JOIN pengadaan p ON pr.idpengadaan = p.idpengadaan
        LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
        LEFT JOIN user u ON pr.iduser = u.iduser
        ORDER BY pr.idpenerimaan DESC
    ");
}


function getHeaderPenerimaan(mysqli $db, int $id) {
    $stmt = $db->prepare("
        SELECT pr.idpenerimaan, pr.created_at, u.username AS user_input,
               p.idpengadaan, v.nama_vendor, pr.status
        FROM penerimaan pr
        LEFT JOIN pengadaan p ON pr.idpengadaan = p.idpengadaan
        LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
        LEFT JOIN user u ON pr.iduser = u.iduser
        WHERE pr.idpenerimaan = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Ambil detail penerimaan
function getDetailPenerimaan(mysqli $db, int $id) {
    $stmt = $db->prepare("
        SELECT dp.iddetail_penerimaan, dp.idpenerimaan, b.nama AS nama_barang,
               dp.jumlah_terima, dp.harga_satuan_terima, dp.sub_total_terima
        FROM detail_penerimaan dp
        LEFT JOIN barang b ON dp.idbarang = b.idbarang
        WHERE dp.idpenerimaan = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result();
}
?>
