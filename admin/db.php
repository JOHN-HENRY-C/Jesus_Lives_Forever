<?php
   //$conn = mysqli_connect("localhost","webin98g_bell","wk_)diC_C4uM");
   $conn = mysqli_connect("localhost","root","");
   
   if (mysqli_connect_errno($conn)){
      echo "Failed to connect to MySQL: " . mysqli_connect_error();
   }
   
   mysqli_select_db($conn,"scripture-union");
   //mysqli_select_db($conn,"webin98g_scripture");
   mysqli_set_charset($conn, "utf8mb4");
?>
