<?php
// inc/header.php
if (session_status() == PHP_SESSION_NONE) session_start();

// Proteksi: redirect ke login jika belum login
if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>UTS Kasir - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">UTS Kasir</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbars">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbars">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="barang.php">Data Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="satuan.php">Data Satuan</a></li>
        <li class="nav-item"><a class="nav-link" href="vendor.php">Data Vendor</a></li>
        <li class="nav-item"><a class="nav-link" href="user.php">Data User</a></li>
        <li class="nav-item"><a class="nav-link" href="margin.php">Margin</a></li>
        <li class="nav-item"><a class="nav-link" href="pengadaan.php">Pengadaan</a></li>
        <li class="nav-item"><a class="nav-link" href="penerimaan.php">Penerimaan</a></li>
        <li class="nav-item"><a class="nav-link" href="penjualan.php">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="penjualan_list.php">Daftar Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="kartu_stok.php">Kartu Stok</a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
