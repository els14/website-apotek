<?php
class Customer {
    private $conn;
    private $table_name = "customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Melakukan JOIN ke tabel perusahaan agar mendapatkan nama perusahaan asli
    public function readAll() {
        $query = "SELECT c.*, p.nama_perusahaan FROM " . $this->table_name . " c
                  LEFT JOIN perusahaan p ON c.id_perusahaan = p.id_perusahaan 
                  ORDER BY c.id_customer DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    public function update($id_customer, $nama_customer, $id_perusahaan, $alamat) {
    $query = "UPDATE customer SET nama_customer = :nama, id_perusahaan = :id_p, alamat = :alamat WHERE id_customer = :id";
    $stmt = $this->conn->prepare($query);
    return $stmt->execute([
        ':nama' => $nama_customer,
        ':id_p' => $id_perusahaan,
        ':alamat' => $alamat,
        ':id' => $id_customer
    ]);
}

    public function create($nama, $id_perusahaan, $alamat) {
        $query = "INSERT INTO " . $this->table_name . " (nama_customer, id_perusahaan, alamat) VALUES (:nama, :id_p, :alamat)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':id_p', $id_perusahaan);
        $stmt->bindParam(':alamat', $alamat);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_customer = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>