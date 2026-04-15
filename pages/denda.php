<?php
require_once 'koneksi.php';
require_once 'models/denda.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$denda = new denda($koneksi);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $denda->getById($_GET['edit']);
}
?>

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Data Denda</h3>
    
    <form method="POST" action="controller/denda.controller.php" class="mb-4 p-3 border rounded">
        <h5><?php echo $edit_data ? 'Edit Denda' : 'Tambah Denda Baru'; ?></h5>
        <div class="row">
            <?php if ($edit_data): ?>
            <div class="col-md-4 mb-3">
                <label class="form-label">ID Denda</label>
                <input type="text" name="id-denda" class="form-control" 
                       value="<?php echo $edit_data['id_denda']; ?>" readonly>
            </div>
            <?php endif; ?>
            <div class="col-md-<?php echo $edit_data ? '8' : '12'; ?> mb-3">
                <label class="form-label">Nominal Denda (Rp)</label>
                <input type="text" name="nominal" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['nominal'] : ''; ?>" 
                       placeholder="" required>
            </div>
        </div>
        <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-success">
            <?php echo $edit_data ? 'Update Data' : 'Tambah Data'; ?>
        </button>
        <?php if ($edit_data): ?>
        <a href="index.php?section=denda" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>

    <h5>Daftar Denda</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th width="20%">ID Denda</th>
                <th width="50%">Nominal</th>
                <th width="30%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $denda->getAll();
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id_denda']; ?></td>
                <td>Rp <?php echo number_format($row['nominal'], 0, ',', '.'); ?></td>
                <td>
                    <a href="index.php?section=denda&edit=<?php echo $row['id_denda']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="controller/denda.controller.php?id-denda=<?php echo $row['id_denda']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>