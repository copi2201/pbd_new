<?php
require_once 'inc/db.php';
require_once 'inc/header.php';
require_once 'inc/User.php';

$userObj = new User();
$res = $userObj->getAll();

// Ambil data role untuk dropdown
$role = $mysqli->query("SELECT * FROM role ORDER BY idrole");
?>

<h2>Data User</h2>
<button class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#mTambah">Tambah User</button>

<table class="table table-bordered table-striped">
<thead>
<tr>
  <th>ID</th>
  <th>Username</th>
  <th>Role</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
  <td><?= $r['iduser'] ?></td>
  <td><?= htmlspecialchars($r['username']) ?></td>
  <td><?= $r['nama_role'] ?></td>
  <td>
    <button class="btn btn-sm btn-primary"
      data-bs-toggle="modal"
      data-bs-target="#mEdit"
      data-id="<?= $r['iduser'] ?>"
      data-username="<?= htmlspecialchars($r['username']) ?>"
      data-idrole="<?= $r['idrole'] ?>">
      Edit
    </button>
    <a href="user_action.php?action=delete&id=<?= $r['iduser'] ?>" onclick="return confirm('Hapus user ini?')" class="btn btn-danger btn-sm">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<!-- ================== MODAL TAMBAH ================== -->
<div class="modal fade" id="mTambah">
<div class="modal-dialog">
<form method="post" action="user_action.php" class="modal-content">
  <input type="hidden" name="action" value="add">
  <div class="modal-header"><h5>Tambah User</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <label>Username</label>
    <input class="form-control" name="username" required>

    <label class="mt-2">Password</label>
    <input class="form-control" type="password" name="password" required>

    <label class="mt-2">Role</label>
    <select class="form-select" name="idrole" required>
      <?php while($rl = $role->fetch_assoc()): ?>
        <option value="<?= $rl['idrole'] ?>"><?= $rl['nama_role'] ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary">Simpan</button>
  </div>
</form>
</div>
</div>

<!-- ================== MODAL EDIT ================== -->
<div class="modal fade" id="mEdit">
<div class="modal-dialog">
<form method="post" action="user_action.php" class="modal-content">
  <input type="hidden" name="action" value="edit">
  <input type="hidden" name="iduser" id="edit_id">

  <div class="modal-header"><h5>Edit User</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <label>Username</label>
    <input class="form-control" name="username" id="edit_username" required>

    <label class="mt-2">Password (isi jika ingin ganti)</label>
    <input class="form-control" type="password" name="password">

    <label class="mt-2">Role</label>
    <select class="form-select" name="idrole" id="edit_role" required>
      <?php
      $role2 = $mysqli->query("SELECT * FROM role ORDER BY idrole");
      while($r2 = $role2->fetch_assoc()): ?>
        <option value="<?= $r2['idrole'] ?>"><?= $r2['nama_role'] ?></option>
      <?php endwhile; ?>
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
  edit_id.value = b.getAttribute("data-id");
  edit_username.value = b.getAttribute("data-username");
  edit_role.value = b.getAttribute("data-idrole");
});
</script>

<?php require_once 'inc/footer.php'; ?>
