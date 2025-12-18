<?php
// inc/db.php

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "uts_kasir_db"; 

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("DB Connect error: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
