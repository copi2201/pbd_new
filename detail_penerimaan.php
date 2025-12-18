<?php
require_once 'inc/db.php';
require_once 'inc/header.php';
require_once 'inc/Penerimaan.php';

$id = $_GET['id'] ?? 0;
$penObj = new Penerimaan();
$details = $penObj->getDetail($id);
?>

<h2>Detail Penerimaan ID <?= $id ?></h2>
<table class="table table-bordered table-striped">
<thead>
<tr>
  <th>Barang</th>
  <th>Jumlah</th>
  <th>Harga Satuan</th>
  <th>Sub Total</th>
</tr>
</thead>
<tbody>
<?php while($d = $details->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($d['nama_barang']) ?></td>
  <td><?= $d['jumlah_terima'] ?></td>
  <td><?= $d['harga_satuan_terima'] ?></td>
  <td><?= $d['sub_total_terima'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<a href="penerimaan.php" class="btn btn-secondary">Kembali</a>
<?php require_once 'inc/footer.php'; ?>
