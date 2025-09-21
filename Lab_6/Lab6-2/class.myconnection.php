<?php 
  class MyConnection {
    private $pdo;
    private $dsn_mysql = "mysql:host=localhost;dbname=user;charset=utf8";
    private $dsn_sqlite = "sqlite:my_sqlite.db";
    private $user = "s1234";
    private $password = "OpYK_GM!4ZF6MYu8";

    public function __construct($db){
      try{
        switch($db){
          case "mysql":
            $this->pdo =new PDO($this->dsn_mysql,
            $this->user,$this->password);
            echo "connect to <b>mysql</b><br>";
            break;

              case "sqlite":
        $this->pdo = new PDO($this->dsn_sqlite);
        echo "connect to <b>sqlite</b><br>";
        break;
        default:echo "No database connecting";
        }
        
      }
      catch(PDOException $e){
       die("Connection failed: " . $e->getMessage());
    
      }
    }
    public function getConnect(){
      return $this->pdo;
    }
  }
?>