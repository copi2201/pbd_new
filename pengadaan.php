<?php
include "inc/db.php";
include "inc/pengadaan.php";
include "inc/header.php";

// Ambil semua data pengadaan
$pengadaan = $mysqli->query("SELECT * FROM v_pengadaan ORDER BY idpengadaan DESC");
$vendors = getVendors($mysqli);
$barang = getBarang($mysqli);
?>

<div class="container mt-4">
    <h3>Pengadaan Barang</h3>
    <hr>

    <!-- FORM TAMBAH PENGADAAN -->
    <form action="pengadaan_action.php" method="POST" class="mb-4" id="formPengadaan">
        <input type="hidden" name="action" value="add_pengadaan">

        <div class="row mb-2">
            <div class="col-md-4">
                <label>Vendor</label>
                <select name="vendor_id" class="form-control" required>
                    <option value="">-- Pilih Vendor --</option>
                    <?php while ($v = $vendors->fetch_assoc()): ?>
                        <option value="<?= $v['idvendor'] ?>"><?= $v['nama_vendor'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <h5>Daftar Barang</h5>
        <table class="table table-bordered" id="tabelBarang">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr class="barisBarang">
                    <td>
                        <select name="idbarang[]" class="form-control pilihBarang" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php while ($b = $barang->fetch_assoc()): ?>
                                <option value="<?= $b['idbarang'] ?>" data-harga="<?= $b['harga'] ?>"><?= $b['nama'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                    <td><input type="number" name="harga_satuan[]" class="form-control hargaSatuan" readonly></td>
                    <td><input type="number" name="jumlah[]" class="form-control jumlahBarang" min="1" value="1"></td>
                    <td><input type="text" name="sub_total[]" class="form-control subTotal" readonly></td>
                    <td><button type="button" class="btn btn-danger hapusBaris">Hapus</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-secondary" id="tambahBaris">Tambah Barang</button>
        <br><br>
        <button type="submit" class="btn btn-primary">Simpan Pengadaan</button>
    </form>

    <!-- TABEL DATA PENGADAAN -->
    <h5 class="mt-5">Data Pengadaan</h5>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Vendor</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($p = $pengadaan->fetch_assoc()): ?>
            <tr>
                <td><?= $p['idpengadaan'] ?></td>
                <td><?= $p['created_at'] ?></td>
                <td><?= $p['nama_vendor'] ?></td>
                <td><?= $p['user_input'] ?></td>
                <td>Rp <?= number_format($p['total_nilai']) ?></td>
                <td><?= $p['status'] == 0 ? "Draft" : "Final" ?></td>
                <td>
                    <a class="btn btn-sm btn-info" href="pengadaan_detail.php?id=<?= $p['idpengadaan'] ?>">Detail</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    function updateSubtotal(row) {
        const harga = parseFloat(row.querySelector('.hargaSatuan').value) || 0;
        const jumlah = parseFloat(row.querySelector('.jumlahBarang').value) || 0;
        row.querySelector('.subTotal').value = harga * jumlah;
    }

    // Event pilih barang & jumlah
    document.querySelectorAll('.pilihBarang').forEach(select => {
        select.addEventListener('change', function() {
            const harga = this.options[this.selectedIndex].dataset.harga || 0;
            const row = this.closest('tr');
            row.querySelector('.hargaSatuan').value = harga;
            updateSubtotal(row);
        });
    });

    document.querySelectorAll('.jumlahBarang').forEach(input => {
        input.addEventListener('input', function() {
            updateSubtotal(this.closest('tr'));
        });
    });

    // Tambah baris baru
    document.getElementById('tambahBaris').addEventListener('click', function() {
        const tbody = document.querySelector('#tabelBarang tbody');
        const newRow = tbody.querySelector('.barisBarang').cloneNode(true);
        newRow.querySelectorAll('input').forEach(i => i.value = '');
        newRow.querySelector('select').selectedIndex = 0;
        tbody.appendChild(newRow);

        newRow.querySelector('.pilihBarang').addEventListener('change', function() {
            const harga = this.options[this.selectedIndex].dataset.harga || 0;
            const row = this.closest('tr');
            row.querySelector('.hargaSatuan').value = harga;
            updateSubtotal(row);
        });
        newRow.querySelector('.jumlahBarang').addEventListener('input', function() {
            updateSubtotal(this.closest('tr'));
        });
        newRow.querySelector('.hapusBaris').addEventListener('click', function() {
            this.closest('tr').remove();
        });
    });

    // Hapus baris
    document.querySelectorAll('.hapusBaris').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('tr').remove();
        });
    });
});
</script>

<?php include "inc/footer.php"; ?>
