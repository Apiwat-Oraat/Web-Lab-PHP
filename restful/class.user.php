<?php 
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function respond($status, $data){
        http_response_code($status);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($data);
        exit;
    }

    public function getAllUser(){
        $stmt = $this->conn->query("SELECT * FROM user ORDER BY id DESC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->respond(200, $users);
    }

    public function getUserByID($id){
        $id = (int)$id; // ป้องกัน SQL Injection
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$user){
            $this->respond(404, ["message" => "User not found"]);
        }
        $this->respond(200, $user);
    }

    public function addusers($data){
      $name = $data['name'];
      $password = $data['password'];
      $createdata = "";

      $stmt = $this->conn->prepare(
      "INSERT INTO user(name, password ,createdata) VALUES(:name, :password, NOW())"
      );
      $stmt->bindParam(':name', $name, PDO::PARAM_STR);
      $stmt->bindParam(':password', $password, PDO::PARAM_STR);
      $result = $stmt->execute();
      return ($result? true : false);
    }


    public function updateUser($id, $data){
      $stmt = $this->conn->prepare(
        "UPDATE user SET name = :name,
        password = :password
        WHERE id = :id"
      );

      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->bindParam(':name', $data['name'], PDO::PARAM_STR);
      $stmt->bindParam(':password', $data['password'], PDO::PARAM_STR);
      $result = $stmt->execute();
      return($result? true : false);
    }

    public function deleteUser($id){
      $stmt = $this->conn->prepare('DELETE FROM user WHERE id=:id');
      $stmt->bindParam(':id',$id,PDO::PARAM_INT);
      $result = $stmt->execute();
      return ($result? true : false);
    }
}
?>
