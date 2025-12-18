<?php
include "inc/db.php";

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'add_pengadaan') {
    $vendor_id = intval($_POST['vendor_id']);
    $iduser = 1; // contoh user ID, bisa diganti sesuai login
    $mysqli->query("INSERT INTO pengadaan (vendor_idvendor, iduser) VALUES ($vendor_id, $iduser)");
    $idpengadaan = $mysqli->insert_id;

    $idbarang_arr = $_POST['idbarang'];
    $harga_arr = $_POST['harga_satuan'];
    $jumlah_arr = $_POST['jumlah'];
    $sub_arr = $_POST['sub_total'];

    for($i=0; $i < count($idbarang_arr); $i++){
        $idb = intval($idbarang_arr[$i]);
        $h = intval($harga_arr[$i]);
        $j = intval($jumlah_arr[$i]);
        $s = intval($sub_arr[$i]);

        $mysqli->query("INSERT INTO detail_pengadaan (idpengadaan, idbarang, harga_satuan, jumlah, sub_total) 
                        VALUES ($idpengadaan, $idb, $h, $j, $s)");
    }

    header("Location: pengadaan.php");
    exit;
}
?>
