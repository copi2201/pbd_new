<?php
require_once 'inc/db.php';
require_once 'inc/header.php';

// --- LOGIKA FILTER VIEW ---
// 1. Tentukan view mana yang akan digunakan berdasarkan parameter URL 'view'
$current_view = isset($_GET['view']) && $_GET['view'] === 'aktif' ? 'aktif' : 'semua';

// 2. Tentukan nama VIEW SQL yang akan di-query
if ($current_view === 'aktif') {
    // Jika 'aktif', gunakan view yang hanya berisi data vendor aktif
    $view_name = 'v_vendor_aktif';
} else {
    // Default (Semua), gunakan view yang menampilkan semua data
    $view_name = 'v_vendor'; 
}

// 3. Ambil data vendor dari sumber yang telah ditentukan
$res = $mysqli->query("SELECT * FROM " . $view_name . " ORDER BY idvendor DESC");
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Data Vendor</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mTambah">
            + Tambah Vendor
        </button>
    </div>
    
    <div class="mb-3">
        <a href="vendor.php?view=semua" class="btn <?= ($current_view == 'semua') ? 'btn-primary' : 'btn-outline-primary' ?>">Semua Vendor</a>
        <a href="vendor.php?view=aktif" class="btn <?= ($current_view == 'aktif') ? 'btn-primary' : 'btn-outline-primary' ?>">Vendor Aktif Saja</a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="80">ID</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                        <th>Status</th>
                        <th width="230">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['idvendor'] ?></td>
                        <td><?= htmlspecialchars($r['nama_vendor']) ?></td>
                        <td><?= $r['jenis_badan_hukum'] ?></td>
                        <td>
                            <?php 
                            // Tentukan status vendor. Jika menggunakan v_vendor_aktif, status pasti 'Aktif'.
                            // Jika menggunakan v_vendor, ambil dari kolom status_vendor.
                            $status_vendor = $r['status_vendor'] ?? 'Aktif'; // Gunakan 'Aktif' sebagai default untuk v_vendor_aktif
                            $is_active = ($status_vendor == 'Aktif');
                            ?>
                            <span class="badge <?= $is_active ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $status_vendor ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#mEdit"
                                data-id="<?= $r['idvendor'] ?>"
                                data-nama="<?= htmlspecialchars($r['nama_vendor']) ?>"
                                data-bh="<?= $r['jenis_badan_hukum']=='Berbadan Hukum' ? '1' : '0' ?>"
                                data-status="<?= $is_active ? '1':'0' ?>"
                            >Edit</button>

                            <?php if($is_active): ?>
                                <a href="vendor_action.php?action=nonaktif&id=<?= $r['idvendor'] ?>"
                                   class="btn btn-sm btn-warning">
                                   Nonaktifkan
                                </a>
                            <?php else: ?>
                                <a href="vendor_action.php?action=aktif&id=<?= $r['idvendor'] ?>"
                                   class="btn btn-sm btn-success">
                                   Aktifkan
                                </a>
                            <?php endif; ?>

                            <a href="vendor_action.php?action=delete&id=<?= $r['idvendor'] ?>"
                               onclick="return confirm('Yakin hapus vendor ini?')"
                               class="btn btn-sm btn-danger">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="mTambah">
  <div class="modal-dialog">
    <form method="post" action="vendor_action.php" class="modal-content">
      <input type="hidden" name="action" value="add">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Tambah Vendor</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <label class="fw-bold">Nama Vendor</label>
        <input class="form-control" name="nama_vendor" required>

        <label class="fw-bold mt-2">Badan Hukum</label>
        <select name="badan_hukum" class="form-select" required>
          <option value="1">Berbadan Hukum</option>
          <option value="0">Tidak Berbadan Hukum</option>
        </select>

        <label class="fw-bold mt-2">Status</label>
        <select name="status" class="form-select" required>
          <option value="1">Aktif</option>
          <option value="0">Nonaktif</option>
        </select>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="mEdit">
  <div class="modal-dialog">
    <form method="post" action="vendor_action.php" class="modal-content">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="idvendor" id="edit_id">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Edit Vendor</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <label class="fw-bold">Nama Vendor</label>
        <input class="form-control" name="nama_vendor" id="edit_nama" required>

        <label class="fw-bold mt-2">Badan Hukum</label>
        <select name="badan_hukum" class="form-select" id="edit_bh">
            <option value="1">Berbadan Hukum</option>
            <option value="0">Tidak Berbadan Hukum</option>
        </select>

        <label class="fw-bold mt-2">Status</label>
        <select name="status" class="form-select" id="edit_status">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
// isi modal edit otomatis
var mEdit = document.getElementById('mEdit');
mEdit.addEventListener('show.bs.modal', function (e) {
  var b = e.relatedTarget;
  document.getElementById('edit_id').value = b.getAttribute('data-id');
  document.getElementById('edit_nama').value = b.getAttribute('data-nama');
  document.getElementById('edit_bh').value = b.getAttribute('data-bh');
  document.getElementById('edit_status').value = b.getAttribute('data-status');
});
</script>

<?php require_once 'inc/footer.php'; ?>