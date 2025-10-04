<?php
// Koneksi ke database
include 'koneksi.php';

// Tambah atau Edit Artikel
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $gambar = $_POST['gambar'];
    $link = $_POST['link'];
    $isi = $_POST['isi'];

    if (isset($_POST['id']) && $_POST['id'] != '') {
        // Edit
        $id = $_POST['id'];
        $koneksi->query("UPDATE artikel SET judul='$judul', gambar='$gambar', link='$link', isi='$isi' WHERE id=$id");
    } else {
        // Tambah
        $koneksi->query("INSERT INTO artikel (judul, gambar, link, isi) VALUES ('$judul', '$gambar', '$link', '$isi')");
    }
    header("Location: tambah_artikel.php");
    exit;
}

// Hapus Artikel
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM artikel WHERE id=$id");
    header("Location: tambah_artikel.php");
    exit;
}

// Ambil data untuk edit
$edit = false;
$artikel = ['judul' => '', 'gambar' => '', 'link' => '', 'isi' => ''];
$id = '';
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $result = $koneksi->query("SELECT * FROM artikel WHERE id=$id");
    $artikel = $result->fetch_assoc();
}
$daftar = $koneksi->query("SELECT * FROM artikel ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Konten</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:wght@500;800&display=swap" rel="stylesheet">

    <style>
        .logo-img {
            height: 38px;
            width: auto;
            margin-left: 0;
            margin-right: 12px;
            display: inline-block;
            vertical-align: middle;
        }

        .navbar {
            background-color: #386d2d !important;
            padding: 6px 16px !important;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 48px;
        }

        .navbar-nav .nav-link {
            font-size: 0.90rem;
            padding-top: 2px;
            padding-bottom: 2px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .nav-link {
            text-decoration: none !important;
            color: floralwhite !important;
            font-weight: bold;
            text-shadow: 1px 1px 1px #000;
        }

        .custom-navbar {
            background-color: #386d2d;
            padding-top: 2px;
            padding-bottom: 2px;
            min-height: 40px;
            margin: 0;
            padding: 20px 30px;

        }

        .form-container {
            max-width: 600px;
            margin: 40px auto 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
            padding: 32px 28px 24px 28px;
            font-family: "Montserrat", sans-serif;
            font-size: 20px;
            color: #386d2d;
        }

        .form-title {
            color: #386d2d;
            font-weight: bold;
            text-align: center;
            margin-bottom: 24px;
        }

        body {
            background: #f5f5f5;
            font-family: "Montserrat", sans-serif;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .footer {
            font-family: "Montserrat", sans-serif;
            background-color: #386d2d;
            color: white;
            padding: 8px;
            position: relative;
            bottom: 0px;
            justify-content: space-between;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="logobaru.png" alt="Logo" class="logo-img">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <ul class="nav nav-underline">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Admin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_home.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_DIY.php">DIY</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
        </nav>
    </header>

    <div class="form-container">
        <div class="form-title"><?php echo $edit ? "Edit Artikel" : "Tambah Artikel Baru"; ?></div>
        <form method="post">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php endif; ?>
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Artikel</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($artikel['judul']); ?>" placeholder="Masukkan judul artikel" required>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">URL Gambar</label>
                <input type="text" class="form-control" id="gambar" name="gambar" value="<?php echo htmlspecialchars($artikel['gambar']); ?>" placeholder="Masukkan URL gambar">
            </div>
            <div class="mb-3">
                <label for="link" class="form-label">Link Artikel</label>
                <input type="text" class="form-control" id="link" name="link" value="<?php echo htmlspecialchars($artikel['link']); ?>" placeholder="Masukkan link artikel">
            </div>
            <div class="mb-3">
                <label for="isi" class="form-label">Isi Artikel</label>
                <textarea class="form-control" id="isi" name="isi" rows="5" placeholder="Masukkan isi artikel"><?php echo htmlspecialchars($artikel['isi']); ?></textarea>
            </div>
            <button type="submit" name="simpan" class="btn btn-success w-100"><?php echo $edit ? "Update" : "Simpan"; ?></button>
        </form>
    </div><br><br>

    <!-- Tabel Daftar Artikel -->
    <div class="container mt-4">
        <h4>DAFTAR ARTIKEL</h4>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Gambar</th>
                    <th>Link</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $daftar->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td>
                            <?php if ($row['gambar']): ?>
                                <img src="<?php echo htmlspecialchars($row['gambar']); ?>" width="60">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['link']): ?>
                                <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank">Lihat</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="tambah_artikel.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="tambah_artikel.php?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <br><br><br>

    <div class="footer">
        <footer class="text-white text-center p-1 mt-1">
            &copy; 2025 Zero Waste. Projek Pemrograman Web Dasar by Dhini Primary.
        </footer>
    </div>
</body>

</html>