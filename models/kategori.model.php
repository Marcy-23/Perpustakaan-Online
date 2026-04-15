<?php
class kategori {
    private $db;
    
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }
    
    public function tambah($id_kategori, $kategori) {
        $query = "INSERT INTO kategori_buku VALUES ('$id_kategori', '$kategori')";
        mysqli_query($this->db, $query);
    }
    
    public function edit($id_kategori, $kategori) {
        $query = "UPDATE kategori_buku SET kategori='$kategori' WHERE id_kategori='$id_kategori'";
        mysqli_query($this->db, $query);
    }
    
    public function delete($id_kategori) {
        $query = "DELETE FROM kategori_buku WHERE id_kategori='$id_kategori'";
        mysqli_query($this->db, $query);
    }
    
    public function getAll() {
        $query = "SELECT * FROM kategori_buku ORDER BY id_kategori";
        $result = mysqli_query($this->db, $query);
        return $result;
    }
    
    public function getById($id_kategori) {
        $query = "SELECT * FROM kategori_buku WHERE id_kategori='$id_kategori'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }
}
?>