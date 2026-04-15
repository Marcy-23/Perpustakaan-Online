<?php
require_once 'koneksi.php';
require_once 'models/peminjaman.model.php';
require_once 'models/anggota.model.php';
require_once 'models/buku.model.php';
require_once 'models/denda.model.php';
require_once 'models/user.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$peminjaman = new peminjaman($koneksi);
$anggota = new anggota($koneksi);
$buku = new buku($koneksi);
$denda = new denda($koneksi);
$user = new user($koneksi);

$edit_data = null;
$edit_buku_ids = []; 

if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $edit_data = $peminjaman->getById($id_edit);
    $edit_buku_ids = $peminjaman->getBukuIdsByPinjam($id_edit);
}

?>

<div class="bg-white p-4 rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Kelola Transaksi Peminjaman</h3>
    <a href="cetak_laporan.php" target="_blank" class="btn btn-primary">
        <i class="bi bi-printer"></i> Cetak Laporan PDF
    </a>
</div>
    
    <form method="POST" action="controller/peminjaman.controller.php" class="mb-4 p-3 border rounded">
        <h5><?php echo $edit_data ? 'Edit Peminjaman' : 'Tambah Peminjaman Baru'; ?></h5>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID Peminjaman</label>
                <input type="text" name="id-pinjam" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['id_pinjam'] : ''; ?>" 
                       <?php echo $edit_data ? 'readonly' : ''; ?> required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tgl-pinjam" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['tgl_pinjam'] : ''; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Batas Kembali (Tanggal)</label>
                <input type="date" name="lama-pinjam" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['lama_pinjam'] : ''; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Anggota</label>
                <select name="id-anggota" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php
                    $anggota_result = $anggota->getAll();
                    while ($agt = mysqli_fetch_assoc($anggota_result)) {
                        $selected = ($edit_data && $edit_data['id_anggota'] == $agt['id_anggota']) ? 'selected' : '';
                        echo "<option value='{$agt['id_anggota']}' $selected>{$agt['nama']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Jenis Denda</label>
                <select name="id-denda" class="form-select" required>
                    <option value="">-- Pilih Denda --</option>
                    <?php
                    $denda_result = $denda->getAll();
                    while ($dnd = mysqli_fetch_assoc($denda_result)) {
                        $selected = ($edit_data && $edit_data['id_denda'] == $dnd['id_denda']) ? 'selected' : '';
                        echo "<option value='{$dnd['id_denda']}' $selected>Rp " . number_format($dnd['nominal'], 0, ',', '.') . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Petugas (User)</label>
                <select name="id-user" class="form-select" required>
                    <option value="">-- Pilih User --</option>
                    <?php
                    $user_result = $user->getAll();
                    while ($usr = mysqli_fetch_assoc($user_result)) {
                        $selected = ($edit_data && $edit_data['id_user'] == $usr['id_user']) ? 'selected' : '';
                        echo "<option value='{$usr['id_user']}' $selected>{$usr['nama_user']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Pilih Buku</label>
                <select name="buku-dipinjam[]" class="form-select" multiple size="5" required>
                    <?php
                    $buku_result = $buku->getAll();
                    if (mysqli_num_rows($buku_result) > 0) {
                        while ($bk = mysqli_fetch_assoc($buku_result)) {
                            // Cek apakah buku ini ada di daftar buku yang diedit
                            $selected = (in_array($bk['id_buku'], $edit_buku_ids)) ? 'selected' : '';
                            echo "<option value='{$bk['id_buku']}' $selected>{$bk['judul']}</option>";
                        }
                    } else {
                        echo "<option disabled>Data buku kosong.</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        
        <button type="submit" name="<?php echo $edit_data ? 'edit-pinjam' : 'tambah-pinjam'; ?>" class="btn btn-success">
            <?php echo $edit_data ? 'Update Peminjaman' : 'Tambah Peminjaman'; ?>
        </button>
        
        <?php if ($edit_data): ?>
            <a href="index.php?section=peminjaman" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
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
                <th>Denda Saat Ini</th> 
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $peminjaman->getAll();
            while ($row = mysqli_fetch_assoc($result)) {
                $detail_result = $peminjaman->getDetailPinjam($row['id_pinjam']);
            ?>
            <tr>
                <td><?php echo $row['id_pinjam']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['tgl_pinjam']; ?></td>
                <td><?php echo $row['lama_pinjam']; ?></td>
                <td>
                    <ul class="mb-0 ps-3">
                    <?php 
                    while ($detail = mysqli_fetch_assoc($detail_result)) {
                        $status = $detail['tgl_kembali'] ? '<span class="badge bg-success">Kembali</span>' : '<span class="badge bg-warning text-dark">Dipinjam</span>';
                        echo "<li>{$detail['judul']} - {$status}";
                        if (!$detail['tgl_kembali']) {
                            echo " <a href='#' onclick=\"updateKembali('{$row['id_pinjam']}', '{$detail['id_buku']}')\" class='text-primary fw-bold text-decoration-none'>[Kembalikan]</a>";
                        }
                        echo "</li>";
                    }
                    ?>
                    </ul>
                </td>
                <td>Rp <?php echo number_format($row['nominal_denda'], 0, ',', '.'); ?></td>
                <td>
                    <a href="index.php?section=peminjaman&edit=<?php echo $row['id_pinjam']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    
                    <a href="controller/peminjaman.controller.php?id-pinjam=<?php echo $row['id_pinjam']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<form method="POST" action="controller/peminjaman.controller.php" id="formKembali" style="display:none;">
    <input type="hidden" name="id-pinjam" id="input-id-pinjam">
    <input type="hidden" name="id-buku" id="input-id-buku">
    <input type="hidden" name="tgl-kembali" id="input-tgl-kembali">
    <input type="hidden" name="update-kembali" value="1">
</form>

<script>
function updateKembali(idPinjam, idBuku) {
    if (confirm('Tandai buku ini sudah dikembalikan?')) {
        var today = new Date().toISOString().split('T')[0];
        document.getElementById('input-id-pinjam').value = idPinjam;
        document.getElementById('input-id-buku').value = idBuku;
        document.getElementById('input-tgl-kembali').value = today;
        document.getElementById('formKembali').submit();
    }
}
</script>