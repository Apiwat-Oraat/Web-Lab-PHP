<?php 
  include "Dbconnect.php";
  include "class.mysql.php";
  $pdo = Mysql::getInstance()->connect();

  $pdo->exec("DROP TABLE IF EXISTS user");
  $pdo->exec("CREATE TABLE user" . "(id INTEGER PRIMARY KEY AUTO_INCREMENT,".
  "name VARCHAR(255),"."pass VARCHAR(255))");
  
  $insert = "insert into user(name,pass) values('pipoo','1234')";
  if ($pdo->query($insert)) {
    echo "insert complete";
    # code...
  }
  $sql = "select * from user";
  if ($result = $pdo->query($sql)) {
    foreach($result as $rs){
      echo $rs[0].$rs[1]."<br>";
    }
  }
?>