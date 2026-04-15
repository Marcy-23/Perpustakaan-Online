<?php
class peminjaman {
    private $db;
    
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }
    
    public function tambah($id_pinjam, $tgl_pinjam, $lama_pinjam, $nominal_denda, $id_anggota, $id_denda, $id_user, $buku_dipinjam) {
        $query = "INSERT INTO peminjaman (id_pinjam, tgl_pinjam, lama_pinjam, nominal_denda, id_anggota, id_denda, id_user) 
                  VALUES ('$id_pinjam', '$tgl_pinjam', '$lama_pinjam', '$nominal_denda', '$id_anggota', '$id_denda', '$id_user')";
        mysqli_query($this->db, $query);

        if (!empty($buku_dipinjam)) {
            foreach ($buku_dipinjam as $id_buku) {
                $query_detail = "INSERT INTO detail_pinjam (id_pinjam, id_buku, tgl_kembali) 
                                 VALUES ('$id_pinjam', '$id_buku', NULL)";
                mysqli_query($this->db, $query_detail);
            }
        }
    }

    // --- FUNGSI BARU UNTUK EDIT ---
    public function edit($id_pinjam, $tgl_pinjam, $lama_pinjam, $id_anggota, $id_denda, $id_user, $buku_dipinjam) {
        // 1. Update Data Header
        $query = "UPDATE peminjaman SET 
                  tgl_pinjam='$tgl_pinjam', 
                  lama_pinjam='$lama_pinjam', 
                  id_anggota='$id_anggota', 
                  id_denda='$id_denda', 
                  id_user='$id_user' 
                  WHERE id_pinjam='$id_pinjam'";
        mysqli_query($this->db, $query);

        // 2. Update Detail Buku (Hapus semua buku lama, masukkan buku baru)
        // Hapus detail lama
        $query_hapus = "DELETE FROM detail_pinjam WHERE id_pinjam='$id_pinjam'";
        mysqli_query($this->db, $query_hapus);

        // Masukkan detail baru (hanya jika ada buku yang dipilih)
        if (!empty($buku_dipinjam)) {
            foreach ($buku_dipinjam as $id_buku) {
                // Kita anggap buku yang diedit statusnya kembali jadi "Dipinjam" (NULL)
                $query_insert = "INSERT INTO detail_pinjam (id_pinjam, id_buku, tgl_kembali) 
                                 VALUES ('$id_pinjam', '$id_buku', NULL)";
                mysqli_query($this->db, $query_insert);
            }
        }
    }

    // Ambil data header untuk ditampilkan di form edit
    public function getById($id_pinjam) {
        $query = "SELECT * FROM peminjaman WHERE id_pinjam='$id_pinjam'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }

    // Ambil daftar ID buku saja (array) untuk menandai select option saat edit
    public function getBukuIdsByPinjam($id_pinjam) {
        $query = "SELECT id_buku FROM detail_pinjam WHERE id_pinjam='$id_pinjam'";
        $result = mysqli_query($this->db, $query);
        $buku_ids = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $buku_ids[] = $row['id_buku'];
        }
        return $buku_ids;
    }
    // --------------------------------

    public function updateTanggalKembali($id_pinjam, $id_buku, $tgl_kembali) {
        $query = "UPDATE detail_pinjam SET tgl_kembali='$tgl_kembali' 
                  WHERE id_pinjam='$id_pinjam' AND id_buku='$id_buku'";
        mysqli_query($this->db, $query);
    }
    
    public function delete($id_pinjam) {
        $query_detail = "DELETE FROM detail_pinjam WHERE id_pinjam='$id_pinjam'";
        mysqli_query($this->db, $query_detail);

        $query = "DELETE FROM peminjaman WHERE id_pinjam='$id_pinjam'";
        mysqli_query($this->db, $query);
    }
    
    public function getAll() {
        $query = "SELECT p.*, a.nama 
                  FROM peminjaman p 
                  JOIN anggota a ON p.id_anggota = a.id_anggota 
                  ORDER BY p.tgl_pinjam DESC";
        $result = mysqli_query($this->db, $query);
        return $result;
    }

    public function getDetailPinjam($id_pinjam) {
        $query = "SELECT dp.*, b.judul 
                  FROM detail_pinjam dp 
                  JOIN buku b ON dp.id_buku = b.id_buku 
                  WHERE dp.id_pinjam = '$id_pinjam'";
        $result = mysqli_query($this->db, $query);
        return $result;
    }
}
?>