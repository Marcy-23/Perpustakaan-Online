<?php
class koneksi {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "ujikom_marcelino";
    
    public function koneksiDB() {
        $conn = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        
        if (!$conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
        
        return $conn;
    }
}
?>