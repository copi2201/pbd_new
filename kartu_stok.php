<?php
require_once 'inc/db.php';
require_once 'inc/header.php'; // Asumsi header Bootstrap

// --- 1. Ambil Daftar Barang Aktif untuk Dropdown ---
$barangRes = $mysqli->query("SELECT idbarang, nama FROM barang WHERE status = 1 ORDER BY nama");
$barangList = [];
while($b = $barangRes->fetch_assoc()){
    $barangList[] = $b;
}

// --- 2. Logika Pengambilan Data Kartu Stok ---
$kartuStokData = [];

// Ambil seluruh data kartu stok dari view, diurutkan per barang lalu kronologis
$resAll = $mysqli->query("SELECT * FROM kartu_stok ORDER BY idkartu_stok ASC");
if ($resAll) {
    $allRows = $resAll->fetch_all(MYSQLI_ASSOC);
} else {
    $allRows = [];
}

// Map idbarang -> nama dari daftar barang
$barangMap = [];
foreach ($barangList as $b) {
    $barangMap[$b['idbarang']] = $b['nama'];
}

// Kelompokkan per idbarang
$grouped = [];
foreach ($allRows as $r) {
    $grouped[$r['idbarang']][] = $r;
}
?>

<div class="container mt-4">
    <h2>Kartu Stok Barang</h2>

    <!-- Tabel flat: semua entri kartu_stok -->
    <?php if (!empty($allRows)): ?>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Tabel Kartu Stok (Semua Entri)</h5>
            <div class="table-responsive">
            <table class="table table-sm table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th class="text-end">Masuk</th>
                        <th class="text-end">Keluar</th>
                        <th class="text-end">Stok</th>
                        <th>ID Transaksi</th>
                        <th>ID Barang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allRows as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['idkartu_stok']) ?></td>
                            <td><?= isset($r['created_at']) ? date('d/m/Y H:i', strtotime($r['created_at'])) : '-' ?></td>
                            <td>
                                <?php $j = htmlspecialchars($r['jenis_transaksi']); ?>
                                <span class="badge <?= stripos($j, 'J') !== false ? 'bg-success' : (stripos($j, 'P') !== false ? 'bg-primary' : 'bg-secondary') ?>"><?= $j ?></span>
                            </td>
                            <td class="text-end text-success"><?= $r['masuk'] ? number_format($r['masuk']) : '-' ?></td>
                            <td class="text-end text-danger"><?= $r['keluar'] ? number_format($r['keluar']) : '-' ?></td>
                            <td class="text-end"><?= isset($r['stock']) ? number_format($r['stock']) : (isset($r['stock']) ? number_format($r['stok_akhir']) : '-') ?></td>
                            <td><?= htmlspecialchars($r['idtransaksi']) ?></td>
                            <td><?= htmlspecialchars($r['idbarang']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php require_once 'inc/footer.php'; ?>