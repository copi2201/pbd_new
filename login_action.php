<?php
session_start();
require_once 'inc/db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: login.php?error=empty");
    exit;
}

// Query user berdasarkan username
$stmt = $mysqli->prepare("SELECT iduser, username, password FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$authenticated = false;
$upgradeHash = false;

if ($user) {
    $dbpass = $user['password'];

    // 1) cek password modern (password_hash)
    if (password_verify($password, $dbpass)) {
        $authenticated = true;
    } else {
        // 2) fallback: DB mungkin menyimpan password plaintext atau MD5/SHA1
        if ($password === $dbpass) {
            $authenticated = true;
            $upgradeHash = true;
        } elseif (md5($password) === $dbpass) {
            $authenticated = true;
            $upgradeHash = true;
        } elseif (sha1($password) === $dbpass) {
            $authenticated = true;
            $upgradeHash = true;
        }
    }

    if ($authenticated && $upgradeHash) {
        // Upgrade password ke format hash yang lebih aman
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $up = $mysqli->prepare("UPDATE user SET password = ? WHERE iduser = ?");
        if ($up) {
            $up->bind_param('si', $newHash, $user['iduser']);
            $up->execute();
            $up->close();
        }
    }
}

if ($authenticated) {
    // Login berhasil
    $_SESSION['iduser'] = $user['iduser'];
    $_SESSION['username'] = $user['username'];
    header("Location: index.php");
    exit;
} else {
    // Login gagal
    header("Location: login.php?error=invalid");
    exit;
}
