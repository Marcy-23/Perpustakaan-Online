<?php
require_once 'koneksi.php';
require_once 'models/buku.model.php';
require_once 'models/kategori.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$buku = new buku($koneksi);
$kategori = new kategori($koneksi);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $buku->getById($_GET['edit']);
}
?>

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Data Buku</h3>
    
    <form method="POST" action="controller/buku.controller.php" class="mb-4 p-3 border rounded">
        <h5><?php echo $edit_data ? 'Edit Buku' : 'Tambah Buku Baru'; ?></h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">ID Buku</label>
                <input type="text" name="id-buku" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['id_buku'] : ''; ?>" 
                       <?php echo $edit_data ? 'readonly' : ''; ?> required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text" name="judul" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['judul'] : ''; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Pengarang</label>
                <input type="text" name="pengarang" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['pengarang'] : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['penerbit'] : ''; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="date" name="tahun" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['tahun'] : ''; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['isbn'] : ''; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Input</label>
                <input type="date" name="tgl-input" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['tgl_input'] : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jumlah Halaman</label>
                <input type="number" min="0" name="jml-halaman" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['jml_halaman'] : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="id-kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $kat_result = $kategori->getAll();
                    while ($kat = mysqli_fetch_assoc($kat_result)) {
                        $selected = ($edit_data && $edit_data['id_kategori'] == $kat['id_kategori']) ? 'selected' : '';
                        echo "<option value='{$kat['id_kategori']}' $selected>{$kat['kategori']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-success">
            <?php echo $edit_data ? 'Update Data' : 'Tambah Data'; ?>
        </button>
        <?php if ($edit_data): ?>
        <a href="index.php?section=buku" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>

    <h5>Daftar Buku</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID Buku</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Halaman</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $buku->getAll();
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id_buku']; ?></td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['pengarang']; ?></td>
                <td><?php echo $row['penerbit']; ?></td>
                <td><?php echo $row['tahun']; ?></td>
                <td><?php echo $row['kategori']; ?></td>
                <td><?php echo $row['jml_halaman']; ?></td>
                <td>
                    <a href="index.php?section=buku&edit=<?php echo $row['id_buku']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="controller/buku.controller.php?id-buku=<?php echo $row['id_buku']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>