<?php
class anggota {
    private $db;
    
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }
    
    public function tambah($id_anggota, $nama, $alamat, $no_hp, $email, $tgl_lahir, $tgl_daftar) {
        $query = "INSERT INTO anggota VALUES ('$id_anggota', '$nama', '$alamat', '$no_hp', '$email', '$tgl_lahir', '$tgl_daftar')";
        mysqli_query($this->db, $query);
    }
    
    public function edit($id_anggota, $nama, $alamat, $no_hp, $email, $tgl_lahir, $tgl_daftar) {
        $query = "UPDATE anggota SET nama='$nama', alamat='$alamat', no_hp='$no_hp', email='$email', tgl_lahir='$tgl_lahir', tgl_daftar='$tgl_daftar' WHERE id_anggota='$id_anggota'";
        mysqli_query($this->db, $query);
    }
    
    public function delete($id_anggota) {
        $query = "DELETE FROM anggota WHERE id_anggota='$id_anggota'";
        mysqli_query($this->db, $query);
    }
    
    public function getAll() {
        $query = "SELECT * FROM anggota ORDER BY id_anggota";
        $result = mysqli_query($this->db, $query);
        return $result;
    }
    
    public function getById($id_anggota) {
        $query = "SELECT * FROM anggota WHERE id_anggota='$id_anggota'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }
}
?>