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

        body {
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

        #h1 {
            font-family: garamond, serif;
            font-weight: 700;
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
                        <a class="nav-link" href="home.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">DIY</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
        </nav>
    </header>


    <br>
    <center>
        <h1 id="h1"> Do It Yourself!</h1>
    </center>
    <div class="container my-3">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div style="background: #f8f9f6; border-radius: 10px; padding: 18px 22px; margin-bottom: 0.5rem;">
                    <p style="margin-bottom: 0; font-size: 1rem; color: #386d2d; text-align: justify;">
                        gaya hidup yang mendorong kita untuk membuat sendiri berbagai barang yang kita butuhkan sehari-hari, dengan tujuan mengurangi sampah dan dampak negatif terhadap lingkungan. Dalam konsep ini, kita tidak hanya berhemat, tetapi juga lebih peduli terhadap penggunaan bahan dan kemasan yang ramah lingkungan
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- BENNER -->
    <div class="hero-container" style="background: #f4f8ec; text-align: center; padding: 24px 0;">
        <img src="gambar/gbatas2.jpeg" alt="Banner" class="img-fluid d-block mx-auto" style="object-fit: cover; max-height: 250px; width: auto; border-radius: 10px;">
    </div>
    <!-- penutup banner -->

    <!-- Teks 2 -->
    <div class="container my-3">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div style="background: #f8f9f6; border-radius: 10px; padding: 18px 22px; margin-bottom: 0.5rem;">
                    <p style="margin-bottom: 0; font-size: 1rem; color: #386d2d; text-align: justify;">
                        <b>5R (Refuse, Reduce, Reuse, Recycle, Rot)</b> adalah konsep pengelolaan sampah yang belum lama ini diperkenalkan seorang aktivis lingkungan, Bea Johnson. Dengan 5R masyarakat dapat mengurangi volume sampah yang akan berakhir di TPA. Selain itu, 5R dapat memanfaatkan kembali barang-barang yang sebelumnya tidak terpakai menjadi lebih bermanfaat atau dialih fungsikan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ISI -->
    <div class="container my-5">
        <div class="row align-items-center" style="background: #fff; border-radius: 16px; box-shadow: 0 2px 12px #0001; padding: 20px 12px; max-width: 100%; margin: 0;">
            <!-- Judul di atas gambar -->
            <div class="col-12 mb-2">
                <h2 style="font-family: 'Garamond', serif; font-size: 1.7rem; color: #386d2d; font-weight: 700; margin-bottom: 0.8rem; text-align:center;">
                    Penerapan 5R dalam DIY (Do It Yourself)
                </h2>
            </div>
            <!-- REDUSE -->
            <div class="col-12 mb-2">
                <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem; text-align:left;">
                    Reduse (Mengurangi Sampah)
                </h3>
            </div>
            <div class="col-md-5 text-start mb-4 mb-md-0 d-flex flex-column align-items-center justify-content-center">
                <img src="gambar/bumi.jpeg" alt="tas" style="width: auto; max-width: 100%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
            </div>
            <div class="col-md-7 text-start d-flex flex-column justify-content-center" style="padding-left: 8px;">
                <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                <p style="font-size: 0.95rem; color: #444; margin-bottom: 0.7rem;"> Reduce sendiri memiliki arti mengurangi sampah. Maksud dari langkah ini adalah mengurangi penggunaan produk yang nantinya berpotensi menjadi sampah [3].

                    Langkah ini bisa dilakukan dan diterapkan untuk sampah atau produk sekali pakai, seperti kantong plastik belanja yang sudah dilarang di berbagai lokasi seperti DKI Jakarta. Produk yang jadi target utama untuk reduce adalah produk berbahan plastik.

                    Tahap ini juga menjadi yang pertama sekaligus prioritas karena bila pengurangan produk sampah sekali pakai, maka tidak perlu ke tahap berikutnya yaitu reuse dan recycle.

                    Penggunaan barang yang sulit didaur ulang juga akan menjadi masalah baru, maka tidak heran bila reduce sangat digadang-gadang sebagai langkah awal yang tepat.

                    Contoh dari penerapan langkah reduce adalah membawa botol minum atau alat makan sendiri sehingga tidak perlu menggunakan berbagai alat makan dan minum sekali pakai.</p>

                </p>
                <p style="font-size: 0.95rem; color: #444;">
                    Membuat sendiri alternatif yang lebih ramah lingkungan dan berkelanjutan. Misalnya, daripada menerima kantong plastik setiap kali berbelanja, kita bisa membuat sendiri tas belanja dari kain bekas yang lebih tahan lama dan dapat digunakan berulang kali.
                </p>
            </div>
            <div class="col-md-5 text-start mb-4 mb-md-0">
                <img src="gambar/tas_perca.jpeg" alt="tas" style="width: auto; max-width: 90%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
            </div>
            <div class="col-md-7 text-start" style="padding-left: 4px;">
                <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                    Cara Membuat Tas Dari Kain Perca,
                </h3>
                <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                <p style="font-size: 0.95rem; color: #444; margin-bottom: 1.2rem;">
                <ul>
                    <li>Siapkan potongan-potongan kain sebanyak mungkin.</li>
                    <li>Siapkan juga jarum dan benang (jika ada kamu juga dapat menggunakan mesin jahit)</li>
                    <li>Guntinglah dengan pola tertentu dan ukuran yang sama</li>
                    <li>Kemudian kamu dapat ambil potongan kain tersebut, lalu digabungkan keduanya, jika sudut kain tersebut tidak rata, maka kamu harus merapikannya. Sehingga, untuk sudut depan dan belakangnya akan sama.</li>
                    <li>Untuk cara menjahitnya, kamu dapat mengunakan teknik biasa. Yang terpenting rapi dan juga diusahakan rapat. Jika bisa dalam menjahitnya diulangi dua kali supaya jahitan tidak mudah sobek.</li>
                    <li>Apabila kamu menggunakan mesin jahit dipastikan hasilnya bisa lebih rapi.</li>
                    <li>Lakukan berulang sampai ukurannya sesuai dengan yang kamu inginkan.</li>
                </ul>
                </p>
            </div>
        </div>
    </div>
    <!-- PENUTUP -->


    <!-- REUSE -->
    <div class="container my-5">
        <div class="row align-items-center" style="background: #fff; border-radius: 16px; box-shadow: 0 2px 12px #0001; padding: 20px 12px; max-width: 100%; margin: 0;">
            <div class="col-12 mb-2">
                <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem; text-align:left;">
                    Reuse (Menggunakan Kembali)
                </h3>
            </div>
            <!-- gambar1 -->
            <div class="col-md-5 text-start mb-4 mb-md-0 d-flex flex-column align-items-center justify-content-center">
                <img src="gambar/bumi2.jpg" alt="tas" style="width: 70%; max-width: 180%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
            </div>
            <!-- isi -->
            <div class="col-md-7 text-start d-flex flex-column justify-content-center" style="padding-left: 8px;">
                <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                <p style="font-size: 0.95rem; color: #444; margin-bottom: 0.7rem;">
                    Benda apa yang biasanya diterima tetapi tidak tahu untuk apa tujuan penggunaannya, tidak akan digunakan dan akan segera berakhir di tempat sampah. Misalnya, kantong plastik sekali pakai, brosur, dan pamflet promosi yang tidak kamu minati. Untuk benda-benda semacam ini harus berani untuk menolaknya.
                </p>
                <p style="font-size: 0.95rem; color: #444;">
                    Membuat sendiri alternatif yang lebih ramah lingkungan dan berkelanjutan. Misalnya, daripada menerima kantong plastik setiap kali berbelanja, kita bisa membuat sendiri tas belanja dari kain bekas yang lebih tahan lama dan dapat digunakan berulang kali.
                </p>
            </div>
            <!-- gambar2 -->
            <div class="col-md-5 text-start mb-4 mb-md-0">
                <img src="gambar/botolpot.jpg" alt="tas" style="width: auto; max-width: 90%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
            </div>
            <!-- turorial -->
            <div class="col-md-7 text-start" style="padding-left: 4px;">
                <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                    Cara Membuat Pot Bunga dari Botol Bekas
                </h3>
                <p style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;"><b>Alat & Bahan</b></p>
                <ul>
                    <li>Botol plastik bekas</li>
                    <li>Gunting atau cutter</li>
                    <li>Benang pancing</li>
                    <li>Paku</li>
                </ul>


                <h7 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                    cara pembuatan mengguanakan metode oven
                </h7>
                <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                <p style="font-size: 0.95rem; color: #444; margin-bottom: 1.2rem;">
                <ul>
                    <li>Langkah pertama yaitu siapkan botol plastik bekas.</li>
                    <li>Kemudian potong bagian tengahnya saja dan bagian samping menggunakan cutter atau gunting.</li>
                    <li>Setelah itu, lubangi menggunakan paku di sekitar botol plastik tersebut.</li>
                    <li>Lalu buat gantungan di atas atau di kedua sisinya untuk potongan botol.</li>
                    <li>Selanjutnya, kamu dapat mengisi tanaman, lalu gantung pot tersebut.</li>
                </ul>
                </p>
            </div>
        </div>


        <!-- REFUSE -->
        <div class="container my-5">
            <div class="row align-items-center" style="background: #fff; border-radius: 16px; box-shadow: 0 2px 12px #0001; padding: 20px 12px; max-width: 100%; margin: 0;">
                <div class="col-12 mb-2">
                    <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem; text-align:left;">
                        Refuse (Menolak)
                    </h3>
                </div>
                <!-- gambar1 -->
                <div class="col-md-5 text-start mb-4 mb-md-0 d-flex flex-column align-items-center justify-content-center">
                    <img src="gambar/refuse.png" alt="tas" style="width: auto; max-width: 100%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
                </div>
                <!-- isi -->
                <div class="col-md-7 text-start d-flex flex-column justify-content-center" style="padding-left: 8px;">
                    <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                    <p style="font-size: 0.95rem; color: #444; margin-bottom: 0.7rem;">
                        Refuse adalah salah satu prinsip penting yang berarti menolak penggunaan atau penerimaan barang-barang yang tidak dibutuhkan, bersifat sekali pakai, sulit didaur ulang, atau berpotensi menjadi limbah. Prinsip ini bertujuan untuk mencegah sampah sejak dari sumbernya, dengan cara tidak menerima barang-barang yang hanya akan menjadi sampah dalam waktu singkat. Dengan menerapkan refuse, seseorang berperan aktif dalam menghentikan siklus konsumsi berlebihan dan membantu mengurangi pencemaran lingkungan. Contoh sederhana dari penerapan refuse dalam kehidupan sehari-hari antara lain menolak kantong plastik saat berbelanja, membawa botol minum sendiri agar tidak membeli air kemasan, menolak sedotan plastik, hingga menolak brosur atau barang promosi gratis yang tidak dibutuhkan. Meskipun terlihat sepele, tindakan menolak ini memiliki dampak besar dalam mengurangi produksi sampah. Untuk menerapkannya secara efektif, seseorang juga perlu belajar menolak dengan cara yang sopan, seperti mengatakan “Terima kasih, saya membawa tas sendiri” atau “Saya tidak membutuhkan ini.” Prinsip refuse menuntut kesadaran, konsistensi, dan keberanian, tetapi jika diterapkan dengan baik, ia menjadi langkah awal yang sangat kuat dalam menjalani gaya hidup ramah lingkungan.
                    </p>
                </div>
                <!-- gambar2 -->
                <div class="col-md-5 text-start mb-4 mb-md-0">
                    <img src="gambar/lilin.jpg" alt="tas" style="width: auto; max-width: 90%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
                </div>

                <div class="col-md-7 text-start" style="padding-left: 4px;">
                    <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                        Pembungkus Makanan dari Kain dan Lilin Lebah (Beeswax Wrap)
                    </h3>
                    <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                    <p style="font-size: 0.95rem; color: #444; margin-bottom: 1.2rem;">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                Bahan
                                <ul>
                                    <li>Kain Katun</li>
                                    <li>Lilin lebah (beeswax)</li>
                                    <li>Minyak jojoba (opsional)</li>
                                    <li>Resin damar (opsional)</li>
                                </ul>
                            </div>
                            <div class="col">
                                Alat
                                <ul sty>
                                    <li>Parutan</li>
                                    <li>Kuas</li>
                                    <li>Oven atau setrika</li>
                                    <li>Kertas roti atau baking paper</li>
                                    <li>Gunting & alat pelindung panas</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <h7 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                        cara pembuatan mengguanakan metode oven
                    </h7>
                    <ul>
                        <li>Potong kain katun dengan ukuran sesuai kebutuhan (misalnya 25x25 cm).</li>
                        <li>Gunakan gunting zig-zag agar tepinya tidak mudah terurai.</li>
                        <li>Parut lilin lebah hingga menjadi serpihan kecil agar cepat meleleh.</li>
                        <li>Letakan kain diatas loyang dan alasi dengan kertas roti</li>
                        <li>Taburkan lilin lebah di atas kain ratakan, tambahkan sedikit minyak jojoba & resin damar jika ada.</li>
                        <li>Panggang ke dalam oven suhu 70–90°C selama ±5–8 menit (hingga lilin meleleh).</li>
                        <li>Setelah meleleh, ratakan dengan kuas bersih agar meresap ke seluruh permukaan kain.</li>
                        <li>Angkat kain dan gantung/angin-anginkan selama beberapa menit hingga kering.</li>
                    </ul>
                </div>
            </div>



            <div class="container my-5">
                <div class="row align-items-center" style="background: #fff; border-radius: 16px; box-shadow: 0 2px 12px #0001; padding: 20px 12px; max-width: 100%; margin: 0;">
                    <div class="col-12 mb-2">
                        <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem; text-align:left;">
                            Recycle (Daur Ulang)
                        </h3>
                    </div>
                    <!-- gambar1 -->
                    <div class="col-md-5 text-start mb-4 mb-md-0 d-flex flex-column align-items-center justify-content-center">
                        <img src="gambar/bumi3.jpeg" style="width: auto; max-width: 100%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
                    </div>
                    <!-- isi -->
                    <div class="col-md-7 text-start d-flex flex-column justify-content-center" style="padding-left: 8px;">
                        <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                        <p style="font-size: 0.95rem; color: #444; margin-bottom: 0.7rem;">
                            Di tengah meningkatnya volume sampah yang mencemari bumi, konsep recycle atau daur ulang menjadi salah satu solusi yang paling efektif untuk mengatasi masalah lingkungan. Recycle adalah proses mengolah kembali sampah atau barang-barang bekas menjadi bahan baru yang dapat digunakan kembali. Dengan mendaur ulang, kita tidak hanya mengurangi jumlah limbah yang berakhir di tempat pembuangan akhir, tetapi juga membantu melestarikan sumber daya alam yang semakin menipis.

                            Bahan-bahan seperti kertas, plastik, kaca, logam, hingga kain merupakan contoh material yang umum didaur ulang.
                        </p>
                        <p> Proses ini melibatkan tahap-tahap seperti pemilahan, pembersihan, penghancuran, hingga pencetakan ulang sesuai kebutuhan produk baru. Misalnya, botol plastik bekas bisa diolah menjadi benang polyester untuk pakaian, atau koran bekas diubah menjadi kertas daur ulang untuk kemasan.

                            Manfaat dari recycle sangatlah besar. Selain mengurangi pencemaran lingkungan, daur ulang juga menghemat energi, menurunkan emisi gas rumah kaca, dan membuka peluang ekonomi baru melalui industri pengolahan sampah. Bahkan, di berbagai negara, daur ulang telah menjadi gaya hidup dan bagian dari kebijakan nasional.

                            Sebagai individu, kita dapat mulai berperan dengan memilah sampah di rumah, mengurangi penggunaan produk sekali pakai, serta mendukung produk-produk dari bahan daur ulang. Meskipun terdengar sederhana, langkah kecil ini bila dilakukan secara kolektif akan membawa dampak besar bagi bumi.
                        </p>
                    </div>
                    <!-- gambar2 -->
                    <div class="col-md-5 text-start mb-4 mb-md-0">
                        <img src="gambar/lilinn.jpeg" alt="tas" style="width: auto; max-width: 90%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
                    </div>

                    <div class="col-md-7 text-start" style="padding-left: 4px;">
                        <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                            Bahan & Alat
                        </h3>
                        <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                        <p style="font-size: 0.95rem; color: #444; margin-bottom: 1.2rem;">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <ul>
                                        <li>Minyak jelantah yang sudah disaring ± 150 ml</li>
                                        <li>Lilin bekas atau stearin (bisa beli di toko kerajinan)</li>
                                        <li>Sumbu lilin (bisa pakai benang katun yang dicelupkan ke lilin panas)</li>
                                        <li>Wadah lilin (gelas kaca kecil, kaleng, kulit kerang, dll)</li>
                                        <li>Minyak esensial/aroma terapi (lavender, kayu manis, lemon, dll)</li>
                                        <li>Pewarna makanan (opsional)</li>
                                        <li>Saringan halus/kain kasa</li>
                                        <li>Panci kecil & mangkuk tahan panas (untuk tim)</li>
                                        <li>Sendok dan gunting</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <h7 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                            Langkah Persiapan
                        </h7>
                        <ul>
                            <li>Saring minyak jelantah menggunakan kain kasa atau saringan halus agar bebas dari kotoran dan ampas.</li>
                            <li>Siapkan semua bahan di meja kerja yang bersih dan aman dari jangkauan anak-anak.</li>
                        </ul>


                        <h7 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                            Cara pembuatan
                        </h7>
                        <ul>
                            <li>Lelehkan lilin/stearin di dalam mangkuk tahan panas menggunakan metode timbal balik (double boiler), yaitu dengan meletakkan mangkuk di atas panci berisi air panas mendidih.</li>
                            <li>Setelah lilin meleleh, tambahkan minyak jelantah sedikit demi sedikit sambil terus diaduk (perbandingan sekitar 1:1).</li>
                            <li>Jika ingin warna, tambahkan pewarna makanan beberapa tetes dan aduk rata.</li>
                            <li>Tambahkan 10–15 tetes minyak esensial sesuai selera untuk memberikan aroma.</li>
                            <li>Pasang sumbu di tengah wadah lilin dan tahan dengan tusuk sate atau penjepit agar tetap tegak.</li>
                            <li>Tuang campuran lilin dan minyak ke dalam wadah secara perlahan.</li>
                            <li>Diamkan hingga lilin mengeras (sekitar 3–6 jam).</li>
                            <li>Potong sumbu agar rapi, sisakan sekitar 1 cm di atas permukaan lilin.</li>
                        </ul>
                    </div>
                </div>

                <!-- ROT -->
                <div class="container my-5">
                    <div class="row align-items-center" style="background: #fff; border-radius: 16px; box-shadow: 0 2px 12px #0001; padding: 20px 12px; max-width: 100%; margin: 0;">
                        <div class="col-12 mb-2">
                            <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem; text-align:left;">
                                ROT (Pengomposan)
                            </h3>
                        </div>
                        <!-- gambar1 -->
                        <div class="col-md-5 text-start mb-4 mb-md-0 d-flex flex-column align-items-center justify-content-center">
                            <img src="gambar/bumi4.jpeg" alt="tas" style="width: 70%; max-width: 180%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
                        </div>
                        <!-- isi -->
                        <div class="col-md-7 text-start d-flex flex-column justify-content-center" style="padding-left: 8px;">
                            <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                            <p style="font-size: 0.95rem; color: #444; margin-bottom: 0.7rem;">
                                ROT adalah salah satu prinsip dalam pengelolaan sampah yang berarti "mengompos semua limbah organik" (compost all organic waste). Prinsip ini mendorong kita untuk tidak membuang sampah organik seperti sisa makanan, kulit buah, daun kering, dan ampas dapur ke tempat sampah, melainkan mengembalikannya ke tanah melalui proses komposting. Dengan menerapkan ROT, kita membantu mengurangi volume sampah yang berakhir di tempat pembuangan akhir (TPA), mengurangi emisi gas rumah kaca seperti metana, serta menghasilkan kompos alami yang bermanfaat untuk menyuburkan tanah. Prinsip ini tidak hanya mendukung pelestarian lingkungan, tetapi juga mendorong gaya hidup berkelanjutan dan bertanggung jawab terhadap sampah yang kita hasilkan setiap hari.
                            </p>
                        </div>
                        <!-- gambar2 -->
                        <div class="col-md-5 text-start mb-4 mb-md-0">
                            <img src="gambar/kopos.jpeg" alt="tas" style="width: auto; max-width: 90%; height: auto; aspect-ratio: unset; object-fit: unset; border-radius: 12px; box-shadow: 0 2px 8px #0002;">
                        </div>
                        <!-- turorial -->
                        <div class="col-md-7 text-start" style="padding-left: 4px;">
                            <h3 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                                Membuat Kompos dari Kulit Buah dan Sayur
                            </h3>
                            <p style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;"><b>Alat & Bahan</b></p>
                            <ul>
                                <li>Kulit buah (pisang, jeruk, apel, dll)</li>
                                <li>Sisa sayuran (batang bayam, kulit kentang, daun luar kol, dll)</li>
                                <li>Daun kering atau sobekan kertas (karbon)</li>
                                <li>Tanah</li>
                                <li>Air secukupnya</li>
                                <li>Wadah komposter (ember bekas, pot besar, atau lubang di tanah)</li>
                            </ul>


                            <h7 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                                Langkah Pembuatan
                            </h7>
                            <hr style="margin: 0 0 1rem 0; border-top: 1px solid #bbb;">
                            <p style="font-size: 0.95rem; color: #444; margin-bottom: 1.2rem;">
                            <ul>
                                <li>Ambil ember bekas dan lubangi bagian bawah serta sisi-sisinya agar ada sirkulasi udara dan drainase.</li>
                                <li>Letakkan sedikit tanah di dasar ember.</li>
                                <li>Tambahkan lapisan kulit buah dan sayur secukupnya.</li>
                                <li>Tambahkan lapisan daun kering/kertas (berfungsi sebagai bahan kaya karbon).</li>
                                <li>Tutup dengan sedikit tanah untuk mencegah bau dan lalat.</li>
                                <li>Ulangi langkah 3–5 setiap hari atau dua hari sekali.</li>
                                <li>Aduk atau balik isi ember seminggu sekali agar proses kompos lebih cepat.</li>
                                <li>Jaga kelembaban – semprot air jika terlalu kering, atau tambah bahan kering jika terlalu basah.</li>
                            </ul>
                            </p>
                            <h7 style="font-family: 'Garamond', serif; font-size: 1.2rem; color: #7c6a7a; font-weight: 600; margin-bottom: 0.4rem;">
                                Waktu Pengomposan:
                            </h7>
                            <p style="font-size: 0.95rem; color: #444; margin-bottom: 1.2rem;">
                            <ul>
                                <li>Kompos akan jadi dalam waktu 4–8 minggu tergantung suhu, kelembaban, dan frekuensi pengadukan.</li>
                                <li>Kompos yang jadi berwarna coklat tua, gembur, dan tidak berbau busuk.</li>
                            </ul>
                            </p>
                        </div>
                    </div>

                    <div class="footer">
                        <footer class="text-white text-center p-1 mt-1">
                            &copy; 2025 Zero Waste. Projek Pemrograman Web Dasar by Dhini Primary.
                        </footer>
                    </div>

</body>

</html>