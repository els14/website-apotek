<?php
class Perusahaan {
    private $conn;
    private $table_name = "perusahaan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_perusahaan DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_perusahaan = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nama, $alamat, $no_telp, $fax) {
        $query = "INSERT INTO " . $this->table_name . " (nama_perusahaan, alamat, no_telp, fax) VALUES (:nama, :alamat, :no_telp, :fax)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':no_telp', $no_telp);
        $stmt->bindParam(':fax', $fax);
        return $stmt->execute();
    }

    public function update($id, $nama, $alamat, $no_telp, $fax) {
        $query = "UPDATE " . $this->table_name . " SET nama_perusahaan = :nama, alamat = :alamat, no_telp = :no_telp, fax = :fax WHERE id_perusahaan = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':no_telp', $no_telp);
        $stmt->bindParam(':fax', $fax);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_perusahaan = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>