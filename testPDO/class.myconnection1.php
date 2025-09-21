<?php 
  class MyConnection1 {
    private $pdo;
    private $dsn_mysql = "mysql:host=localhost;dbname=user;charset=utf8";
    private $dsn_sqlite = "sqlite:my_sqlite.db";
    private $user = "s1234";
    private $password = "OpYK_GM!4ZF6MYu8";

    public function __construct($db)
    {
      try{
        switch($db) {
          case "mysql":
            $this->pdo= new PDO(
              $this->dsn_mysql,
              $this->user,
              $this->password
            );
            echo "connected to <b>mysql</b><br>";
            break;
          case "sqlite":
            $this->pdo = new PDO(
              $this->dsn_sqlite
            );
            echo "connected to <b>sqlite</b><br>";
            break;
          default : echo "No database connection";
        }
      } catch (PDOException $e){
        die("Could not connect to database because:" .$e->getMessage());
      }
    }

    public function getConnect(){
      return $this->pdo;
    }
  }
?>