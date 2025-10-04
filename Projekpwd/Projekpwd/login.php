<?php
session_start();
include 'koneksi.php';

if (isset($_POST['btnLogin'])) {
  $username = $_POST['Username'];
  $password = $_POST['Password'];

  $query_admin = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
  $result_admin = mysqli_query($koneksi, $query_admin);
  if (mysqli_num_rows($result_admin) > 0) {
    $_SESSION['username'] = $username;
    header("Location:admin_home.php");
    exit();
  }

  $query_user = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  $result = mysqli_query($koneksi, $query_user);

  if (mysqli_num_rows($result) > 0) {
    $_SESSION['username'] = $username;
    header("Location:home.php");
  } else {
    echo "<script>alert('Username atau password salah!.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:wght@500;800&display=swap" rel="stylesheet">

  <title>Login ZERO WASTE</title>

  <style>
    body {
      font-family: "Montserrat", sans-serif;
      background:
        linear-gradient(rgba(56, 109, 45, 0.5), rgba(56, 109, 45, 0.5)),
        url('sampah_hd.jpeg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 30px;
      font-size: 16px;
    }

    .form-container {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      width: 400px;
      max-width: 90%;
      overflow: hidden;
      position: relative;
      font-family: "Montserrat", sans-serif;
    }

    .form-section {
      background-color: white;
      width: 100%;
      padding: 20px 0;
      transition: transform 0.6s ease-in-out;
      background-color: white;
      font-family: "Montserrat", sans-serif;
    }

    .form-title {
      text-align: center;
      margin-bottom: 20px;
      color: #386d2d;
      font-weight: 600;
    }

    .toggle-button {
      text-align: center;
      margin-top: 20px;
    }

    .form-label {
      color: #386d2d;
      font-weight: bold;
    }

    .btn-primary {
      background-color: #84c677;
      border-color: beige;
      width: 100%;
      margin-top: 10px;
    }

    .btn-primary:hover {
      background-color: #386d2d;
      border-color: #84c677;
    }

    button:hover {
      background: white;
    }

    .sign-up {
      height: 460px;
      background: #386d2d;
      border-radius: 60% / 10%;
      transform: translate(-180px);
      transition: .8s ease-in-out;
    }

    .sign-up-label {
      color: #386d2d;
      font-size: 14px;
      text-align: center;
    }

    .login-info {
      margin-bottom: 20px;
      color: #386d2d;
      font-weight: 600;
      text-align: center;
    }

    .form-title {
      text-align: center;
      margin-bottom: 20px;
      color: #386d2d;
      font-weight: 600;
      border-bottom: 2px solid #386d2d;
      padding-bottom: 8px;
      display: inline-block;
      width: 100%;
    }

    #login-info p:first-child {
      border-bottom: none;
      padding-bottom: 0;
      margin-bottom: 10px;
      display: inline-block;
      width: 100%;
    }
  </style>
</head>

<body>
  <div class="form-container">
    <div class="form-section login-form active">
      <h1 class="form-title">Selamat Datang</h1>
      <div id="login-info">
        <p>Silahkan login dahulu sebelum masuk ke </p>
        <p style="text-align: center; font-weight: bold; color: #386d2d;"> ZERO WASTE </p>
      </div>
      <form action="login.php" method="post">
        <div class="mb-3">
          <label for="Username" class="form-label">Username</label><br>
          <input type="text" class="form-control" name="Username" placeholder="Masukkan Username" required autofocus>
        </div>
        <br>
        <div class="mb-3">
          <label for="Password" class="form-label">Password</label>
          <input type="password" class="form-control" name="Password" placeholder="Masukkan Password" required>
        </div><br>
        <button type="submit" name="btnLogin" class="btn btn-primary">Login</button>
        <br><br>
        <div class="sign-up-label">
          <p>Belum memiliki akun? <a href="registrasi.php" class="link-danger link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Sign Up</a></p>
        </div>
      </form>
    </div>
  </div>
</body>

</html>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>