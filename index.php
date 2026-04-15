<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>
    
    <link rel="stylesheet" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="./assets/style.css"> 
    
    <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-secondary-subtle d-flex flex-column min-vh-100">
    <header class="d-flex justify-content-between align-items-center p-4 bg-white shadow-sm">
        <h4>Sistem Perpustakaan</h4>
        <nav>
            <span class="me-3">Welcome, <strong><?php echo $_SESSION['id_user']; ?></strong></span>
            <a href="./logout.php" class="link-underline link-underline-opacity-0 link-danger fw-bold">Logout</a>
        </nav>
    </header>

    <div class="d-flex flex-grow-1">
        <aside class="p-4 d-flex flex-column gap-2" style="width:25%">
            <div class="p-3 bg-white rounded">
                <p class="fw-bold">Master Data :</p>
                <div class="d-flex flex-column gap-2">
                    <a href="index.php?section=anggota" class="btn btn-primary text-white link-underline link-underline-opacity-0">Kelola Anggota</a>
                    <a href="index.php?section=buku" class="btn btn-primary text-white link-underline link-underline-opacity-0">Kelola Buku</a>
                    <a href="index.php?section=user" class="btn btn-primary text-white link-underline link-underline-opacity-0">Kelola User</a>
                    <a href="index.php?section=kategori" class="btn btn-primary text-white link-underline link-underline-opacity-0">Kelola Kategori</a>
                    <a href="index.php?section=denda" class="btn btn-primary text-white link-underline link-underline-opacity-0">Kelola Denda</a>
                    <a href="index.php?section=peminjaman" class="btn btn-primary text-white link-underline link-underline-opacity-0">Kelola Peminjaman</a>
                </div>
            </div>
        </aside>

        <main class="flex-fill p-3">
            <?php 
            $section = $_GET['section'] ?? 'dashboard';
            switch ($section) {
                case 'anggota':
                    include './pages/anggota.php';
                    break;
                case 'buku':
                    include './pages/buku.php';
                    break;
                case 'user':
                    include './pages/user.php';
                    break;
                case 'kategori':
                    include './pages/kategori.php';
                    break;
                case 'denda':
                    include './pages/denda.php';
                    break;
                case 'peminjaman':
                    include './pages/peminjaman.php';
                    break;
                default:
                    echo '<div class="bg-white p-4 rounded shadow-sm">';
                    echo '<h3>Selamat Datang di Sistem Perpustakaan</h3>';
                    echo '<p>Silakan pilih menu di sebelah kiri untuk mulai mengelola data.</p>';
                    echo '</div>';
                    break;
            }
            ?>
        </main>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>