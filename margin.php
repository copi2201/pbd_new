<?php
include "inc/db.php";
include "inc/header.php";

// Ambil margin default
$result_margin = $mysqli->query("SELECT fn_get_margin() AS persen");
$default_margin = $result_margin->fetch_assoc()['persen'];

// Ambil daftar barang + margin saran
$barang_list = $mysqli->query("SELECT * FROM v_margin_aktif");
?>

<div class="container mt-4">
    <h3>Margin Barang</h3>
    <p>Persentase Margin Default: <b><?= $default_margin ?>%</b></p>
    <hr>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID Barang</th>
                <th>created_at</th>
                <th>persen</th>
                <th>status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($b = $barang_list->fetch_assoc()): ?>
            <tr>
                <td><?= $b['idmargin_penjualan'] ?></td>
                <td> <?= ($b['created_at']) ?></td>
                <td> <?= ($b['persen']) ?></td>
                <td>
                    <?php if ($b['status'] == 1): ?>
                        <span class="badge bg-success">Aktif</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "inc/footer.php"; ?>
