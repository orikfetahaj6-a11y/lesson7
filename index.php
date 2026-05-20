<?php

  $host = "localhost";
  $user = "root";
  $pass = "";

  try{
    $conn = new PDO("mysql:host=$host",$user,$pass);
    echo "Connected";
  }catch(Excpetion $e){
    echo "Not connected";
  }


?>