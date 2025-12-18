<?php
include "inc/db.php";
include "inc/penerimaan.php";
include "inc/header.php";

$pengadaan_list = getPengadaanPending($mysqli);
$penerimaan_list = getPenerimaan($mysqli);
?>

<div class="container mt-4">
    <h3>Penerimaan Barang</h3>
    <hr>

    <!-- FORM TAMBAH PENERIMAAN -->
    <form action="penerimaan_action.php" method="POST">
        <input type="hidden" name="action" value="add_penerimaan">

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Pilih Pengadaan</label>
                <select name="idpengadaan" class="form-control" required>
                    <option value="">-- Pilih Pengadaan --</option>
                    <?php while ($pg = $pengadaan_list->fetch_assoc()): ?>
                        <option value="<?= $pg['idpengadaan'] ?>">
                            ID <?= $pg['idpengadaan'] ?> - <?= $pg['nama_vendor'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label>User</label>
                <input type="text" class="form-control" value="superadmin" readonly>
            </div>
        </div>

        <button class="btn btn-primary">Proses Penerimaan</button>
    </form>

    <!-- TABEL DATA PENERIMAAN -->
    <h5 class="mt-4">Data Penerimaan</h5>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Pengadaan</th>
                <th>Vendor</th>
                <th>User</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($p = $penerimaan_list->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['idpenerimaan'] ?></td>
                    <td><?= $p['idpengadaan'] ?></td>
                    <td><?= $p['nama_vendor'] ?></td>
                    <td><?= $p['user_input'] ?></td>
                    <td><?= $p['created_at'] ?></td>
                    <td><?= $p['status']=='0'?"Draft":"Final" ?></td>
                    <td>
                        <a class="btn btn-sm btn-info" href="penerimaan_detail.php?id=<?= $p['idpenerimaan'] ?>">Detail</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "inc/footer.php"; ?>
