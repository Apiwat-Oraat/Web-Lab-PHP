<?php

class Database {

    private $pdo = null;
    private $table = "user";
   


    public function __construct($dbname = "customer", $username = "s1234", $password = "OpYK_GM!4ZF6MYu8") {
        $dsn = "mysql:host=localhost;dbname=$dbname;charset=utf8";

        try {
            $this->pdo = new PDO($dsn, $username, $password);
            
            
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo "Connect Successed<br>";

        } catch (PDOException $e) {
            
    
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function insert($array){
    $cols = implode(",",array_keys($array));
    $placehoders = ":" . implode(",:",array_keys($array));
    $sql = "INSERT INTO {$this->table} ($cols) VALUES($placehoders)";
    echo $sql."<br>";
    $stmt = $this->pdo->prepare($sql);

    try{
      $stmt->execute($array);
      echo "Insert Successed<br>";
    }
    catch(PDOException $e){
      die("Insert failed: " . $e->getMessage());
    }
  }


  public function update($data, $where) {
    $setPart = "";
    foreach ($data as $key => $value) {
        $setPart .= "$key = :$key,";
    }
    $setPart = rtrim($setPart, ",");

    $wherePart = "";
    foreach ($where as $key => $value) {
        $wherePart .= "$key = :where_$key AND ";
    }
    $wherePart = rtrim($wherePart, "AND ");

    $sql = "UPDATE {$this->table} SET $setPart WHERE $wherePart";
    $stmt = $this->pdo->prepare($sql);

    $params = $data;
    foreach ($where as $key => $value) {
        $params["where_$key"] = $value;
    }

    try {
        $stmt->execute($params);
        echo "Update succeeded<br>";
    } catch (PDOException $e) {
        die("Update failed: " . $e->getMessage());
    }
}



  public function delete($where){
    $wherePart ="";
    foreach($where as $key => $value){
      $wherePart .= "$key =:$key AND";
    }
    $wherePart = rtrim($wherePart, "AND");

    $sql = "DELETE FROM {$this->table} WHERE $wherePart";
    $stmt = $this->pdo->prepare($sql);

    try{
      $stmt->execute($where);
      echo "Delete Successed<br>";
    }
    catch(PDOException $e){
      die("Delete failed: " . $e->getMessage());
    }
  }

  public function select($where=[]){
    $sql = "SELECT * FROM {$this->table}";
    $params = [];
    if(!empty($where)){
      $wherePart = "";
      foreach($where as $key => $value){
        $wherePart .= "$key =:$key AND";
      }
      $wherePart = rtrim($wherePart,"AND");
      $sql .= " WHERE $wherePart";
      $params = $where;
  }
  $stmt = $this->pdo->prepare($sql);
  try{
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $results;
  }catch(PDOException $e){
    die("Select failed: " . $e->getMessage());
    return [];
  }
}


}
  

// $db = new Database("customer", "s1234", "OpYK_GM!4ZF6MYu8");

//  $data=array(
//      "name" => "pipoo", "password" => "1234"
//     );

//     $db->insert($data);
  


?>