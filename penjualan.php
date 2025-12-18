<?php
require_once 'inc/db.php';
require_once 'inc/header.php'; 

// Asumsi ID user diambil dari sesi
$iduser = 1; 

// --- 1. Ambil Barang yang Aktif beserta Harga Jual & Stok Terakhir ---
// Menggunakan Function SQL fn_harga_jual dan fn_stok_terakhir
$stmt = $mysqli->prepare("
    SELECT 
        b.idbarang, 
        b.nama, 
        fn_stok_terakhir(b.idbarang) AS stok_saat_ini, 
        fn_harga_jual(b.idbarang) AS harga_jual
    FROM barang b
    WHERE b.status = 1 AND fn_stok_terakhir(b.idbarang) > 0
    ORDER BY b.nama
");
$stmt->execute();
$barangRes = $stmt->get_result();
$barangList = [];
while($b = $barangRes->fetch_assoc()){
    $barangList[] = $b;
}
$stmt->close();
?>

<div class="container mt-4">
    <h2>Input Transaksi Penjualan Baru</h2>

    <form action="penjualan_action.php" method="POST" id="formPenjualan">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="iduser" value="<?= $iduser ?>">
        <input type="hidden" name="total_bayar" id="inputTotalBayar" value="0">

        <div class="card p-3 mb-4">
            <h4>Pilih Barang</h4>
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Barang</label>
                    <select id="selectBarang" class="form-select">
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach($barangList as $b): ?>
                            <option 
                                value="<?= $b['idbarang'] ?>" 
                                data-harga="<?= round($b['harga_jual']) ?>"
                                data-stok="<?= $b['stok_saat_ini'] ?>"
                            >
                                <?= htmlspecialchars($b['nama']) ?> (Stok: <?= $b['stok_saat_ini'] ?> | Harga: Rp <?= number_format(round($b['harga_jual'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kuantitas</label>
                    <input type="number" id="inputKuantitas" class="form-control" value="1" min="1" disabled>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" class="btn btn-primary w-100" id="btnTambahItem" disabled>
                        Tambah Item
                    </button>
                </div>
            </div>
        </div>

        <div class="card p-3 shadow-sm">
            <h4>Detail Penjualan</h4>
            <table class="table table-bordered" id="tabelDetail">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga Jual</th>
                        <th>Kuantitas</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">TOTAL KESELURUHAN (Subtotal Sebelum PPN)</th>
                        <th id="totalKeseluruhan">Rp 0</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success btn-lg" id="btnBayar" disabled>Proses Pembayaran</button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectBarang = document.getElementById('selectBarang');
        const inputKuantitas = document.getElementById('inputKuantitas');
        const btnTambahItem = document.getElementById('btnTambahItem');
        const tabelDetailBody = document.querySelector('#tabelDetail tbody');
        const totalKeseluruhanDisplay = document.getElementById('totalKeseluruhan');
        const inputTotalBayar = document.getElementById('inputTotalBayar');
        const btnBayar = document.getElementById('btnBayar');

        let itemsInTransaction = {}; // Menyimpan item yang sudah dipilih {idbarang: {qty: X, stokAwal: Y, harga: Z}}
        
        // --- 1. Event Listener untuk Pemilihan Barang ---
        selectBarang.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const idbarang = selectedOption.value;

            if (idbarang) {
                const stokAwal = parseInt(selectedOption.dataset.stok) || 0;
                const currentQuantityInTable = itemsInTransaction[idbarang] ? itemsInTransaction[idbarang].qty : 0;
                const maxStokTersedia = stokAwal - currentQuantityInTable;

                inputKuantitas.disabled = false;
                inputKuantitas.value = 1;
                inputKuantitas.setAttribute('max', maxStokTersedia);
                btnTambahItem.disabled = maxStokTersedia <= 0;
            } else {
                inputKuantitas.disabled = true;
                btnTambahItem.disabled = true;
            }
        });
        
        // --- 2. Event Listener untuk Menambah Item ---
        btnTambahItem.addEventListener('click', function() {
            const selectedOption = selectBarang.options[selectBarang.selectedIndex];
            const idbarang = selectedOption.value;
            const namaBarang = selectedOption.textContent.split(' (Stok:')[0];
            const harga = parseInt(selectedOption.dataset.harga);
            const stokAwal = parseInt(selectedOption.dataset.stok);
            let kuantitasTambahan = parseInt(inputKuantitas.value);

            if (!idbarang || kuantitasTambahan <= 0) {
                alert('Pilihan barang atau kuantitas tidak valid.');
                return;
            }

            let newQty, newSubtotal;
            
            if (itemsInTransaction[idbarang]) {
                // UPDATE ITEM YANG SUDAH ADA
                const currentQty = itemsInTransaction[idbarang].qty;
                const maxStokTersedia = stokAwal - currentQty;

                if (kuantitasTambahan > maxStokTersedia) {
                    kuantitasTambahan = maxStokTersedia;
                    alert(`Stok hanya tersedia ${maxStokTersedia} lagi.`);
                }
                
                if (kuantitasTambahan <= 0) return;

                newQty = currentQty + kuantitasTambahan;
                newSubtotal = newQty * harga;
                
                // Update tampilan & data
                const existingRow = document.getElementById('row-' + idbarang);
                existingRow.querySelector('.item-qty').textContent = newQty;
                existingRow.querySelector('.item-subtotal').textContent = `Rp ${newSubtotal.toLocaleString('id-ID')}`;
                existingRow.querySelector('input[name^="kuantitas"]').value = newQty;
                existingRow.querySelector('input[name^="subtotal"]').value = newSubtotal;
                
                itemsInTransaction[idbarang].qty = newQty;

            } else {
                // TAMBAH BARIS BARU
                newQty = kuantitasTambahan;
                newSubtotal = newQty * harga;
                
                const newRow = `
                    <tr id="row-${idbarang}">
                        <td>${namaBarang}</td>
                        <td>Rp ${harga.toLocaleString('id-ID')}
                            <input type="hidden" name="idbarang[]" value="${idbarang}">
                            </td>
                        <td class="item-qty">${newQty}
                            <input type="hidden" name="kuantitas[]" value="${newQty}">
                        </td>
                        <td class="item-subtotal">Rp ${newSubtotal.toLocaleString('id-ID')}
                            <input type="hidden" name="subtotal[]" value="${newSubtotal}">
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger btn-remove" data-id="${idbarang}">Hapus</button>
                        </td>
                    </tr>
                `;
                tabelDetailBody.insertAdjacentHTML('beforeend', newRow);
                
                itemsInTransaction[idbarang] = {
                    qty: newQty, 
                    stokAwal: stokAwal,
                    harga: harga
                };
            }

            updateTotal();
            // Reset input
            selectBarang.value = '';
            inputKuantitas.value = 1;
            inputKuantitas.disabled = true;
            btnTambahItem.disabled = true;
        });

        // --- 3. Event Listener untuk Hapus Item ---
        tabelDetailBody.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-remove')) {
                const idbarang = e.target.dataset.id;
                document.getElementById('row-' + idbarang).remove();
                delete itemsInTransaction[idbarang];
                updateTotal();
            }
        });

        // --- 4. Fungsi Hitung Ulang Total ---
        function updateTotal() {
            let totalItems = 0;
            const subtotalInputs = document.querySelectorAll('input[name^="subtotal"]');
            
            subtotalInputs.forEach(input => {
                totalItems += parseInt(input.value);
            });
            
            totalKeseluruhanDisplay.textContent = `Rp ${totalItems.toLocaleString('id-ID')}`;
            inputTotalBayar.value = totalItems;
            
            btnBayar.disabled = totalItems <= 0;
        }
    });
</script>

<?php require_once 'inc/footer.php'; ?>