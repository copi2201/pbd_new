<?php
require_once 'inc/db.php';

$action = $_POST['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Data Header
    $iduser = (int)$_POST['iduser'];
    // $total_bayar digunakan hanya untuk validasi awal, perhitungan total final dilakukan di SP
    $total_bayar = (float)$_POST['total_bayar']; 

    // Data Detail Array (kuantitas dan idbarang adalah satu-satunya data yang dibutuhkan)
    $idbarangs = $_POST['idbarang'] ?? [];
    $kuantitases = $_POST['kuantitas'] ?? [];

    if (empty($idbarangs) || $total_bayar <= 0) {
        // Redirect jika transaksi kosong
        header("Location: penjualan.php?error=empty");
        exit;
    }
    
    // =======================================================
    // 1. Panggil SP Header Penjualan
    // =======================================================

    $stmt_header = $mysqli->prepare("CALL sp_tambah_penjualan(?)");
    if (!$stmt_header) {
        error_log('Prepare failed (sp_tambah_penjualan): ' . $mysqli->error);
        header("Location: penjualan.php?error=prepare_header");
        exit;
    }

    $stmt_header->bind_param("i", $iduser);
    if (!$stmt_header->execute()) {
        error_log('Execute failed (sp_tambah_penjualan): ' . $stmt_header->error);
        header("Location: penjualan.php?error=exec_header");
        exit;
    }

    // Pastikan semua result set dari CALL dibersihkan agar query berikutnya berjalan
    while ($mysqli->more_results() && $mysqli->next_result()) {
        // kosongkan setiap result set jika ada
        $tmp = $mysqli->use_result();
        if ($tmp instanceof mysqli_result) {
            $tmp->free();
        }
    }

    // Ambil ID Penjualan yang baru dibuat melalui LAST_INSERT_ID()
    // Karena beberapa konfigurasi/stored-proc mungkin tidak mengisi insert_id langsung
    $res_last = $mysqli->query("SELECT LAST_INSERT_ID() AS id");
    if ($res_last) {
        $row_last = $res_last->fetch_assoc();
        $idpenjualan = (int)$row_last['id'];
        $res_last->free();
    } else {
        $idpenjualan = (int)$mysqli->insert_id;
    }

    $stmt_header->close();

    if (empty($idpenjualan) || $idpenjualan <= 0) {
        header("Location: penjualan.php?error=failed_create");
        exit;
    }

    // =======================================================
    // 2. Panggil SP Detail Penjualan (Looping)
    // =======================================================
    $stmt_detail = $mysqli->prepare("CALL sp_tambah_detail_penjualan(?, ?, ?)");
    if (!$stmt_detail) {
        error_log('Prepare failed (sp_tambah_detail_penjualan): ' . $mysqli->error);
        header("Location: penjualan.php?error=prepare_detail");
        exit;
    }

    for ($i = 0; $i < count($idbarangs); $i++) {
        $idbarang = (int)$idbarangs[$i];
        $kuantitas = (int)$kuantitases[$i];

        // Skip jika data tidak valid
        if ($idbarang <= 0 || $kuantitas <= 0) {
            continue;
        }

        // Panggil SP: (idpenjualan, idbarang, jumlah)
        // Gunakan tipe integer untuk semua parameter
        $stmt_detail->bind_param("iii", $idpenjualan, $idbarang, $kuantitas);
        if (!$stmt_detail->execute()) {
            error_log('Execute failed (sp_tambah_detail_penjualan): ' . $stmt_detail->error);
            // lanjutkan ke item berikutnya, atau break jika ingin abort seluruh transaksi
            continue;
        }

        // Bersihkan result set yang mungkin dikembalikan oleh stored procedure sebelum iterasi berikutnya
        while ($mysqli->more_results() && $mysqli->next_result()) {
            $tmpd = $mysqli->use_result();
            if ($tmpd instanceof mysqli_result) $tmpd->free();
        }
    }

    $stmt_detail->close();

    // =======================================================
    // 3. Selesai dan Redirect
    // =======================================================
    // Disarankan membuat halaman penjualan_list.php atau penjualan_nota.php
    header("Location: penjualan.php");
    exit;
}

// Redirect jika tidak ada aksi yang valid
header("Location: penjualan.php");
exit;