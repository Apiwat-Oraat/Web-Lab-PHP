<?php 
  class Mysql implements DbConnection{
    private $pdo;
    private static $instance = null;
    private $dsn_mysql = "mysql:host=localhost;dbname=user;charset=utf8";
    private $user = "s1234";
    private $password ="OpYK_GM!4ZF6MYu8";

    public function connect(){
      try{
        $this->pdo =new PDO(
          $this->dsn_mysql,
          $this->user,
          $this->password
        );
        echo "MySQL Connected.<br>";
      }
      catch(PDOException $e){
        die("Cound not connection to database because: " . $e->getMessage());
      }
      return $this->pdo;
    }
    public static function getInstance(){
      if (self::$instance == null) {
        self::$instance = new Mysql();
      return self::$instance;
        # code...
      }
    }
  }
?>



