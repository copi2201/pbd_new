<?php
session_start();
require_once 'inc/db.php';
require_once 'inc/header.php';

// ambil jumlah record untuk tiap kategori
$counts = [];
$tables = [
  'barang' => 'Data Barang',
  'satuan' => 'Data Satuan',
  'vendor' => 'Data Vendor',
  'user' => 'Data User',
  'role' => 'Data Role',
  'penjualan' => 'Data Penjualan',
  'pengadaan' => 'Data Pengadaan',
  'penerimaan' => 'Data Penerimaan',
  'kartu_stok' => 'Kartu Stok'
];
foreach ($tables as $tbl => $label) {
    $res = $mysqli->query("SELECT COUNT(*) AS c FROM $tbl");
    $r = $res->fetch_assoc();
    $counts[$tbl] = $r['c'] ?? 0;
}
?>
<h1 class="mb-4">Dashboard Utama</h1>
<div class="row">
  <?php foreach ($tables as $tbl => $label): ?>
    <div class="col-md-4 mb-3">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><?=htmlspecialchars($label)?></h5>
          <p class="card-text display-6"><?=number_format($counts[$tbl])?></p>
          <a href="<?= $tbl ?>.php" class="btn btn-sm btn-primary">Lihat</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once 'inc/footer.php'; ?>
