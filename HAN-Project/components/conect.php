<?php
  
  $host = "localhost";
  $root = "root";
  $pass = "";
  $db= "course_db";
  
  
 
try {
   $conn=new PDO("mysql:host=$host; dbname=$db;",$root,$pass);
   // Set the PDO error mode to exception
   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   echo "Connected successfully"; 
}
catch(PDOException $e) {
   echo "Connection failed: " . $e->getMessage();
}


   function create_unique_id(){
      $str='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
      $rand = array();
      $length = strlen($str) - 1;
      for($i = 0; $i<20; $i++){
         $n = mt_rand(0, $length);
         $rand[] = $str[$n];
      }
      return implode($rand);
   }


?>
