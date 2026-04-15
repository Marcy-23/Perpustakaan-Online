<?php
include 'config.php';

if (isset($_POST['tambah_pinjam'])) {
    $id_pinjam = $_POST['id_pinjam'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $lama_pinjam = $_POST['lama_pinjam'];
    $nominal_denda = $_POST['nominal_denda'];
    $id_anggota = $_POST['id_anggota'];
    $id_denda = $_POST['id_denda'];
    $id_user = $_POST['id_user'];
    $buku_dipinjam = $_POST['buku_dipinjam']; 
    
    $query = "INSERT INTO peminjaman VALUES ('$id_pinjam', '$tgl_pinjam', '$lama_pinjam', '$nominal_denda', '$id_anggota', '$id_denda', '$id_user')";
    mysqli_query($conn, $query);
    
    foreach ($buku_dipinjam as $id_buku) {
        $query_detail = "INSERT INTO detail_pinjam (id_pinjam, id_buku) VALUES ('$id_pinjam', '$id_buku')";
        mysqli_query($conn, $query_detail);
    }
    
    header("Location: index.php?section=transaksi");
}

if (isset($_POST['update_kembali'])) {
    $id_pinjam = $_POST['id_pinjam'];
    $id_buku = $_POST['id_buku'];
    $tgl_kembali = $_POST['tgl_kembali'];
    
    $query = "UPDATE detail_pinjam SET tgl_kembali='$tgl_kembali' WHERE id_pinjam='$id_pinjam' AND id_buku='$id_buku'";
    mysqli_query($conn, $query);
    header("Location: index.php?section=transaksi");
}

if (isset($_GET['hapus'])) {
    $id_pinjam = $_GET['hapus'];
    $query = "DELETE FROM detail_pinjam WHERE id_pinjam='$id_pinjam'";
    mysqli_query($conn, $query);
    $query = "DELETE FROM peminjaman WHERE id_pinjam='$id_pinjam'";
    mysqli_query($conn, $query);
    header("Location: index.php?section=transaksi");
}
?>

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Transaksi Peminjaman</h3>
    
    <form method="POST" class="mb-4 p-3 border rounded">
        <h5>Tambah Peminjaman Baru</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID Peminjaman</label>
                <input type="text" name="id_pinjam" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Lama Pinjam (Tanggal)</label>
                <input type="date" name="lama_pinjam" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Anggota</label>
                <select name="id_anggota" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php
                    $anggota_query = "SELECT * FROM anggota";
                    $anggota_result = mysqli_query($conn, $anggota_query);
                    while ($anggota = mysqli_fetch_assoc($anggota_result)) {
                        echo "<option value='{$anggota['id_anggota']}'>{$anggota['nama']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Denda</label>
                <select name="id_denda" class="form-select" required>
                    <option value="">-- Pilih Denda --</option>
                    <?php
                    $denda_query = "SELECT * FROM denda";
                    $denda_result = mysqli_query($conn, $denda_query);
                    while ($denda = mysqli_fetch_assoc($denda_result)) {
                        echo "<option value='{$denda['id_denda']}'>Rp " . number_format($denda['nominal'], 0, ',', '.') . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">User</label>
                <select name="id_user" class="form-select" required>
                    <option value="">-- Pilih User --</option>
                    <?php
                    $user_query = "SELECT * FROM user";
                    $user_result = mysqli_query($conn, $user_query);
                    while ($user = mysqli_fetch_assoc($user_result)) {
                        echo "<option value='{$user['id_user']}'>{$user['id_user']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nominal Denda</label>
                <input type="number" name="nominal_denda" class="form-control" value="0" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Pilih Buku (Ctrl+Klik untuk pilih banyak)</label>
                <select name="buku_dipinjam[]" class="form-select" multiple size="5" required>
                    <?php
                    $buku_query = "SELECT * FROM buku";
                    $buku_result = mysqli_query($conn, $buku_query);
                    while ($buku = mysqli_fetch_assoc($buku_result)) {
                        echo "<option value='{$buku['id_buku']}'>{$buku['judul']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <button type="submit" name="tambah_pinjam" class="btn btn-success">Tambah Peminjaman</button>
    </form>

    <h5>Daftar Peminjaman</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID Pinjam</th>
                <th>Anggota</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT p.*, a.nama FROM peminjaman p 
                      LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
                      ORDER BY p.id_pinjam DESC";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $detail_query = "SELECT dp.*, b.judul FROM detail_pinjam dp 
                                LEFT JOIN buku b ON dp.id_buku = b.id_buku 
                                WHERE dp.id_pinjam = '{$row['id_pinjam']}'";
                $detail_result = mysqli_query($conn, $detail_query);
            ?>
            <tr>
                <td><?php echo $row['id_pinjam']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['tgl_pinjam']; ?></td>
                <td><?php echo $row['lama_pinjam']; ?></td>
                <td>
                    <ul class="mb-0">
                    <?php 
                    while ($detail = mysqli_fetch_assoc($detail_result)) {
                        $status = $detail['tgl_kembali'] ? '<span class="badge bg-success">Kembali</span>' : '<span class="badge bg-warning">Dipinjam</span>';
                        echo "<li>{$detail['judul']} - {$status}";
                        if (!$detail['tgl_kembali']) {
                            echo " <a href='#' onclick=\"updateKembali('{$row['id_pinjam']}', '{$detail['id_buku']}')\" class='text-primary'>[Kembalikan]</a>";
                        }
                        echo "</li>";
                    }
                    ?>
                    </ul>
                </td>
                <td><?php echo $row['nominal_denda'] > 0 ? 'Rp ' . number_format($row['nominal_denda'], 0, ',', '.') : 'Tidak ada denda'; ?></td>
                <td>
                    <a href="index.php?section=transaksi&hapus=<?php echo $row['id_pinjam']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<form method="POST" id="formKembali" style="display:none;">
    <input type="hidden" name="id_pinjam" id="input_id_pinjam">
    <input type="hidden" name="id_buku" id="input_id_buku">
    <input type="hidden" name="tgl_kembali" id="input_tgl_kembali">
    <input type="hidden" name="update_kembali" value="1">
</form>

<script>
function updateKembali(idPinjam, idBuku) {
    if (confirm('Tandai buku ini sudah dikembalikan?')) {
        var today = new Date().toISOString().split('T')[0];
        document.getElementById('input_id_pinjam').value = idPinjam;
        document.getElementById('input_id_buku').value = idBuku;
        document.getElementById('input_tgl_kembali').value = today;
        document.getElementById('formKembali').submit();
    }
}
</script>