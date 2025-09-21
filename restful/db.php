<?php 
  class DB{
    private $dsn = "mysql:host=localhost;dbname=customer;charset=utf8";
    private $user = "s1234";
    private $pass = "OpYK_GM!4ZF6MYu8";
    private $conn;


    public function connect(){
      try{
        $this->conn = new PDO(
          $this->dsn,
          $this->user,
          $this->pass
        );
        $this->conn->setAttribute(
          PDO::ATTR_ERRMODE,
          PDO::ERRMODE_EXCEPTION
        );
        // echo "Connect Successed<br>";
        return $this->conn;
      }catch(PDOException $e){
        echo "Connection failed: " . $e->getMessage();
        return null;
      }
    }

  }

  // $db = new DB();
  // $db->connect();
?>