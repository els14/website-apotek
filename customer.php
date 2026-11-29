<?php 
require_once 'config/database.php';
require_once 'classes/Customer.php';
require_once 'classes/Perusahaan.php';

$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);
$perusahaan = new Perusahaan($db);

// Menangkap kata kunci pencarian jika ada
$search = $_GET['search'] ?? '';

if(isset($_POST['submit'])) {
    if(!empty($_POST['id_customer'])) {
        $customer->update($_POST['id_customer'], $_POST['nama_customer'], $_POST['id_perusahaan'], $_POST['alamat']);
    } else {
        $customer->create($_POST['nama_customer'], $_POST['id_perusahaan'], $_POST['alamat']);
    }
    header("Location: customer.php"); exit();
}

if(isset($_GET['delete'])) {
    $customer->delete($_GET['delete']);
    header("Location: customer.php"); exit();
}

include 'layouts/header.php';
?>

<style>
    body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; }
    .content-area { padding: 30px !important; }
    .header-section { margin-bottom: 25px; border-bottom: 2px solid #f8f9fa; padding-bottom: 15px; }
    .header-section h3 { font-weight: 700; font-size: 24px; color: #333; margin: 0; }
    .table-container { background: #fff; border: 1px solid #eaeaea; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02); }
    .table-modern { font-size: 14px; margin-bottom: 0 !important; }
    .table-modern thead th { background-color: #fcfcfc; border-bottom: 2px solid #eaeaea !important; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; color: #888; padding: 15px !important; }
    .table-modern tbody td { padding: 12px 15px !important; color: #555; border-bottom: 1px solid #f1f1f1; }
    .btn-action-container { display: flex; gap: 5px; }
    .btn-action { font-size: 12px; font-weight: 600; padding: 5px 12px !important; border-radius: 8px; }
</style>

<div class="container-fluid">
    <div class="row">
        <?php include 'layouts/sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 content-area">
            
            <div class="header-section d-flex justify-content-between align-items-center">
                <h3>Kelola Data Customer</h3>
                <button class="btn btn-primary btn-sm px-3" onclick="openModalTambah()" data-bs-toggle="modal" data-bs-target="#modalCustomer">
                    + Tambah Customer
                </button>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <form method="GET" action="customer.php" class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Cari..." value="<?= htmlspecialchars($search); ?>">
                        <button class="btn btn-secondary px-3" type="submit">Cari</button>
                        <?php if(!empty($search)): ?>
                            <a href="customer.php" class="btn btn-outline-secondary d-flex align-items-center">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            
            <div class="table-container shadow-sm border rounded">
                <div class="table-responsive">
                    <table class="table table-hover table-modern mb-0">
                        <thead>
                            <tr>
                                <th width="40" class="text-center">No</th>
                                <th>Nama Customer</th>
                                <th>Nama Perusahaan Mitra (FK)</th>
                                <th>Alamat Rumah</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Eksekusi query JOIN bersyarat pencarian
                            if (!empty($search)) {
                                $query = "SELECT c.*, p.nama_perusahaan 
                                          FROM customer c 
                                          JOIN perusahaan p ON c.id_perusahaan = p.id_perusahaan 
                                          WHERE c.nama_customer LIKE :search OR c.alamat LIKE :search 
                                          ORDER BY c.id_customer DESC";
                                $stmt = $db->prepare($query);
                                $stmt->execute([':search' => "%$search%"]);
                            } else {
                                $stmt = $customer->readAll();
                            }

                            $no = 1; 
                            if($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                        <td class='text-center'>{$no}</td>
                                        <td class='fw-medium text-dark'>{$row['nama_customer']}</td>
                                        <td class='text-secondary'>{$row['nama_perusahaan']}</td>
                                        <td>{$row['alamat']}</td>
                                        <td>
                                            <div class='btn-action-container'>
                                                <button class='btn btn-warning btn-sm btn-action' onclick='openModalEdit(".json_encode($row).")' data-bs-toggle='modal' data-bs-target='#modalCustomer'>Edit</button>
                                                <a href='customer.php?delete={$row['id_customer']}' class='btn btn-danger btn-sm btn-action' onclick='return confirm(\"Apakah Anda yakin?\")'>Hapus</a>
                                            </div>
                                        </td>
                                    </tr>";
                                    $no++; 
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted p-4'>Data customer tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalCustomer" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="customer.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Tambah Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_customer" id="id_customer">
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
            <input type="text" name="nama_customer" id="nama_customer" class="form-control form-control-sm" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Pilih Perusahaan Referensi (FK)</label>
            <select name="id_perusahaan" id="id_perusahaan" class="form-select form-select-sm" required>
                <option value="">-- Hubungkan ke Perusahaan --</option>
                <?php 
                $listP = $perusahaan->readAll();
                while ($p = $listP->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='{$p['id_perusahaan']}'>{$p['nama_perusahaan']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Alamat Rumah</label>
            <textarea name="alamat" id="alamat" class="form-control form-control-sm" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="submit" class="btn btn-dark btn-sm px-3">Simpan Data</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModalTambah() {
    document.getElementById('modalTitle').innerText = 'Tambah Customer Baru';
    document.getElementById('id_customer').value = '';
    document.getElementById('nama_customer').value = '';
    document.getElementById('id_perusahaan').value = '';
    document.getElementById('alamat').value = '';
}
function openModalEdit(data) {
    document.getElementById('modalTitle').innerText = 'Edit Data Customer';
    document.getElementById('id_customer').value = data.id_customer;
    document.getElementById('nama_customer').value = data.nama_customer;
    document.getElementById('id_perusahaan').value = data.id_perusahaan;
    document.getElementById('alamat').value = data.alamat;
}
</script>
<?php include 'layouts/footer.php'; ?>