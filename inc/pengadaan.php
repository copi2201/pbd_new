<?php
// Ambil semua vendor
function getVendors($mysqli) {
    return $mysqli->query("SELECT * FROM vendor WHERE status = 1 ORDER BY nama_vendor ASC");
}

// Ambil semua barang
function getBarang($mysqli) {
    return $mysqli->query("SELECT * FROM barang WHERE status = 1 ORDER BY nama ASC");
}

// Ambil header pengadaan
function getHeaderPengadaan($mysqli, $id) {
    $sql = "SELECT p.*, v.nama_vendor, u.username AS user_input
            FROM pengadaan p
            JOIN vendor v ON p.vendor_idvendor = v.idvendor
            JOIN user u ON p.iduser = u.iduser
            WHERE p.idpengadaan = $id";
    return $mysqli->query($sql)->fetch_assoc();
}

// Ambil detail pengadaan
function getDetailPengadaan($mysqli, $id) {
    $sql = "SELECT dp.*, b.nama AS nama_barang, dp.harga_satuan, dp.jumlah, dp.sub_total
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpengadaan = $id";
    return $mysqli->query($sql);
}
?>
