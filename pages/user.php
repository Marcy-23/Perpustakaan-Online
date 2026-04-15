<?php
require_once 'koneksi.php';
require_once 'models/user.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$user = new user($koneksi);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $user->getById($_GET['edit']);
}
?>

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Data User</h3>
    
    <form method="POST" action="controller/user.controller.php" class="mb-4 p-3 border rounded">
        <h5><?php echo $edit_data ? 'Edit User' : 'Tambah User Baru'; ?></h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">ID User / Username</label>
                <input type="text" name="id_user" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['id_user'] : ''; ?>" 
                       <?php echo $edit_data ? 'readonly' : ''; ?> required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Password <?php echo $edit_data ? '(Kosongkan jika tidak diubah)' : ''; ?></label>
                <input type="password" name="password" class="form-control" 
                       <?php echo $edit_data ? '' : 'required'; ?>>
            </div>
        </div>
        <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-success">
            <?php echo $edit_data ? 'Update Data' : 'Tambah Data'; ?>
        </button>
        <?php if ($edit_data): ?>
        <a href="index.php?section=user" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>

    <h5>Daftar User</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID User</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $user->getAll();
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id_user']; ?></td>
                <td>••••••••</td>
                <td>
                    <a href="index.php?section=user&edit=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="controller/user.controller.php?id_user=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php 
                } 
            }
            ?>
        </tbody>
    </table>
</div>