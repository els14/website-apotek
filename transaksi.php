<?php
require_once 'config/database.php';
require_once 'classes/Faktur.php';

$database = new Database();
$db = $database->getConnection();
$faktur = new Faktur($db);

$no_faktur_otomatis = $faktur->generateNoFaktur();

// Menangkap kata kunci pencarian
$search = $_GET['search'] ?? '';

if (isset($_POST['simpan_transaksi'])) {
    $no_faktur = $_POST['no_faktur'];
    $tgl_faktur = $_POST['tgl_faktur'];
    $due_date = $_POST['due_date'];
    $metode = $_POST['metode_bayar'];
    
    $ppn = !empty($_POST['ppn']) ? $_POST['ppn'] : 0;
    $dp = !empty($_POST['dp']) ? $_POST['dp'] : 0;
    
    $id_customer = $_POST['id_customer'];
    $id_perusahaan = $_POST['id_perusahaan'];
    
    $produk_data = explode('|', $_POST['produk_pilihan']);
    $id_produk = $produk_data[0];
    $harga_satuan = $produk_data[1];
    $qty = $_POST['qty'];

    $sukses = $faktur->createTransaksi($no_faktur, $tgl_faktur, $due_date, $metode, $ppn, $dp, $id_customer, $id_perusahaan, $id_produk, $qty, $harga_satuan);
    
    header("Location: transaksi.php?status=" . ($sukses ? "sukses" : "gagal"));
    exit();
}

include 'layouts/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include 'layouts/sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold text-dark">Daftar Transaksi Faktur Penjualan</h3>
                <button class="btn btn-success btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTransaksi">+ Tambah Transaksi Faktur</button>
            </div>
            <hr>

            <div class="row mb-4">
                <div class="col-md-5">
                    <form method="GET" action="transaksi.php" class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Cari..." value="<?= htmlspecialchars($search); ?>">
                        <button class="btn btn-secondary px-3" type="submit">Cari</button>
                        <?php if(!empty($search)): ?>
                            <a href="transaksi.php" class="btn btn-outline-secondary d-flex align-items-center">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <?php
            // Eksekusi Query dengan Filter Pencarian jika diisi
            if (!empty($search)) {
                $queryStr = "SELECT f.*, c.nama_customer, p.nama_perusahaan 
                             FROM faktur f
                             JOIN customer c ON f.id_customer = c.id_customer
                             JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                             WHERE f.no_faktur LIKE :search 
                                OR c.nama_customer LIKE :search 
                                OR p.nama_perusahaan LIKE :search
                             ORDER BY f.no_faktur DESC";
                $stmt = $db->prepare($queryStr);
                $stmt->execute([':search' => "%$search%"]);
            } else {
                $stmt = $faktur->readAllTransaksi();
            }

            if($stmt->rowCount() > 0):
                while ($trx = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <div class="card mb-4 border-light-subtle shadow-sm bg-white rounded-3">
                <div class="card-header bg-light d-flex justify-content-between py-3 border-bottom-0">
                    <div><span class="text-muted">No. Faktur:</span> <strong class="text-dark font-monospace"><?=$trx['no_faktur'];?></strong></div>
                    <div><span class="text-muted">Tanggal:</span> <strong class="text-dark"><?=date('d/m/Y', strtotime($trx['tgl_faktur']));?></strong></div>
                </div>
                <div class="card-body text-dark p-4 pt-2">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block uppercase mb-1">Penerbit / Perusahaan Mitra</small>
                            <span class="fw-bold text-dark"><?=$trx['nama_perusahaan'];?></span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted d-block uppercase mb-1">Nama Pelanggan (Customer)</small>
                            <span class="fw-bold text-dark"><?=$trx['nama_customer'];?></span>
                            <div class="mt-1"><span class="badge bg-light text-dark border px-2">Metode: <?=$trx['metode_bayar'];?></span></div>
                        </div>
                    </div>
                    
                    <table class="table table-sm table-bordered align-middle" style="font-size: 13px;">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th>Nama Barang / Produk</th>
                                <th class="text-center" width="80">Qty</th>
                                <th class="text-end" width="180">Harga Satuan</th>
                                <th class="text-end" width="180">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $details = $faktur->getDetailFaktur($trx['no_faktur']);
                            $total_kotor = 0;
                            foreach($details as $item): 
                                $sub = $item['qty'] * $item['price'];
                                $total_kotor += $sub;
                            ?>
                            <tr>
                                <td><?=$item['nama_produk'];?> <small class="text-muted">({$item['jenis']})</small></td>
                                <td class="text-center"><?=$item['qty'];?></td>
                                <td class="text-end">Rp <?=number_format($item['price'], 0, ',', '.');?></td>
                                <td class="text-end">Rp <?=number_format($sub, 0, ',', '.');?></td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <tr>
                                <td colspan="3" class="text-end text-muted">Subtotal Penjualan:</td>
                                <td class="text-end text-muted">Rp <?=number_format($total_kotor, 0, ',', '.');?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-muted">(+) PPN (11%):</td>
                                <td class="text-end text-muted">Rp <?=number_format($trx['ppn'], 0, ',', '.');?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-muted">(-) Uang Muka (DP):</td>
                                <td class="text-end text-muted">Rp <?=number_format($trx['dp'], 0, ',', '.');?></td>
                            </tr>
                            <tr class="fw-bold table-light">
                                <td colspan="3" class="text-end text-dark">Grand Total Akhir:</td>
                                <td class="text-end text-dark fs-6">Rp <?=number_format($trx['grand_total'], 0, ',', '.');?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php 
                endwhile; 
            else:
                echo "<div class='alert alert-light text-center border p-5 text-muted'>Data transaksi penjualan tidak ditemukan.</div>";
            endif;
            ?>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTransaksi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="transaksi.php" method="POST" class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold">Form Input Faktur Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="small fw-bold text-secondary">No. Faktur (Otomatis)</label>
                <input type="text" name="no_faktur" class="form-control form-control-sm bg-light text-secondary font-monospace fw-bold" value="<?=$no_faktur_otomatis;?>" readonly required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="small fw-bold text-secondary">Tanggal Faktur</label>
                <input type="date" name="tgl_faktur" class="form-control form-control-sm" value="<?=date('Y-m-d');?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">Jatuh Tempo</label>
                <input type="date" name="due_date" class="form-control form-control-sm" value="<?=date('Y-m-d', strtotime('+7 days'));?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">Metode Pembayaran</label>
                <select name="metode_bayar" class="form-select form-select-sm">
                    <option value="TUNAI">TUNAI</option>
                    <option value="KREDIT">KREDIT</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">PPN Otomatis (11%)</label>
                <input type="number" name="ppn" id="input_ppn" class="form-control form-control-sm bg-light text-dark fw-bold" value="0" readonly required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">Down Payment / DP (Rp)</label>
                <input type="number" name="dp" id="input_dp" class="form-control form-control-sm" value="0" min="0">
            </div>
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">Pilih Perusahaan Mitra (FK)</label>
                <select name="id_perusahaan" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Perusahaan --</option>
                    <?php 
                    $listPerusahaan = $faktur->getOpsiPerusahaan();
                    foreach($listPerusahaan as $p): echo "<option value='{$p['id_perusahaan']}'>{$p['nama_perusahaan']}</option>"; endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">Pilih Customer Pembeli (FK)</label>
                <select name="id_customer" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Customer --</option>
                    <?php 
                    $listCustomer = $faktur->getOpsiCustomer();
                    foreach($listCustomer as $c): echo "<option value='{$c['id_customer']}'>{$c['nama_customer']}</option>"; endforeach;
                    ?>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="small fw-bold text-secondary">Pilih Produk Obat (FK)</label>
                <select name="produk_pilihan" id="input_produk" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Produk Terdaftar --</option>
                    <?php 
                    $listProduk = $faktur->getOpsiProduk();
                    foreach($listProduk as $pr): echo "<option value='{$pr['id_produk']}|{$pr['price']}'>{$pr['nama_produk']} - (Rp ".number_format($pr['price'],0,',','.').")</option>"; endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="small fw-bold text-secondary">Jumlah Beli (Qty)</label>
                <input type="number" name="qty" id="input_qty" class="form-control form-control-sm" min="1" value="1" required>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <div class="alert alert-light py-2 m-0 border text-end rounded-3">
                    <span style="font-size: 13px;">Estimasi Grand Total: <strong class="text-dark" id="label_grand_total">Rp 0</strong></span>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="simpan_transaksi" class="btn btn-dark btn-sm px-4">Simpan Faktur</button>
      </div>
    </form>
  </div>
</div>

<script>
const inputProduk = document.getElementById('input_produk');
const inputQty = document.getElementById('input_qty');
const inputPpn = document.getElementById('input_ppn');
const inputDp = document.getElementById('input_dp');
const labelGrandTotal = document.getElementById('label_grand_total');

function hitungOtomatis() {
    const produkVal = inputProduk.value;
    if (!produkVal) {
        inputPpn.value = 0;
        labelGrandTotal.innerText = "Rp 0";
        return;
    }
    const hargaSatuan = parseFloat(produkVal.split('|')[1]);
    const qty = parseInt(inputQty.value) || 0;
    const dp = parseFloat(inputDp.value) || 0;

    const subtotal = hargaSatuan * qty;
    const ppn = Math.round(subtotal * 0.11);
    const grandTotal = (subtotal + ppn) - dp;

    inputPpn.value = ppn;
    labelGrandTotal.innerText = "Rp " + grandTotal.toLocaleString('id-ID');
}

inputProduk.addEventListener('change', hitungOtomatis);
inputQty.addEventListener('input', hitungOtomatis);
inputDp.addEventListener('input', hitungOtomatis);
</script>
<?php include 'layouts/footer.php'; ?>