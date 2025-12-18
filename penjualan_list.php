<?php
require_once 'inc/db.php';
require_once 'inc/header.php';


$sql = "SELECT p.idpenjualan, p.created_at, p.iduser, p.total_nilai, u.username 
        FROM penjualan p 
        LEFT JOIN user u ON p.iduser = u.iduser 
        ORDER BY p.created_at DESC";
$res = $mysqli->query($sql);

?>

<div class="container mt-4">
    <h2>Data Penjualan</h2>

    <div class="mb-3">
        <a href="penjualan.php" class="btn btn-primary">Buat Penjualan Baru</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>User</th>
                <th class="text-end">Total (Rp)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($res && $res->num_rows > 0): ?>
                <?php while($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['idpenjualan'] ?></td>
                        <td><?= isset($r['created_at']) ? $r['created_at'] : '-' ?></td>
                        <td><?= isset($r['username']) ? htmlspecialchars($r['username']) : ($r['iduser'] ?? '-') ?></td>
                        <td class="text-end"><?= isset($r['total_nilai']) ? number_format((float)$r['total_nilai'], 0, ',', '.') : '0' ?></td>
                        <td>
                            <a href="penjualan_nota.php?id=<?= $r['idpenjualan'] ?>" class="btn btn-sm btn-secondary">View</a>
                            <a href="penjualan_action.php?action=delete&id=<?= $r['idpenjualan'] ?>" onclick="return confirm('Hapus penjualan ini?')" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada data penjualan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'inc/footer.php'; ?>
