<?php
  $tujuan = "Malang";
  $harga = 100000;
  $diskon = 20000;

  if($tujuan == "Malang" || $tujuan == "Surabaya"){
    $harga = $harga - $diskon;
    echo "Harga yang harus dibayar ", $harga;
  } else {
    echo "Harya yang harus dibayar ", $harga;
  }


  $ukuran = "XL";
  $warna = "white";
  $harga = 150000;

  if ($warna == "white" && $ukuran == "XL") {
    $biaya_tambahan = 10000;
    $harga = $harga + $biaya_tambahan;
    echo "Harga yang harus anda bayat yaitu ", $harga;
  } else {
    echo "Harga yang harus bayar yaitu ", $harga;
  }
?>
