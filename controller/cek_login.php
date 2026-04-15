<?php
session_start();
require '../koneksi.php';
require __DIR__ . '/../models/user.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();

$user = new user($koneksi);

if (isset($_POST['login'])) {
    $id_user = $_POST['id-user'];
    $password = $_POST['password'];
    
    if ($user->login($id_user, $password)) {
        $_SESSION['id_user'] = $id_user;
        header("Location: ../index.php");
    } else {
        header("Location: ../login.php?error=1");
    }
}
?>