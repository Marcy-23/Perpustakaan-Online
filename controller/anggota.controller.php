<?php
session_start();
require '../koneksi.php';
require __DIR__ . '/../models/anggota.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();

$anggota = new anggota($koneksi);

if (isset($_POST['tambah'])) {
    $anggota->tambah(
        $_POST['id-anggota'],
        $_POST['nama'],
        $_POST['alamat'],
        $_POST['no-hp'],
        $_POST['email'],
        $_POST['tgl-lahir'],
        $_POST['tgl-daftar']
    );
    header("Location: ../index.php?section=anggota");
}

if (isset($_POST['edit'])) {
    $anggota->edit(
        $_POST['id-anggota'],
        $_POST['nama'],
        $_POST['alamat'],
        $_POST['no-hp'],
        $_POST['email'],
        $_POST['tgl-lahir'],
        $_POST['tgl-daftar']
    );
    header("Location: ../index.php?section=anggota");
}

if (isset($_GET['id-anggota'])) {
    $anggota->delete($_GET['id-anggota']);
    header("Location: ../index.php?section=anggota");
}
?>