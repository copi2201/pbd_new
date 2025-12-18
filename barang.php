<?php
require_once 'inc/db.php';
require_once 'inc/header.php';

// =========================================================
// LOGIKA PENENTUAN MODE & PENGAMBILAN DATA
// =========================================================

// Tentukan apakah kita di Mode Edit (barang.php?id=...)
$is_edit_mode = isset($_GET['id']) && is_numeric($_GET['id']);
$id_to_edit = $is_edit_mode ? (int)$_GET['id'] : null;
$barang = null;
$res = null;

if ($is_edit_mode) {
    // MODE EDIT: Ambil data barang spesifik
    $stmt = $mysqli->prepare("SELECT * FROM barang WHERE idbarang = ?");
    $stmt->bind_param("i", $id_to_edit);
    $stmt->execute();
    $barang = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$barang) {
        header("Location: barang.php");
        exit;
    }
} else {
    // MODE DAFTAR: Ambil data untuk tabel dengan filter View
    $current_view = isset($_GET['view']) && $_GET['view'] === 'aktif' ? 'aktif' : 'semua';
    $view_name = ($current_view === 'aktif') ? 'v_barang_aktif' : 'v_barang';
    $res = $mysqli->query("SELECT * FROM " . $view_name . " ORDER BY idbarang DESC");
}

// Ambil daftar satuan (dibutuhkan di mode Daftar/Modal Tambah dan mode Edit)
$satuanRes = $mysqli->query("SELECT * FROM satuan WHERE status=1 ORDER BY nama_satuan");
$satuanList = [];
while($s = $satuanRes->fetch_assoc()){
    $satuanList[] = $s;
}

// =========================================================
// HTML OUTPUT
// =========================================================
?>

<div class="container mt-4">
    <?php if ($is_edit_mode): ?>
        
        <h2>Edit Barang: <?= htmlspecialchars($barang['nama']) ?></h2>

        <form action="barang_action.php" method="post" class="card p-4 shadow-sm">
            <input type="hidden" name="action" value="edit"> 
            <input type="hidden" name="id" value="<?= $barang['idbarang'] ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Jenis</label>
                <select name="jenis" class="form-control" required>
                    <option value="A" <?= $barang['jenis'] == 'A' ? 'selected' : '' ?>>ATK</option>
                    <option value="B" <?= $barang['jenis'] == 'B' ? 'selected' : '' ?>>Kebutuhan Pokok</option>
                    <option value="C" <?= $barang['jenis'] == 'C' ? 'selected' : '' ?>>Lainnya</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Barang</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($barang['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Satuan</label>
                <select name="idsatuan" class="form-control" required>
                    <option value="">-- Pilih Satuan --</option>
                    <?php foreach($satuanList as $s): ?>
                        <option value="<?= $s['idsatuan'] ?>" <?= $barang['idsatuan'] == $s['idsatuan'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['nama_satuan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Harga Beli Dasar</label>
                <input type="number" name="harga" class="form-control" value="<?= $barang['harga'] ?>" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="status" value="1" class="form-check-input" id="statusCheck" <?= $barang['status'] == 1 ? 'checked' : '' ?>>
                <label class="form-check-label" for="statusCheck">Aktif</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="barang.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    <?php else: ?>

        <h2>Data Barang</h2>
        <button class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Barang</button>

        <div class="mb-3">
            <a href="barang.php?view=semua" class="btn <?= ($current_view == 'semua') ? 'btn-primary' : 'btn-outline-primary' ?>">Semua Barang</a>
            <a href="barang.php?view=aktif" class="btn <?= ($current_view == 'aktif') ? 'btn-primary' : 'btn-outline-primary' ?>">Barang Aktif Saja</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['idbarang'] ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        
                        <td>
                            <?php 
                            $jenis = $row['jenis'] ?? ''; 
                            echo ($jenis=='A') ? 'ATK' : (($jenis=='B') ? 'Kebutuhan Pokok' : 'Lainnya');
                            ?>
                        </td>
                        
                        <td><?= htmlspecialchars($row['nama_satuan']) ?></td>
                        
                        <td>
                            <?php 
                            echo number_format($row['harga'] ?? 0); 
                            ?>
                        </td>
                        
                        <?php 
                        $status_val = $row['status'] ?? ($current_view == 'aktif' ? 1 : 0);
                        $is_active = ($status_val == 1);
                        ?>

                        <td>
                            <?= $is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?>
                        </td>
                        
                        <td>
                            <a href="barang.php?id=<?= $row['idbarang'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            
                            <?php if($is_active): ?>
                                <a href="barang_action.php?action=nonaktif&id=<?= $row['idbarang'] ?>&view=<?= $current_view ?>" class="btn btn-sm btn-warning" onclick="return confirm('Nonaktifkan barang ini?')">Nonaktifkan</a>
                            <?php else: ?>
                                <a href="barang_action.php?action=aktif&id=<?= $row['idbarang'] ?>&view=<?= $current_view ?>" class="btn btn-sm btn-success" onclick="return confirm('Aktifkan barang ini?')">Aktifkan</a>
                            <?php endif; ?>

                            <a href="barang_action.php?action=delete&id=<?= $row['idbarang'] ?>&view=<?= $current_view ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="modal fade" id="modalTambah">
            <div class="modal-dialog">
                <form action="barang_action.php" method="post" class="modal-content">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Jenis</label>
                            <select name="jenis" class="form-control" required>
                                <option value="A">ATK</option>
                                <option value="B">Kebutuhan Pokok</option>
                                <option value="C">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Nama Barang</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Satuan</label>
                            <select name="idsatuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                <?php foreach($satuanList as $s): ?>
                                    <option value="<?= $s['idsatuan'] ?>"><?= htmlspecialchars($s['nama_satuan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" value="0">
                        </div>

                        <div class="form-check">
                            <input type="checkbox" name="status" value="1" class="form-check-input" id="statusCheck" checked>
                            <label class="form-check-label" for="statusCheck">Aktif</label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Batal</button>
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php require_once 'inc/footer.php'; ?>