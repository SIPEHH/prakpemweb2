<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:wght@500;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <title>REGISTRASI</title>
  <style>
    body {
      background:
        linear-gradient(rgba(56, 109, 45, 0.5), rgba(56, 109, 45, 0.5)),
        url('sampah_hd.jpeg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      font-family: "Montserrat", sans-serif;
      font-size: 16px;
      font-weight: bold;
    }

    .form-container {
      font-family: "Montserrat", sans-serif;
      background-color: white;
      padding: 30px;
      border-radius: 7px;
      box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
      width: 500px;
      max-width: 90%;
      overflow: hidden;
      position: relative;
      margin-top: 40px;
      margin-bottom: 40px;
      font-weight: 400;
    }

    .form-title {
      text-align: center;
      margin-bottom: 20px;
      color: #386d2d;
    }

    .form-group {
      margin-bottom: 15px;
      font-weight: bold;
    }

    .form-label {
      color: #386d2d;
      display: block;
      margin-bottom: 4px;
      font-weight: bold;
    }

    .form-control {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 7px;
      box-sizing: border-box;
      font-family: "Montserrat", sans-serif;
      margin-top: 2px;
    }

    .radio-group {
      margin: 5px 0;
    }

    textarea.form-control {
      min-height: 80px;
    }

    .btn-primary {
      background-color: #84c677;
      border: 1px solid beige;
      color: white;
      padding: 10px;
      width: 100%;
      margin-top: 10px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: 600;
    }

    .btn-primary:hover {
      background-color: #386d2d;
      border-color: #84c677;
    }
  </style>
</head>


<body>
  <?php
  include 'koneksi.php';

  if (isset($_POST['btnRegister'])) {
    $nama = $_POST['Nama'];
    $jk = $_POST['jk'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simpan ke tabel users
    $query = "INSERT INTO users (nama_lengkap, jenis_kelamin, no_telepon, alamat, username, password)
              VALUES ('$nama', '$jk', '$no_telepon', '$alamat', '$username', '$password')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
      echo "<script>alert('Registrasi berhasil!');</script>";
      echo "<meta http-equiv='refresh' content='0; url=login.php'>";
      exit;
    } else {
      echo "<script>alert('Registrasi gagal!');</script>";
    }
  }
  ?>

  <div class="form-container">
    <div class="form-title">

      <h2><b>Sign Up</b></h2>

    </div class="form-control">
    <form action="" method="post">
      <div class="mb-3">
        <label for="Nama" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" name="Nama" placeholder="Masukkan Nama Lengkap" required autofocus>
      </div><br>
      <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <div style="display: flex; gap: 16px; align-items: center;">
          <div>
            <input type="radio" name="jk" value="L" id="L">
            <label for="L" style="margin-bottom:0;">Laki - Laki</label>
          </div><br>
          <div>
            <input type="radio" name="jk" value="P" id="P">
            <label for="P" style="margin-bottom:0;">Perempuan</label>
          </div>
        </div>
      </div><br>
      <div class="mb-3">
        <label for="Nama" class="form-label">No Telepon</label>
        <input type="tel" id="Nama" class="form-control" name="no_telepon" placeholder="Masukkan No Telepon" required>
      </div><br>
      <div class="mb-3">
        <label for="pesan" class="form-label">Alamat</label>
        <textarea id="pesan" class="form-control" name="alamat" placeholder="Masukkan Alamat" required></textarea>
      </div><br>
      <div class="mb-3">
        <label for="Username" class="form-label">Username</label>
        <input type="text" id="Username" class="form-control" name="username" placeholder="Buat Username" required>
      </div><br>
      <div class="mb-3">
        <label for="Password" class="form-label">Password</label>
        <input type="password" id="Password" class="form-control" name="password" placeholder="Buat Password" required>
      </div><br>
      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="privacyCheck" required>
        <label class="form-check-label" for="privacyCheck">Setuju dengan kebijakan privasi</label>
      </div><br>
      <div>
        <button type="submit" name="btnRegister" class="btn btn-primary">Daftar</button>
      </div>
    </form>
  </div>
</body>

</html>