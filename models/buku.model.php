<?php
class buku {
    private $db;
    
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }
    
    public function tambah($id_buku, $judul, $pengarang, $penerbit, $tahun, $isbn, $tgl_input, $jml_halaman, $id_kategori) {
        $query = "INSERT INTO buku VALUES ('$id_buku', '$judul', '$pengarang', '$penerbit', '$tahun', '$isbn', '$tgl_input', '$jml_halaman', '$id_kategori')";
        mysqli_query($this->db, $query);
    }
    
    public function edit($id_buku, $judul, $pengarang, $penerbit, $tahun, $isbn, $tgl_input, $jml_halaman, $id_kategori) {
        $query = "UPDATE buku SET judul='$judul', pengarang='$pengarang', penerbit='$penerbit', tahun='$tahun', isbn='$isbn', tgl_input='$tgl_input', jml_halaman='$jml_halaman', id_kategori='$id_kategori' WHERE id_buku='$id_buku'";
        mysqli_query($this->db, $query);
    }
    
    public function delete($id_buku) {
        $query = "DELETE FROM buku WHERE id_buku='$id_buku'";
        mysqli_query($this->db, $query);
    }
    
    public function getAll() {
        $query = "SELECT b.*, k.kategori FROM buku b LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori ORDER BY b.id_buku";
        $result = mysqli_query($this->db, $query);
        return $result;
    }
    
    public function getById($id_buku) {
        $query = "SELECT * FROM buku WHERE id_buku='$id_buku'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }
}
?>