<?php 
  include "Dbconnect.php";
  include "class.mysql.php";

  $pdo = Mysql::getInstance()->connect();
  $sql ="SELECT * FROM user";
  if ($result = $pdo->query($sql)) {
    $row = $result->fetch(PDO::FETCH_NUM);
    echo "PDO::FETCH_NUM<br>";
    print_r($row);
    echo "<br>";
    echo "[0]=>".$row[0].":[1]=>".$row[1]. "<hr>";

    $row = $result->fetch(PDO::FETCH_ASSOC);
    echo "PDO::FETCH_ASSOC<br>";
    print_r($row);
    echo"<br>";
  }
?>