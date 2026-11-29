<?php
require_once 'config/database.php';
require_once 'classes/Faktur.php';

$database = new Database();
$db = $database->getConnection();
$faktur = new Faktur($db);

$filter_tgl = $_GET['tanggal'] ?? '';
$filter_bln = $_GET['bulan'] ?? '';
$filter_thn = $_GET['tahun'] ?? '';

$queryStr = "SELECT f.*, c.nama_customer, p.nama_perusahaan 
             FROM faktur f
             JOIN customer c ON f.id_customer = c.id_customer
             JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan WHERE 1=1";

$params = [];
if (!empty($filter_tgl)) {
    $queryStr .= " AND DAY(f.tgl_faktur) = :tgl";
    $params[':tgl'] = $filter_tgl;
}
if (!empty($filter_bln)) {
    $queryStr .= " AND MONTH(f.tgl_faktur) = :bln";
    $params[':bln'] = $filter_bln;
}
if (!empty($filter_thn)) {
    $queryStr .= " AND YEAR(f.tgl_faktur) = :thn";
    $params[':thn'] = $filter_thn;
}
$queryStr .= " ORDER BY f.no_faktur DESC";

$stmt = $db->prepare($queryStr);
$stmt->execute($params);

include 'layouts/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include 'layouts/sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h4 class="m-0 fw-bold text-dark text-uppercase tracking-wide">Rekapitulasi Laporan Faktur</h4>
                    
                </div>
                <button class="btn btn-dark btn-sm px-3 no-print shadow-sm" onclick="window.print()">
                    🖨️ Cetak / Simpan PDF
                </button>
            </div>

            <div class="card border-light-subtle shadow-sm mb-4 no-print bg-white">
                <div class="card-body p-3">
                    <form method="GET" action="laporan.php" class="row g-2 align-items-center">
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-secondary border-end-0">Tgl</span>
                                <select name="tanggal" class="form-select border-start-0">
                                    <option value="">Semua</option>
                                    <?php for($i=1; $i<=31; $i++) echo "<option value='$i' ".($filter_tgl==$i?'selected':'').">$i</option>"; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-secondary border-end-0">Bln</span>
                                <select name="bulan" class="form-select border-start-0">
                                    <option value="">Semua Bulan</option>
                                    <?php 
                                    $nama_bulan = [1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
                                    foreach($nama_bulan as $key => $val) { echo "<option value='$key' ".($filter_bln==$key?'selected':'').">$val</option>"; }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-secondary border-end-0">Thn</span>
                                <select name="tahun" class="form-select border-start-0">
                                    <option value="">Semua Tahun</option>
                                    <?php 
                                    $thn_sekarang = date('Y');
                                    for($y=$thn_sekarang; $y>=2020; $y--) echo "<option value='$y' ".($filter_thn==$y?'selected':'').">$y</option>"; 
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-secondary btn-sm px-3 w-100 fw-medium">Terapkan</button>
                            <a href="laporan.php" class="btn btn-link btn-sm text-decoration-none text-muted p-0 px-2">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive bg-white rounded shadow-sm border">
                <table class="table table-hover align-middle mb-0" style="font-size: 12px;">
                    <thead class="table-light border-bottom text-secondary fw-bold text-uppercase">
                        <tr>
                            <th class="text-center py-3" width="30">NO</th>
                            <th class="py-3">NO. FAKTUR</th>
                            <th class="py-3">TGL FAKTUR</th>
                            <th class="py-3">JATUH TEMPO</th>
                            <th class="py-3">PERUSAHAAN MITRA</th>
                            <th class="py-3">CUSTOMER</th>
                            <th class="text-center py-3">METODE</th>
                            <th class="text-end py-3">PPN (11%)</th>
                            <th class="text-end py-3">DP</th>
                            <th class="text-end py-3">GRAND TOTAL</th>
                            <th class="text-end py-3">TOTAL BAYAR</th>
                        </tr>
                    </thead>
                    <tbody class="text-dark">
                        <?php 
                        $no = 1;
                        $total_seluruh_ppn = 0;
                        $total_seluruh_dp = 0;
                        $total_seluruh_grand = 0;
                        $grand_total_omset = 0;
                        
                        if($stmt->rowCount() > 0) {
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                
                                if(strtoupper($row['metode_bayar']) == 'TUNAI') {
                                    $total_pembayaran_baris = $row['grand_total'];
                                } else {
                                    $total_pembayaran_baris = $row['dp'];
                                }
                                
                                // Akumulasi data
                                $total_seluruh_ppn += $row['ppn'];
                                $total_seluruh_dp += $row['dp'];
                                $total_seluruh_grand += $row['grand_total'];
                                $grand_total_omset += $total_pembayaran_baris;
                                
                                $tgl_faktur = date('d/m/Y', strtotime($row['tgl_faktur']));
                                $due_date = !empty($row['due_date']) ? date('d/m/Y', strtotime($row['due_date'])) : '-';
                                
                                echo "<tr class='border-bottom-0'>
                                    <td class='text-center text-muted'>{$no}</td>
                                    <td class='font-monospace fw-bold text-secondary'>{$row['no_faktur']}</td>
                                    <td class='text-muted'>{$tgl_faktur}</td>
                                    <td class='text-muted'>{$due_date}</td>
                                    <td>{$row['nama_perusahaan']}</td>
                                    <td>{$row['nama_customer']}</td>
                                    <td class='text-center'><span class='badge bg-light text-dark border px-2 py-1'>{$row['metode_bayar']}</span></td>
                                    <td class='text-end text-muted'>".number_format($row['ppn'], 0, ',', '.')."</td>
                                    <td class='text-end text-muted'>".number_format($row['dp'], 0, ',', '.')."</td>
                                    <td class='text-end text-muted'>".number_format($row['grand_total'], 0, ',', '.')."</td>
                                    <td class='text-end fw-bold text-dark'>".number_format($total_pembayaran_baris, 0, ',', '.')."</td>
                                </tr>";
                                $no++;
                            }
                            
                            // BARIS RINGKASAN REKAP DATA SECARA TOTAL SELURUHNYA
                            echo "<tr class='table-light fw-bold' style='border-top: 2px solid #dee2e6;'>
                                <td colspan='7' class='text-end py-3 text-secondary text-uppercase'>Total Evaluasi Kumulatif:</td>
                                <td class='text-end py-3 text-secondary'>Rp ".number_format($total_seluruh_ppn, 0, ',', '.')."</td>
                                <td class='text-end py-3 text-secondary'>Rp ".number_format($total_seluruh_dp, 0, ',', '.')."</td>
                                <td class='text-end py-3 text-secondary'>Rp ".number_format($total_seluruh_grand, 0, ',', '.')."</td>
                                <td class='text-end py-3 text-dark fs-6 bg-light border-start'>Rp ".number_format($grand_total_omset, 0, ',', '.')."</td>
                            </tr>";
                        } else {
                            echo "<tr><td colspan='11' class='text-center text-muted p-5 bg-white'>Tidak ada riwayat data penjualan pada kriteria ini.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<?php include 'layouts/footer.php'; ?>