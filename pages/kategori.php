<?php
require_once 'koneksi.php';
require_once 'models/kategori.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$kategori = new kategori($koneksi);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $kategori->getById($_GET['edit']);
}
?>

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Data Kategori Buku</h3>
    
    <form method="POST" action="controller/kategori.controller.php" class="mb-4 p-3 border rounded">
        <h5><?php echo $edit_data ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?></h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID Kategori</label>
                <input type="text" name="id-kategori" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['id_kategori'] : ''; ?>" 
                       <?php echo $edit_data ? 'readonly' : ''; ?> required>
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="kategori" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['kategori'] : ''; ?>" required>
            </div>
        </div>
        <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-success">
            <?php echo $edit_data ? 'Update Data' : 'Tambah Data'; ?>
        </button>
        <?php if ($edit_data): ?>
        <a href="index.php?section=kategori" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>

    <h5>Daftar Kategori</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th width="20%">ID Kategori</th>
                <th width="50%">Nama Kategori</th>
                <th width="30%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $kategori->getAll();
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id_kategori']; ?></td>
                <td><?php echo $row['kategori']; ?></td>
                <td>
                    <a href="index.php?section=kategori&edit=<?php echo $row['id_kategori']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="controller/kategori.controller.php?id-kategori=<?php echo $row['id_kategori']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>