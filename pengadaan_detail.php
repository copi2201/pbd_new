<?php
include "inc/db.php";
include "inc/pengadaan.php";
include "inc/header.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$header = getHeaderPengadaan($mysqli, $id);
$details = getDetailPengadaan($mysqli, $id);
?>

<div class="container mt-4">
<h3>Detail Pengadaan ID: <?= $id ?></h3>
<p>Tanggal: <?= $header['created_at'] ?></p>
<p>Vendor: <?= $header['nama_vendor'] ?></p>
<p>User Input: <?= $header['user_input'] ?></p>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Nama Barang</th>
<th>Harga Satuan</th>
<th>Jumlah</th>
<th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php
$no = 1;
$total = 0;
while($d = $details->fetch_assoc()):
    $subtotal = intval($d['harga_satuan']) * intval($d['jumlah']);
    $total += $subtotal;
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama_barang'] ?></td>
<td>Rp <?= number_format($d['harga_satuan']) ?></td>
<td><?= $d['jumlah'] ?></td>
<td>Rp <?= number_format($subtotal) ?></td>
</tr>
<?php endwhile; ?>
<tr>
<td colspan="4" class="text-end"><b>Total Pengadaan:</b></td>
<td><b>Rp <?= number_format($total) ?></b></td>
</tr>
</tbody>
</table>

<a href="pengadaan.php" class="btn btn-secondary">Kembali</a>
</div>
<?php include "inc/footer.php"; ?>
