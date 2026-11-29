<?php
require_once 'config/database.php';
require_once 'classes/Perusahaan.php';

$database = new Database();
$db = $database->getConnection();
$perusahaan = new Perusahaan($db);

// Menangkap kata kunci pencarian jika ada
$search = $_GET['search'] ?? '';

if(isset($_POST['save'])) {
    if(!empty($_POST['id_perusahaan'])) {
        $perusahaan->update($_POST['id_perusahaan'], $_POST['nama_perusahaan'], $_POST['alamat'], $_POST['no_telp'], $_POST['fax']);
    } else {
        $perusahaan->create($_POST['nama_perusahaan'], $_POST['alamat'], $_POST['no_telp'], $_POST['fax']);
    }
    header("Location: perusahaan.php"); exit();
}

if(isset($_GET['delete'])) {
    $perusahaan->delete($_GET['delete']);
    header("Location: perusahaan.php"); exit();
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
                <h3>Kelola Data Perusahaan</h3>
                <button class="btn btn-primary btn-sm px-3" onclick="openModal()" data-bs-toggle="modal" data-bs-target="#modalPerusahaan">
                    + Tambah Perusahaan
                </button>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <form method="GET" action="perusahaan.php" class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Cari..." value="<?= htmlspecialchars($search); ?>">
                        <button class="btn btn-secondary px-3" type="submit">Cari</button>
                        <?php if(!empty($search)): ?>
                            <a href="perusahaan.php" class="btn btn-outline-secondary d-flex align-items-center">Reset</a>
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
                                <th>Nama Perusahaan</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Fax</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Eksekusi query bersyarat pencarian langsung di halaman utama
                            if (!empty($search)) {
                                $query = "SELECT * FROM perusahaan WHERE nama_perusahaan LIKE :search OR alamat LIKE :search ORDER BY id_perusahaan DESC";
                                $stmt = $db->prepare($query);
                                $stmt->execute([':search' => "%$search%"]);
                            } else {
                                $stmt = $perusahaan->readAll();
                            }

                            $no = 1;
                            if($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                        <td class='text-center'>{$no}</td>
                                        <td class='fw-medium text-dark'>{$row['nama_perusahaan']}</td>
                                        <td>{$row['alamat']}</td>
                                        <td>{$row['no_telp']}</td>
                                        <td>{$row['fax']}</td>
                                        <td class='text-center'>
                                            <div class='btn-action-container'>
                                                <button class='btn btn-warning btn-sm btn-action' onclick='editData(".json_encode($row).")' data-bs-toggle='modal' data-bs-target='#modalPerusahaan'>Edit</button>
                                                <a href='perusahaan.php?delete={$row['id_perusahaan']}' class='btn btn-danger btn-sm btn-action' onclick='return confirm(\"Hapus perusahaan?\")'>Hapus</a>
                                            </div>
                                        </td>
                                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center text-muted p-4'>Data perusahaan tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalPerusahaan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="perusahaan.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Tambah Perusahaan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_perusahaan" id="id_perusahaan">
        <div class="mb-3"><label class="small fw-bold text-secondary">Nama Perusahaan</label><input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control form-control-sm" required></div>
        <div class="mb-3"><label class="small fw-bold text-secondary">Alamat</label><textarea name="alamat" id="alamat" class="form-control form-control-sm" rows="2"></textarea></div>
        <div class="mb-3"><label class="small fw-bold text-secondary">No. Telepon</label><input type="text" name="no_telp" id="no_telp" class="form-control form-control-sm"></div>
        <div class="mb-3"><label class="small fw-bold text-secondary">Fax</label><input type="text" name="fax" id="fax" class="form-control form-control-sm"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="save" class="btn btn-dark btn-sm px-3">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Perusahaan';
    document.getElementById('id_perusahaan').value = '';
    document.getElementById('nama_perusahaan').value = '';
    document.getElementById('alamat').value = '';
    document.getElementById('no_telp').value = '';
    document.getElementById('fax').value = '';
}
function editData(data) {
    document.getElementById('modalTitle').innerText = 'Edit Perusahaan';
    document.getElementById('id_perusahaan').value = data.id_perusahaan;
    document.getElementById('nama_perusahaan').value = data.nama_perusahaan;
    document.getElementById('alamat').value = data.alamat;
    document.getElementById('no_telp').value = data.no_telp;
    document.getElementById('fax').value = data.fax;
}
</script>
<?php include 'layouts/footer.php'; ?>