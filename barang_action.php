<?php
require_once 'inc/db.php';

$action = $_REQUEST['action'] ?? '';

/*
| ========================= ADD =========================
*/
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis = $_POST['jenis'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $idsatuan = !empty($_POST['idsatuan']) ? (int)$_POST['idsatuan'] : null;
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $mysqli->prepare(
        "INSERT INTO barang (jenis, nama, idsatuan, harga, status) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssiii", $jenis, $nama, $idsatuan, $harga, $status);
    $stmt->execute();
    $stmt->close();

    header("Location: barang.php");
    exit;
}

/*
| ========================= EDIT =========================
*/
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $jenis = $_POST['jenis'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $idsatuan = !empty($_POST['idsatuan']) ? (int)$_POST['idsatuan'] : null;
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $mysqli->prepare(
        "UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, harga = ?, status = ? WHERE idbarang = ?"
    );
    $stmt->bind_param("ssiiii", $jenis, $nama, $idsatuan, $harga, $status, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: barang.php");
    exit;
}

/*
| ========================= NONAKTIFKAN / AKTIFKAN / HAPUS =========================
| Mempertahankan parameter 'view' agar filter tetap pada posisi semula
*/

if (($action === 'nonaktif' || $action === 'aktif' || $action === 'delete') && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $current_view = $_GET['view'] ?? 'semua'; 

    if ($action === 'nonaktif') {
        $stmt = $mysqli->prepare("UPDATE barang SET status=0 WHERE idbarang=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    } elseif ($action === 'aktif') {
        $stmt = $mysqli->prepare("UPDATE barang SET status=1 WHERE idbarang=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    } elseif ($action === 'delete') {
        $stmt = $mysqli->prepare("DELETE FROM barang WHERE idbarang=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    
    // Pastikan $stmt ditutup jika sudah dieksekusi
    if (isset($stmt)) $stmt->close();

    header("Location: barang.php?view={$current_view}");
    exit;
}

// fallback
header("Location: barang.php");
exit;