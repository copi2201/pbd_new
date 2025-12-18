<?php
require_once 'inc/db.php';

$action = $_REQUEST['action'] ?? '';

if ($action == 'add') {
    $nama = $_POST['nama_satuan'];
    $status = isset($_POST['status']) ? 1 : 0;
    $stmt = $mysqli->prepare("INSERT INTO satuan (nama_satuan, status) VALUES (?,?)");
    $stmt->bind_param("si", $nama, $status);
    $stmt->execute();
}

elseif ($action == 'edit') {
    $id = $_POST['idsatuan'];
    $nama = $_POST['nama_satuan'];
    $status = isset($_POST['status']) ? 1 : 0;
    $stmt = $mysqli->prepare("UPDATE satuan SET nama_satuan=?, status=? WHERE idsatuan=?");
    $stmt->bind_param("sii", $nama, $status, $id);
    $stmt->execute();
}

elseif ($action == 'nonaktif') {
    $id = $_GET['id'];
    $mysqli->query("UPDATE satuan SET status=0 WHERE idsatuan=$id");
}

elseif ($action == 'aktif') {
    $id = $_GET['id'];
    $mysqli->query("UPDATE satuan SET status=1 WHERE idsatuan=$id");
}

elseif ($action == 'delete') {
    $id = $_GET['id'];
    $mysqli->query("DELETE FROM satuan WHERE idsatuan=$id");
}

header("Location: satuan.php");
exit;
