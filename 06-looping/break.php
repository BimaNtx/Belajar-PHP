<?php
  $stok_barang = ["Gula", "Garam", "Biji Kopi", "Susu", "Teh", "Sedotan"];
  $barang_dicari = "Biji Kopi";

  echo "<h3>=== Mulai Mencari Barang ===</h3>";

  foreach ($stok_barang as $index => $barang) {
      $urutan = $index + 1;
      echo "Mengecek rak ke-$urutan: $barang <br>";

      if ($barang == $barang_dicari) {
          echo "<strong>>> Mantap! $barang_dicari ditemukan di rak ke-$urutan. <<</strong> <br>";
          break; 
      }
  }

  echo "<br>Pencarian selesai.";
?>