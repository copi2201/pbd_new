<?php
require_once 'inc/db.php';

// pastikan koneksi $mysqli ada

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {

    case 'add':
        // Ambil data dari form
        $username = $mysqli->real_escape_string($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $idrole   = (int)$_POST['idrole'];

        $sql = "INSERT INTO user (username, password, idrole) 
                VALUES ('$username', '$password', $idrole)";
        if($mysqli->query($sql)) {
            header("Location: user.php");
            exit;
        } else {
            die("Error tambah user: " . $mysqli->error);
        }
    break;

    case 'edit':
        $iduser = (int)$_POST['iduser'];
        $username = $mysqli->real_escape_string($_POST['username']);
        $idrole   = (int)$_POST['idrole'];

        // update password hanya jika diisi
        if(!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE user 
                    SET username='$username', password='$password', idrole=$idrole 
                    WHERE iduser=$iduser";
        } else {
            $sql = "UPDATE user 
                    SET username='$username', idrole=$idrole 
                    WHERE iduser=$iduser";
        }

        if($mysqli->query($sql)) {
            header("Location: user.php");
            exit;
        } else {
            die("Error edit user: " . $mysqli->error);
        }
    break;

    case 'delete':
        $iduser = (int)$_GET['id'];
        $sql = "DELETE FROM user WHERE iduser=$iduser";
        if($mysqli->query($sql)) {
            header("Location: user.php");
            exit;
        } else {
            die("Error hapus user: " . $mysqli->error);
        }
    break;

    default:
        die("Aksi tidak valid.");
}
