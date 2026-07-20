<?php
  $warna = ["merah", "biru", "pink", "ungu", "biru", "merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru","merah", "biru", "pink", "ungu", "biru",];
  $jumlah = 0;

  for($i = 0; $i < count($warna); $i++) {
    if($warna[$i] == "biru") {
        $jumlah++;  
  }}
   echo "Jumlah warna biru adalah $jumlah"
?>