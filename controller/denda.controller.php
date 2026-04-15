<?php
session_start();
require '../koneksi.php';
require __DIR__ . '/../models/denda.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();

$denda = new denda($koneksi);

if (isset($_POST['tambah'])) {
    $denda->tambah($_POST['nominal']);
    header("Location: ../index.php?section=denda");
}

if (isset($_POST['edit'])) {
    $denda->edit($_POST['id-denda'], $_POST['nominal']);
    header("Location: ../index.php?section=denda");
}

if (isset($_GET['id-denda'])) {
    $denda->delete($_GET['id-denda']);
    header("Location: ../index.php?section=denda");
}
?>