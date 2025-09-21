<?php 
  include 'class.myconnection1.php';
  echo "Hello PDO.<br>";
  $myConnection = new MyConnection1("mysql");
  $pdo = $myConnection->getConnect();
?>