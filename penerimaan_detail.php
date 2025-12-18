<?php
include "inc/db.php";
include "inc/penerimaan.php";
include "inc/header.php";

// Ambil ID penerimaan dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil header dan detail penerimaan
$header = getHeaderPenerimaan($mysqli, $id);
$details = getDetailPenerimaan($mysqli, $id);
?>

<div class="container mt-4">
    <h3>Detail Penerimaan ID: <?= $id ?></h3>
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
            $subtotal = intval($d['harga_satuan_terima']) * intval($d['jumlah_terima']);
            $total += $subtotal;
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['nama_barang']) ?></td>
                <td>Rp <?= number_format($d['harga_satuan_terima']) ?></td>
                <td><?= $d['jumlah_terima'] ?></td>
                <td>Rp <?= number_format($subtotal) ?></td>
            </tr>
        <?php endwhile; ?>
            <tr>
                <td colspan="4" class="text-end"><b>Total Penerimaan:</b></td>
                <td><b>Rp <?= number_format($total) ?></b></td>
            </tr>
        </tbody>
    </table>

    <a href="penerimaan.php" class="btn btn-secondary">Kembali</a>
</div>

<?php include "inc/footer.php"; ?>
