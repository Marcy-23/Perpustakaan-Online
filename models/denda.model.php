<?php
class denda {
    private $db;
    
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }
    
    public function tambah($nominal) {
        $query = "INSERT INTO denda (nominal) VALUES ('$nominal')";
        mysqli_query($this->db, $query);
    }
    
    public function edit($id_denda, $nominal) {
        $query = "UPDATE denda SET nominal='$nominal' WHERE id_denda='$id_denda'";
        mysqli_query($this->db, $query);
    }
    
    public function delete($id_denda) {
        $query = "DELETE FROM denda WHERE id_denda='$id_denda'";
        mysqli_query($this->db, $query);
    }
    
    public function getAll() {
        $query = "SELECT * FROM denda ORDER BY id_denda";
        $result = mysqli_query($this->db, $query);
        return $result;
    }
    
    public function getById($id_denda) {
        $query = "SELECT * FROM denda WHERE id_denda='$id_denda'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }
}
?>