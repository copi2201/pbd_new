<?php
require_once 'inc/db.php';
require_once 'inc/header.php';

// --- LOGIKA FILTER VIEW ---
// 1. Tentukan view mana yang akan digunakan berdasarkan parameter URL 'view'
$current_view = isset($_GET['view']) && $_GET['view'] === 'aktif' ? 'aktif' : 'semua';

// 2. Tentukan nama VIEW SQL yang akan di-query
if ($current_view === 'aktif') {
    // Jika 'aktif', gunakan view yang hanya berisi data aktif
    $view_name = 'v_satuan_aktif';
} else {
    // Default (Semua), gunakan tabel asli/view yang menampilkan semua data
    // Karena kita tidak punya v_satuan_semua, kita pakai tabel satuan langsung
    $view_name = 'satuan'; 
}

// 3. Ambil data satuan dari sumber yang telah ditentukan
$res = $mysqli->query("SELECT * FROM " . $view_name . " ORDER BY idsatuan DESC");
?>

<h2>Data Satuan</h2>
<a class="btn btn-success mb-2" href="#" data-bs-toggle="modal" data-bs-target="#mTambah">Tambah</a>

<div class="mb-3">
    <a href="satuan.php?view=semua" class="btn <?= ($current_view == 'semua') ? 'btn-primary' : 'btn-outline-primary' ?>">Semua Satuan</a>
    <a href="satuan.php?view=aktif" class="btn <?= ($current_view == 'aktif') ? 'btn-primary' : 'btn-outline-primary' ?>">Satuan Aktif Saja</a>
</div>
<table class="table">
<thead>
<tr><th>ID</th><th>Nama</th><th>Status</th><th>Aksi</th></tr>
</thead>
<tbody>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
    <td><?= $r['idsatuan'] ?></td>
    <td><?= htmlspecialchars($r['nama_satuan']) ?></td>
    
    <?php 
    // Logika Status: Jika menggunakan v_satuan_aktif, status pasti 1. Jika menggunakan tabel 'satuan', ambil statusnya.
    $status = $r['status'] ?? 1; // Default status 1 jika kolom tidak ditemukan (aman jika pakai v_satuan_aktif)
    $is_active = ($status == 1);
    ?>

    <td><?= $is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
    <td>
        <button class="btn btn-sm btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#mEdit"
            data-id="<?= $r['idsatuan'] ?>"
            data-nama="<?= htmlspecialchars($r['nama_satuan']) ?>"
            data-status="<?= $status ?>"> Edit
        </button>

        <?php if($is_active): ?>
            <a href="satuan_action.php?action=nonaktif&id=<?= $r['idsatuan'] ?>" class="btn btn-sm btn-warning">Nonaktifkan</a>
        <?php else: ?>
            <a href="satuan_action.php?action=aktif&id=<?= $r['idsatuan'] ?>" class="btn btn-sm btn-success">Aktifkan</a>
        <?php endif; ?>

        <a onclick="return confirm('Yakin hapus?')" href="satuan_action.php?action=delete&id=<?= $r['idsatuan'] ?>" class="btn btn-sm btn-danger">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<div class="modal fade" id="mTambah">
    <div class="modal-dialog">
        <form method="post" action="satuan_action.php" class="modal-content">
            <input type="hidden" name="action" value="add">
            <div class="modal-header">
                <h5>Tambah Satuan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input name="nama_satuan" class="form-control" required placeholder="Nama satuan">
                <div class="form-check mt-2">
                    <input type="checkbox" checked name="status" value="1" class="form-check-input" id="st">
                    <label class="form-check-label" for="st">Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="mEdit">
    <div class="modal-dialog">
        <form method="post" action="satuan_action.php" class="modal-content">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="idsatuan" id="edit_id">
            <div class="modal-header">
                <h5>Edit Satuan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input name="nama_satuan" id="edit_nama" class="form-control" required>
                <div class="form-check mt-2">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="edit_st">
                    <label class="form-check-label" for="edit_st">Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
// isi modal edit dari tombol
var mEdit = document.getElementById('mEdit');
mEdit.addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget;
    document.getElementById('edit_id').value = b.getAttribute('data-id');
    document.getElementById('edit_nama').value = b.getAttribute('data-nama');
    document.getElementById('edit_st').checked = b.getAttribute('data-status') == "1";
});
</script>

<?php require_once 'inc/footer.php'; ?>