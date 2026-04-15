    <?php
    session_start();
    require '../koneksi.php';
    require __DIR__ . '/../models/kategori.model.php';

    $conn = new koneksi();
    $koneksi = $conn->koneksiDB();

    $kategori = new kategori($koneksi);

    if (isset($_POST['tambah'])) {
        $kategori->tambah($_POST['id-kategori'], $_POST['kategori']);
        header("Location: ../index.php?section=kategori");
    }

    if (isset($_POST['edit'])) {
        $kategori->edit($_POST['id-kategori'], $_POST['kategori']);
        header("Location: ../index.php?section=kategori");
    }

    if (isset($_GET['id-kategori'])) {
        $kategori->delete($_GET['id-kategori']);
        header("Location: ../index.php?section=kategori");
    }
    ?>