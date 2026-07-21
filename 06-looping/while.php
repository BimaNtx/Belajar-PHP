<?php
  $warna = ["merah", "biru", "pink", "ungu", "biru", "merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru"];

  $i = 0;
  $jumlah = 0;

  while($i < count($warna)) {
    if($warna[$i] == "merah") {
      $jumlah++;  
    }
    
    // Ini yang benar! $i harus ditambah 1 agar perulangan bisa maju dan akhirnya berhenti
    $i++;
  }
  
  // Jangan lupa titik koma di sini
  echo "Jumlah warna merah: $jumlah"; 
    

  // Latihan While
  $antrean_kopi = ["Kopi Hitam","Kopi Susu","Cappucino","Matcha Latte"];
  $index = 0;

  echo "<h3> Memproses antrean </h3>";

  while($index < count($antrean_kopi)) {
    $nomor_tampil = $index + 1;
    echo "Membuat pesanan #$nomor_tampil: " . $antrean_kopi[$index] ."<br>";
    $index++;
  }
  echo "<br> <strong> Semua pesanan selesai</strong><br>";

  //Do While
  
  $uang_terkumpul = 0;
  $target_tabungan = 50000;
  $nabung_perhari = 20000;
  $hari = 1;

  echo "Target Tabungan: 50.000 <br>";

  do {
    $uang_terkumpul += $nabung_perhari ;

    echo "hari ke $hari: nabung Rp$nabung_perhari. Total: $uang_terkumpul <br>";
    $hari++;
  } while ($uang_terkumpul < $target_tabungan);
  echo "Selamat tabungan Sudah Terkumpul"
?>      