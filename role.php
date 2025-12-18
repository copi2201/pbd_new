<?php
require_once '../../koneksi.php';

class Role {

    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll() {
        $sql = "SELECT * FROM role ORDER BY idrole DESC";
        return $this->conn->query($sql);
    }

    public function getAktif() {
        $sql = "SELECT * FROM role WHERE status='aktif'";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM role WHERE idrole = $id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function insert($nama_role, $status) {
        $sql = "INSERT INTO role (nama_role, status)
                VALUES ('$nama_role', '$status')";
        return $this->conn->query($sql);
    }

    public function update($id, $nama_role, $status) {
        $sql = "UPDATE role 
                SET nama_role='$nama_role', status='$status' 
                WHERE idrole=$id";
        return $this->conn->query($sql);
    }

    public function delete($id) {
        $sql = "UPDATE role SET status='nonaktif' WHERE idrole=$id";
        return $this->conn->query($sql);
    }
}
?>
