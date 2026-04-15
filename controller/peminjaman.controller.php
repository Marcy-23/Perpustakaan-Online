<?php
session_start();
require '../koneksi.php';
require __DIR__ . '/../models/peminjaman.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();

$peminjaman = new peminjaman($koneksi);

if (isset($_POST['tambah-pinjam'])) {
    $peminjaman->tambah(
        $_POST['id-pinjam'],
        $_POST['tgl-pinjam'],
        $_POST['lama-pinjam'],
        0,
        $_POST['id-anggota'],
        $_POST['id-denda'],
        $_POST['id-user'],
        $_POST['buku-dipinjam']
    );
    header("Location: ../index.php?section=peminjaman");
}

if (isset($_POST['edit-pinjam'])) {
    $peminjaman->edit(
        $_POST['id-pinjam'],
        $_POST['tgl-pinjam'],
        $_POST['lama-pinjam'],
        $_POST['id-anggota'],
        $_POST['id-denda'],
        $_POST['id-user'],
        $_POST['buku-dipinjam']
    );
    header("Location: ../index.php?section=peminjaman");
}

if (isset($_POST['update-kembali'])) {
    $peminjaman->updateTanggalKembali(
        $_POST['id-pinjam'],
        $_POST['id-buku'],
        $_POST['tgl-kembali']
    );
    header("Location: ../index.php?section=peminjaman");
}

if (isset($_GET['id-pinjam'])) {
    $peminjaman->delete($_GET['id-pinjam']);
    header("Location: ../index.php?section=peminjaman");
}
?>