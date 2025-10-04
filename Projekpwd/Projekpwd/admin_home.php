<?php
session_start();
include 'koneksi.php';

$daftar = $koneksi->query("SELECT * FROM artikel ORDER BY id DESC");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:wght@500;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: "Montserrat", sans-serif;
            background-color: #f4f8ec;
        }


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
            font-family: "Montserrat", sans-serif;
            font-size: 0.90rem;
            padding-top: 2px;
            padding-bottom: 2px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .nav-link {
            font-family: "Montserrat", sans-serif;
            text-decoration: none !important;
            color: floralwhite !important;
            font-weight: bold;
            text-shadow: 1px 1px 1px #000;
        }

        .custom-navbar {
            background-color: #386d2d !important;
            padding-top: 2px;
            padding-bottom: 2px;
            min-height: 40px;
        }


        .img1 {
            height: auto;
            width: 100%;
            /* display: block;
    position: relative;
    overflow: hidden; */
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #386d2d;
            margin: 0;
            padding: 20px 30px;
        }

        .section-title {
            font-family: "Montserrat", sans-serif;
            text-align: center;
            color: #386d2d;
            font-size: 22px;
            font-weight: bold;
            margin: 32px 0 12px 0;
        }

        .section-desc-container {
            display: flex;
            justify-content: center;
            margin-bottom: 32px;
        }

        .section-desc {
            background: #386d2d;
            color: #fff;
            border-radius: 18px;
            padding: 24px 32px;
            max-width: 900px;
            font-size: 17px;
            font-weight: bold;
            text-align: center;
            margin: 0 16px;
        }

        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .custom-card {
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .custom-img {
            border-radius: 20px 20px 0 0;
            height: 180px;
            object-fit: cover;
            background: #eee;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-title {
            font-size: 1.25em;
            font-weight: bold;
            color: #204120;
        }

        .card-text {
            color: #444;
            font-size: 1em;
        }

        .card-link {
            color: #e2b400;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
            font-family: "Montserrat", sans-serif;
        }

        .card-link:hover {
            color: #b38f00;
        }

        .hero-container {
            position: relative;
            text-align: center;
            color: white;
        }

        .hero-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        #h1-zero {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px #000;
        }

        #p-text {
            font-size: 1.5rem;
            text-shadow: 1px 1px 3px #000;
        }

        #h1-judul {
            text-align: center;
            font-family: Georgia, 'Times New Roman', Times, serif;
        }

        .footer,
        .footer footer {
            font-family: "Montserrat", sans-serif;
            background-color: #386d2d !important;
            color: white !important;
            padding: 8px !important;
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
                        <a class="nav-link" href="tambah_artikel.php">Admin</a>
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


    </div>


    <div class="hero-container">
        <img src="gambar/gbatas.png" alt="Banner" class="img-fluid w-100" style="object-fit: cover; max-height: 80vh;">
        <div class="hero-text">
            <h1 id="h1-zero">Zero Waste</h1>
            <p id="p-text">Don't Be PUNK! <br>Recycle You're JUNK!</p>
        </div>
    </div>
    <!-- penutup banner -->

    <div class="section-title">Kenapa Kamu Perlu Berpindah ke Zero Waste Lifestyle ?</div>

    <!--  -->
    <div class="container my-3">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div style="background: #f8f9f6; font-family: 'Montserrat', sans-serif;border-radius: 10px; padding: 18px 22px; margin-bottom: 0.5rem;">
                    <p style="margin-bottom: 0; font-size: 1rem; color: #386d2d; text-align: justify;">
                        Zero Waste membantu mengurangi dampak buruk terhadap lingkungan, menghemat sumber daya, dan bahkan meningkatkan kesehatan serta kualitas hidup. Dengan meminimalkan sampah dan polusi, kita dapat menjaga kelestarian planet, mengurangi polusi, dan mengurangi paparan zat kimia berbahaya.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="section-title">Artikel</div>


    <br><br>
    <!-- ARTIKEL -->
    <div class="row row-cols-2 row-cols-md-4 g-5">
        <div class="col">
            <a href="https://perkim.id/rumah/cara-sederhana-dan-efektif-mengurangi-sampah-di-rumah/" class="text-decoration-none text-dark">
                <div class="card">
                    <img src="gambar/sampah.jpeg" class="card-img-top" alt="sampah">
                    <div class="card-body">
                        <h5 class="card-title">Mengurangi sampah dan pencemaran</h5>
                        <p class="card-text">Zero waste membantu meminimalisasi sampah yang dihasilkan, yang kemudian dapat mengurangi pencemaran tanah, air, dan udara akibat pembusukan sampah. </p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="https://disperkimta.bulelengkab.go.id/informasi/detail/artikel/cara-menjaga-dan-memelihara-lingkungan-alam-di-sekitar-kita-29" class="text-decoration-none text-dark">
                <div class="card">
                    <img src="gambar/lingkungan.jpg" class="card-img-top" alt="lingkungan">
                    <div class="card-body">
                        <h5 class="card-title">Menjaga sumber daya alam</h5>
                        <p class="card-text">Dengan mengurangi penggunaan plastik dan produk sekali pakai, kita dapat menghemat sumber daya alam yang terbatas.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <div class="card">
                <a href="https://www.rri.co.id/kesehatan/739596/pentingnya-mengurangi-pemakaian-plastik#:~:text=Pengurangan%20plastik%20dapat%20mengurangi%20risiko%20paparan%20bahan%20kimia%20ini.&text=Plastik%20terbuat%20dari%20sumber%20daya,menghemat%20sumber%20daya%20alam%20tersebut." class="text-decoration-none text-dark">
                    <img src="gambar/kimia.jpg" class="card-img-top" alt="gb.kimia">
                    <div class="card-body">
                        <h5 class="card-title">Mengurangi Paparan Bahan Kimia</h5>
                        <p class="card-text">Dengan mengurangi penggunaan produk plastik dan bahan kimia lain, zero waste dapat membantu mengurangi paparan bahan kimia berbahaya bagi kesehatan. </p>
                    </div>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <a href="https://www.ocbc.id/id/article/2021/12/16/zero-waste-adalah" class="text-decoration-none text-dark">
                    <img src="gambar/uang.jpg" class="card-img-top" alt="gb.uang">
                    <div class="card-body">
                        <h5 class="card-title">Menghemat Pengeluaran</h5>
                        <p class="card-text">Zero waste mendorong Anda untuk membeli barang yang benar-benar dibutuhkan dan berkualitas, serta mengurangi pemborosan. Ini dapat membantu Anda menghemat pengeluaran dan meningkatkan kesadaran finansial. </p>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-5">
        <div class="col">
            <a href="https://perkim.id/rumah/cara-sederhana-dan-efektif-mengurangi-sampah-di-rumah/" class="text-decoration-none text-dark">
                <div class="card">
                    <img src="gambar/sampah.jpeg" class="card-img-top" alt="sampah">
                    <div class="card-body">
                        <h5 class="card-title">Mengurangi sampah dan pencemaran</h5>
                        <p class="card-text">Zero waste membantu meminimalisasi sampah yang dihasilkan, yang kemudian dapat mengurangi pencemaran tanah, air, dan udara akibat pembusukan sampah. </p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="https://disperkimta.bulelengkab.go.id/informasi/detail/artikel/cara-menjaga-dan-memelihara-lingkungan-alam-di-sekitar-kita-29" class="text-decoration-none text-dark">
                <div class="card">
                    <img src="gambar/lingkungan.jpg" class="card-img-top" alt="lingkungan">
                    <div class="card-body">
                        <h5 class="card-title">Menjaga sumber daya alam</h5>
                        <p class="card-text">Dengan mengurangi penggunaan plastik dan produk sekali pakai, kita dapat menghemat sumber daya alam yang terbatas.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <div class="card">
                <a href="https://www.rri.co.id/kesehatan/739596/pentingnya-mengurangi-pemakaian-plastik#:~:text=Pengurangan%20plastik%20dapat%20mengurangi%20risiko%20paparan%20bahan%20kimia%20ini.&text=Plastik%20terbuat%20dari%20sumber%20daya,menghemat%20sumber%20daya%20alam%20tersebut." class="text-decoration-none text-dark">
                    <img src="gambar/kimia.jpg" class="card-img-top" alt="gb.kimia">
                    <div class="card-body">
                        <h5 class="card-title">Mengurangi Paparan Bahan Kimia</h5>
                        <p class="card-text">Dengan mengurangi penggunaan produk plastik dan bahan kimia lain, zero waste dapat membantu mengurangi paparan bahan kimia berbahaya bagi kesehatan. </p>
                    </div>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <a href="https://www.ocbc.id/id/article/2021/12/16/zero-waste-adalah" class="text-decoration-none text-dark">
                    <img src="gambar/uang.jpg" class="card-img-top" alt="gb.uang">
                    <div class="card-body">
                        <h5 class="card-title">Menghemat Pengeluaran</h5>
                        <p class="card-text">Zero waste mendorong Anda untuk membeli barang yang benar-benar dibutuhkan dan berkualitas, serta mengurangi pemborosan. Ini dapat membantu Anda menghemat pengeluaran dan meningkatkan kesadaran finansial. </p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php while ($row = $daftar->fetch_assoc()): ?>
                <div class="col">
                    <div class="card custom-card h-100">
                        <?php if ($row['gambar']): ?>
                            <img src="<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top custom-img" alt="Gambar Artikel">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['judul']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(mb_strimwidth($row['isi'], 0, 100, '...')); ?></p>
                            <?php if ($row['link']): ?>
                                <a href="<?php echo htmlspecialchars($row['link']); ?>" class="card-link" target="_blank">Baca Selengkapnya</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div><br><br><br>


    <div class="footer">
        <footer class="text-white text-center p-1 mt-1">
            &copy; 2025 Zero Waste. Projek Pemrograman Web Dasar by Dhini Primary.
        </footer>
    </div>
</body>

</html>