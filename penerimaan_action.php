<?php
include "inc/db.php";

$action = $_POST['action'] ?? '';

if($action == 'add_penerimaan') {
    $idpengadaan = $_POST['idpengadaan'];
    $iduser = 1; // superadmin

    $mysqli->begin_transaction();

    try {
        // 1. Insert ke penerimaan
        $stmt = $mysqli->prepare("INSERT INTO penerimaan (idpengadaan, iduser) VALUES (?, ?)");
        $stmt->bind_param("ii", $idpengadaan, $iduser);
        $stmt->execute();

        $idpenerimaan = $mysqli->insert_id;

        // 2. Ambil detail pengadaan untuk disalin
        $detail_stmt = $mysqli->prepare("
            SELECT idbarang, jumlah, harga_satuan
            FROM detail_pengadaan
            WHERE idpengadaan = ?
        ");
        $detail_stmt->bind_param("i", $idpengadaan);
        $detail_stmt->execute();
        $result = $detail_stmt->get_result();

        while($row = $result->fetch_assoc()) {
            $idbarang = $row['idbarang'];
            $jumlah_terima = $row['jumlah'];
            $harga_satuan_terima = $row['harga_satuan'];
            $sub_total_terima = $jumlah_terima * $harga_satuan_terima;

            $stmt2 = $mysqli->prepare("
                INSERT INTO detail_penerimaan
                (idpenerimaan, idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt2->bind_param("iiiii", $idpenerimaan, $idbarang, $jumlah_terima, $harga_satuan_terima, $sub_total_terima);
            $stmt2->execute();
        }

        $stmt3 = $mysqli->prepare("UPDATE pengadaan SET status=1 WHERE idpengadaan=?");
        $stmt3->bind_param("i", $idpengadaan);
        $stmt3->execute();

        $mysqli->commit();

        header("Location: penerimaan.php");
        exit;

    } catch(Exception $e) {
        $mysqli->rollback();
        echo "Terjadi kesalahan: " . $e->getMessage();
        exit;
    }
} else {
    echo "Aksi tidak dikenali.";
}
