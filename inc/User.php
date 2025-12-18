<?php
require_once 'db.php'; // pastikan $mysqli ada di db.php

class User {
    private $db;

    public function __construct() {
        global $mysqli;
        $this->db = $mysqli;
    }

    public function getAll() {
        // Ambil dari view v_user
        $sql = "SELECT * FROM v_user ORDER BY iduser DESC";
        return $this->db->query($sql);
    }
}
