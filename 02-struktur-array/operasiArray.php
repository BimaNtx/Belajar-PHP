<?php
  $tas = ["Laptop", "Mouse", "Tumbler", "Tepak"];
  $bekal = ["Nasi", "Lauk", "Sendok", "Tepak"];

  $persiapan = array_merge( $tas, $bekal ); // menggabung
  $persiapan2 = array_unique( $persiapan ); // tidak menduplikar
  $persiapan3 = array_diff( $tas, $bekal ); //hanya menmpilkna yang beda
  $persiapan4 = array_intersect( $tas, $bekal ); // mwnampilkkan yang sama 


  //array_push($tas, "kacamata"); //tambah 
  // array_pop($tas); //kurangi

  // echo implode(", ", $tas);
  // echo array_search("Laptop", $tas); 

  echo implode(", ", $persiapan4 );
  ?>