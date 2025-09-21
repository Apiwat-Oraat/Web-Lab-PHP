<?php
class db_Empolyees
{
  private $pdo = null;
  private $table = "employees_info";

  public function __construct($dbname , $username, $password)
  {
    $dsn = "mysql:host=localhost;dbname=$dbname;charset=utf8";

    try {
      $this->pdo = new PDO($dsn, $username, $password);
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  //เมื่อเกิด error เช่น SQL ผิดพลาด จะ โยน exception (PDOException) ออกมา ทำให้สามารถตรวจจับ error ได้ใน catch ด้านล่าง

      // echo "Connect Successed<br>";
    } catch (PDOException $e) {
      die("Database connection failed:" . $e->getMessage());  //ถ้าเกิด error จะแสดงข้อความและหยุดการทํางานทันที่ die()
    }
  }

  // insert
  public function insert($array)
  {
    $cols = implode(",", array_keys($array));  //เอา (keys) ของ $array มาเรียงต่อกันเป็นสตริง คั่นด้วยเครื่องหมายจุลภาค (,) จะได้ $cols = "name,email"
    $placeholders = ":" . implode(",:", array_keys($array));
    $sql = "INSERT INTO {$this->table} ($cols) VALUES($placeholders)";    //$sql = "INSERT INTO users (name, email, age) VALUES (:name, :email, :age)";
    echo $sql . "<br>";
    $stmt = $this->pdo->prepare($sql);  //คือขั้นตอนที่เตรียมคําสั่ง SQL

    try {
      $stmt->execute($array); 
        //คือ ขั้นตอนที่นำค่าจริงใน $array มาแทน placeholder เช่น :name, :email, :age ที่อยู่ใน $sql
      echo "Insert Successed<br>";
    } catch (PDOException $e) {
      die("Insert failed: " . $e->getMessage());
    }
  }

  // update
  public function update($data, $where)
  {
    //ส่วน setPart จะสร้างสตริงที่ใช้ในส่วน SET ของคำสั่ง SQL เช่น name = :name, age = :age
    $setPart = "";
    foreach ($data as $key => $value) {
      $setPart .= "$key = :$key,";  //ในแต่ละรอบของการวนลูป จะมีการนำสตริงมาต่อท้าย $setPart  name = :name,age = :age,
    }
    $setPart = rtrim($setPart, ",");  //ตัดเครื่องหมายจุลภาค (,) ท้ายสุดออก ด้วย rtrim()  $setPart  name = :name,age = :age


    //ส่วน wherePart จะสร้างสตริงที่ใช้ในส่วน WHERE ของคำสั่ง SQL เช่น id = :id
    $wherePart = "";
    foreach ($where as $key => $value) {
      $wherePart .= "$key = :where_$key AND ";  //ในแต่ละรอบของการวนลูป จะมีการนำสตริงมาต่อท้าย $wherePart  id = :where_id AND name = :where_name AND
    }
    $wherePart = rtrim($wherePart, "AND "); //ตัดคำว่า AND ท้ายสุดออก ด้วย rtrim()  $wherePart  id = :where_id AND name = :where_name

    $sql = "UPDATE {$this->table} SET $setPart WHERE $wherePart";
    $stmt = $this->pdo->prepare($sql); //เตรียมคำสั่ง SQL

    $params = $data;
    foreach ($where as $key => $value) {
      $params["where_$key"] = $value;
    }

    try {
      $stmt->execute($params);
      echo "Update Successed<br>";
    } catch (PDOException $e) {
      die("Update failed: " . $e->getMessage());
    }
  }

  public function delete($where){
    $wherePart = "";
    foreach ($where as $key => $value) {
      $wherePart .= "$key = :$key AND";
    }
    $wherePart = rtrim($wherePart, "AND");

    $sql = "DELETE FROM {$this->table} WHERE $wherePart";
    $stmt = $this->pdo->prepare($sql);

    try{
      $stmt->execute($where);
      echo "Delete Successd<br>";
    }
    catch(PDOException $e){
      die("Delete failed: " . $e->getMessage());
    }
  }

  public function  select($where = []){
    $sql = "SELECT * FROM {$this->table}";
    $params = [];

    if (!empty($where)) {
      $wherePart = "";
      foreach ($where as $key => $value) {
        $wherePart .= "$key =:$key AND";
      }
      $wherePart = rtrim($wherePart, "AND");
      $sql .= " WHERE $wherePart";
      $params = $where; 
    }
    $stmt = $this->pdo->prepare($sql);

    try {
      $stmt->execute($params);
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
      return $results;
    } catch (PDOException $e){
      die("Select failed: " . $e->getMessage());
      return [];
    }
  }
}
