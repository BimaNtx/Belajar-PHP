<?php
    $warna = ["merah", "biru", "pink", "ungu", "biru", "merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru"];

    $jumlah_merah = 0;
    foreach ($warna as $key => $value) {
      // echo "Warna saat ini ada di indeks $key dan berwarna $value <br>";
      if ($value == "merah") {
        $jumlah_merah++;
    } echo "Warna saat ini ada di indeks $key dan berwarna $value <br>";
    }echo "Jumlah warna merah di array adalah $jumlah_merah <br>";
?>