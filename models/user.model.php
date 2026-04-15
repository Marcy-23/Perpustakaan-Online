<?php
class user {
    private $db;
    
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }
    

    public function login($id_user, $password) {
        $password_hash = md5($password);
        
        $query = "SELECT * FROM tbl_user WHERE id_user='$id_user' AND password='$password_hash'";
        $result = mysqli_query($this->db, $query);
        
        if (mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        } else {
            return false;
        }
    }


    public function tambah($id_user, $nama_user, $password) {
        $password_hash = md5($password);

        $query = "INSERT INTO tbl_user VALUES ('$id_user', '$nama_user', '$password_hash')";
        mysqli_query($this->db, $query);
    }

    public function edit($id_user, $nama_user, $password) {
        if(!empty($password)){
            $password_hash = md5($password);

            $query = "UPDATE tbl_user SET nama_user='$nama_user', password='$password_hash' WHERE id_user='$id_user'";
        } else {

            $query = "UPDATE tbl_user SET nama_user='$nama_user' WHERE id_user='$id_user'";
        }
        mysqli_query($this->db, $query);
    }

    public function delete($id_user) {
        $query = "DELETE FROM tbl_user WHERE id_user='$id_user'";
        mysqli_query($this->db, $query);
    }

    public function getAll() {
        $query = "SELECT * FROM tbl_user ORDER BY id_user";
        return mysqli_query($this->db, $query);
    }

    public function getById($id_user) {
        $query = "SELECT * FROM tbl_user WHERE id_user='$id_user'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }
}
?>