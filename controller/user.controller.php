<?php
session_start();
require '../koneksi.php';
require __DIR__ . '/../models/user.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$user = new user($koneksi);

if (isset($_POST['tambah'])) {
    $user->tambah($_POST['id_user'], $_POST['nama_user'], $_POST['password']);
    header("Location: ../index.php?section=user");
}

if (isset($_POST['edit'])) {
    $user->edit($_POST['id_user'], $_POST['nama_user'], $_POST['password']);
    header("Location: ../index.php?section=user");
}

if (isset($_GET['id_user'])) {
    $user->delete($_GET['id_user']);
    header("Location: ../index.php?section=user");
}
?>