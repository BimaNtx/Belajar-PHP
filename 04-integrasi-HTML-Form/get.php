<?php
  $nama = $_GET["nama"];
  $pesan = $_GET["pesan "];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Query GET</title>
</head>
<body>
    <form>
      <input type="teks" name="nama" placeholder="Inputkan Nama">
      <input type="text" name="pesan" placeholder="Tuliskan pesan Anda">
      <input type="submit">
    </form>

  <br>
  <h1>Selamat datang <?php echo $nama; ?></h1>
  <h2>Aku <?php echo $pesan;?> </h2>
  <p>Halo Guys, ikut aku yok, ikut aku</p>
</body>
</html>