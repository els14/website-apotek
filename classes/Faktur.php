<?php
class Faktur {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function generateNoFaktur() {
        $hari_ini = date('Ymd');
        $prefix = "INV-" . $hari_ini . "-";
        
        $query = "SELECT COUNT(*) as total FROM faktur WHERE no_faktur LIKE :prefix";
        $stmt = $this->conn->prepare($query);
        $p = $prefix . "%";
        $stmt->bindParam(':prefix', $p);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $nomor_urut = $row['total'] + 1;
        return $prefix . str_pad($nomor_urut, 4, '0', STR_PAD_LEFT);
    }

    public function readAllTransaksi() {
        // Kolom ppn dan dp diikutsertakan dalam pembacaan query SELECT
        $query = "SELECT f.*, c.nama_customer, p.nama_perusahaan 
                  FROM faktur f
                  JOIN customer c ON f.id_customer = c.id_customer
                  JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                  ORDER BY f.no_faktur DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getDetailFaktur($no_faktur) {
        $query = "SELECT df.*, pr.nama_produk, pr.jenis FROM detail_faktur df
                  JOIN produk pr ON df.id_produk = pr.id_produk WHERE df.no_faktur = :no_faktur";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':no_faktur', $no_faktur);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOpsiCustomer() {
        $query = "SELECT id_customer, nama_customer FROM customer ORDER BY nama_customer ASC";
        $stmt = $this->conn->prepare($query); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOpsiPerusahaan() {
        $query = "SELECT id_perusahaan, nama_perusahaan FROM perusahaan ORDER BY nama_perusahaan ASC";
        $stmt = $this->conn->prepare($query); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOpsiProduk() {
        $query = "SELECT id_produk, nama_produk, price FROM produk WHERE stock > 0 ORDER BY nama_produk ASC";
        $stmt = $this->conn->prepare($query); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // UPDATE: Menambahkan parameter PPN dan DP ke dalam fungsi penulisan transaksi
public function createTransaksi($no_faktur, $tgl_faktur, $due_date, $metode, $ppn, $dp, $id_customer, $id_perusahaan, $id_produk, $qty, $price) {
        try {
            $this->conn->beginTransaction();
            
            // Logika server-side memastikan kalkulasi tetap sinkron dengan JavaScript front-end
            $subtotal = $qty * $price;
            $grand_total = ($subtotal + $ppn) - $dp;
            $user_aktif = "Petugas Logistik (Ujikom)";

            $queryFaktur = "INSERT INTO faktur (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan) 
                            VALUES (:no_faktur, :tgl_faktur, :due_date, :metode, :ppn, :dp, :grand_total, :user, :id_customer, :id_perusahaan)";
            $stmtF = $this->conn->prepare($queryFaktur);
            $stmtF->execute([
                ':no_faktur' => $no_faktur, ':tgl_faktur' => $tgl_faktur, ':due_date' => $due_date, 
                ':metode' => $metode, ':ppn' => $ppn, ':dp' => $dp, ':grand_total' => $grand_total, 
                ':user' => $user_aktif, ':id_customer' => $id_customer, ':id_perusahaan' => $id_perusahaan
            ]);

            $queryDetail = "INSERT INTO detail_faktur (id_produk, no_faktur, qty, price) VALUES (:id_produk, :no_faktur, :qty, :price)";
            $stmtD = $this->conn->prepare($queryDetail);
            $stmtD->execute([':id_produk' => $id_produk, ':no_faktur' => $no_faktur, ':qty' => $qty, ':price' => $price]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>