  <?php 
    if (isset($_POST["upload"])) {
      // ambil mnama informasi file $_files
      $nama_file = $_FILES["foto"]["name"];
      $tmp_file = $_FILES["foto"]["tmp_name"];

      $folder = "../image/". $nama_file;

      if (!is_dir("../image")) {
        mkdir("../image", 0777, true);
      } 

      move_uploaded_file($tmp_file, $folder);
      echo "file berhasil di upload di " . $folder;
    }
  ?>

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload file</title>
  </head>
  <body>
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="nama" placeholder="Masukkan nama">
      <input type="text" name="umur" placeholder="Masukkan usia">

      <input type="file" name="foto">
      <button type="submit" name="upload">Upload</button>
    </form>
  </body>
  </html>