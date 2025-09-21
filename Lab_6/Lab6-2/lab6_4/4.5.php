<?php 
  include "Dbconnect.php";
  include "class.mysql.php";

  try{
    if (!isset($_GET['id']) || !isset($_GET['name']) || !isset($_GET['pass'])) {
      throw new Exception("Missing required parameters: 'name' and 'pass'");
    }
    $pdo =Mysql::getInstance()->connect();

    $sql = "UPDATE user SET name = :name, pass = :pass WHERE id = :id";
    $id = (int)$_GET['id'];
    $name = htmlspecialchars(trim($_GET['name']));
    $pass = htmlspecialchars(trim($_GET['name']));
    $query = $pdo->prepare($sql);
    $query->execute(
      array(
        ':id' => $id,
        ':name' => $name,
        ':pass' => $pass
      )
      );
    echo "updata User with ID $id successfully";
  }catch (PDOException $e){
    echo "Database error:".$e->getMessage();
  }catch (Exception $e){
    echo $e->getMessage();
  }
?>