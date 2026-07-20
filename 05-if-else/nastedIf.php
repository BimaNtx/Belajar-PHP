<?php
  $umur = 19;
  $punya_ktp = false;

  if ($umur >= 17) {
    if ($punya_ktp == true) { 
      echo "Anda Boleh Masuk";
    } else {
      echo "Anda tidak boleh masuk";
    }
    } else {
      echo "Anda harus didampingi";
    }
?>