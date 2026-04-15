<?php
session_start();
require '../koneksi.php';
require __DIR__ . '/../models/buku.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();

$buku = new buku($koneksi);

if (isset($_POST['tambah'])) {
    $buku->tambah(
        $_POST['id-buku'],
        $_POST['judul'],
        $_POST['pengarang'],
        $_POST['penerbit'],
        $_POST['tahun'],
        $_POST['isbn'],
        $_POST['tgl-input'],
        $_POST['jml-halaman'],
        $_POST['id-kategori']
    );
    header("Location: ../index.php?section=buku");
}

if (isset($_POST['edit'])) {
    $buku->edit(
        $_POST['id-buku'],
        $_POST['judul'],
        $_POST['pengarang'],
        $_POST['penerbit'],
        $_POST['tahun'],
        $_POST['isbn'],
        $_POST['tgl-input'],
        $_POST['jml-halaman'],
        $_POST['id-kategori']
    );
    header("Location: ../index.php?section=buku");
}

if (isset($_GET['id-buku'])) {
    $buku->delete($_GET['id-buku']);
    header("Location: ../index.php?section=buku");
}
?>