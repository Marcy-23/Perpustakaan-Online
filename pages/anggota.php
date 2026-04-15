<?php

require_once 'koneksi.php';
require_once 'models/anggota.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$anggota = new anggota($koneksi);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $anggota->getById($_GET['edit']);
}
?>

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Data Anggota</h3>

    <form method="POST" action="controller/anggota.controller.php" class="mb-4 p-3 border rounded">
        <h5><?php echo $edit_data ? 'Edit Anggota' : 'Tambah Anggota Baru'; ?></h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">ID Anggota</label>
                <input type="text" name="id-anggota" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['id_anggota'] : ''; ?>" 
                       <?php echo $edit_data ? 'readonly' : ''; ?> required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['nama'] : ''; ?>" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2"><?php echo $edit_data ? $edit_data['alamat'] : ''; ?></textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no-hp" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['no_hp'] : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['email'] : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl-lahir" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['tgl_lahir'] : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Daftar</label>
                <input type="date" name="tgl-daftar" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['tgl_daftar'] : ''; ?>">
            </div>
        </div>
        <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-success">
            <?php echo $edit_data ? 'Update Data' : 'Tambah Data'; ?>
        </button>
        <?php if ($edit_data): ?>
        <a href="index.php?section=anggota" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
    </form>

    <h5>Daftar Anggota</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Tgl Lahir</th>
                <th>Tgl Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $anggota->getAll();
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id_anggota']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['alamat']; ?></td>
                <td><?php echo $row['no_hp']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['tgl_lahir']; ?></td>
                <td><?php echo $row['tgl_daftar']; ?></td>
                <td>
                    <a href="index.php?section=anggota&edit=<?php echo $row['id_anggota']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="controller/anggota.controller.php?id-anggota=<?php echo $row['id_anggota']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>