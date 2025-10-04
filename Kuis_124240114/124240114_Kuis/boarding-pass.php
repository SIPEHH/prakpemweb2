<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">
</head>

<body style="background: radial-gradient(#a1c2ff, #fad0c4);">

<?php 
    $tknama = $_POST["nama"];
    $email = $_POST["email"];
    $kelas = $_POST["kelas"];
    $dari = $_POST["asal"];
    $kelas = $_POST["tujuan"];
    $penumpang = $_POST["penumpang"];
?>

<div class="card">
  <h5 class="card-header">Boarding Pass</h5>
  <div class="card-body">
    <h5 class="card-title">Special title treatment</h5>
    <table border="1" cellpadding="10">
        <tr>
            <td>Nama: <?php echo $tknama ?> </td>
            <td>Kelas: <?php echo $kelas ?></td>
        </tr>
        <tr>
            <td rowspan="2">Email: <?php echo $email ?> </td>
            <td>Dari: <?php echo $asal ?></td>
        </tr>
        <tr>
            <td>Tujuan: <?php echo $tujuan ?> </td>
        </tr>
        <tr>
            <td>Penumpang: <?php echo $penumpang ?></td>
            <td>Harga per Tiket:</td>
        </tr>
        <tr>
            <td rowspan="3">Fasilitas: <?php foreach($_POST['fasilitas'] as $fasilitas) {
                $fasilitas . "\n";
            } ?></td>
            <td>Total Harga:</td>
        </tr>
        <tr>
            <td>Diskon 30%: </td>
        </tr>

        <tr>
            <td>Total Bayar: </td>

        </tr>
    </table>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>

    

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>

</body>

</html>