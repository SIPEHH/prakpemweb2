<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="stylebooking.css">
</head>

<body style="background: radial-gradient(#a1c2ff, #fad0c4);">

<div class="container justifiy-content-center" style="margin-top: 50px; margin-bottom: 100px; max-width:600px; background-color: bisque; ">
<div class="col-md-3 col-lg-5" style="top: 100px; margin-bottom: 100px; max-width:600px;">
        <h4 class="mb-3">Pemesanan Tiket</h4>

        <form action="boarding-pass.php" method="POST"> 
            <!-- kak disini saya sudah ngga tau kenapa data nya tidak terkirim -->

          <div class="row g-3">
            <div class="col-sm-6">
              <label for="firstName" class="form-label">Nama Lengkap:</label>
              <input type="text" class="form-control" id="firstName" placeholder="Sesuai dengan KTP" name="Nama" required>
            </div>

            <div class="col-12">
              <label for="email" class="form-label">Email <span class="text-body-secondary">(Optional)</span></label>
              <input type="email" class="form-control" id="email" placeholder="you@example.com" name="email" required>
              <div class="invalid-feedback">
                Please enter a valid email address for shipping updates.
              </div>
            </div>

            <div class="col-md-4">
              <label for="Ke" class="form-label">Pilih Kelas Penerbangan:</label>
              <select class="form-select" id="state" name="kelas" required>
                <option value="Economy">Economy</option>
                <option value="Premium-Economy">Premium-Economy</option>
                <option value="Business">Business</option>
              </select>
            </div>

            <div class="col-sm-6">
              <label for="lastName" class="form-label">Last Maskapai:</label> <br>
              <input type="radio" name="maskapai"> Singapore Airlaines <br>
              <input type="radio" name="maskapai"> Garuda Indonesia <br>
              <input type="radio" name="maskapai"> Chatay Pasific
            </div>

            <div class="col-md-5">
              <label for="Dari" class="form-label">Pilih Dari:</label>
              <select class="form-select" id="country" required name="asal">
                <option value="CGK">Jakarta</option>
                <option value="YIA">Yogyakarta</option>
                <option value="PKU">Pekanbaru</option>
              </select>
            </div>

            <div class="col-md-4">
              <label for="Ke" class="form-label">Pilih ke:</label>
              <select class="form-select" id="state" required name="tujuan">
                <option value="AKL">Auckland</option>
                <option value="ICN">Seoul</option>
                <option value="LAX">Los Angeles</option>
              </select>
            </div>
          </div>

          <hr class="my-4">

           <label for="fasilitas">Fasilititas Tambahan:</label> <br>
           <input type="checkbox" name="fasilitas[]" value="Makanan"> Makanan <br>
           <input type="checkbox" name="fasilitas[]" value="Bagasi Tambahan"> Bagasi Tambahan <br>
           <input type="checkbox" name="fasilitas[]" value="Asuransi Perjalanan"> Asuransi Perjalanan <br>

          <hr class="my-4">

            <div>
                <div class="col-md-3">
                <label for="penumpang">Penumpang:</label>
                <input type="number" class="form-control" name="penumpang" required>
                </div>
            </div>
            <br>
            <button type="submit" class="btn btn-primary">Continue to checkout</button>
          <!-- <a class="w-100 btn btn-primary btn-lg" href="boarding-pass.php">Continue to checkout</a> -->
        </form>
      </div>
</div>

    
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    

</body>

</html>