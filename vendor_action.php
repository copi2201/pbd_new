<?php
require_once 'inc/db.php';

$action = $_REQUEST['action'] ?? '';

if ($action == 'add') {
    // gunakan Stored Procedure
    $stmt = $mysqli->prepare("CALL sp_tambah_vendor(?,?,?)");
    $stmt->bind_param("sii", $_POST['nama_vendor'], $_POST['badan_hukum'], $_POST['status']);
    $stmt->execute();
}

elseif ($action == 'edit') {
    $stmt = $mysqli->prepare("UPDATE vendor 
        SET nama_vendor=?, badan_hukum=?, status=? 
        WHERE idvendor=?");
    $stmt->bind_param("siii", $_POST['nama_vendor'], $_POST['badan_hukum'], $_POST['status'], $_POST['idvendor']);
    $stmt->execute();
}

elseif ($action == 'nonaktif') {
    $mysqli->query("UPDATE vendor SET status=0 WHERE idvendor=" . $_GET['id']);
}

elseif ($action == 'aktif') {
    $mysqli->query("UPDATE vendor SET status=1 WHERE idvendor=" . $_GET['id']);
}

elseif ($action == 'delete') {
    $mysqli->query("DELETE FROM vendor WHERE idvendor=" . $_GET['id']);
}

header("Location: vendor.php");
exit;
