
  <?php 
  require_once "db.php";
  require_once "class.user.php";

  $DB = new DB();
  $db = $DB->connect();
  $usersOBJ = new User($db);
  $method = $_SERVER['REQUEST_METHOD'];
  $endpoint = $_SERVER['PATH_INFO'];

  header('Content-Type: application/json');

  // $controller->getuserByID(13);
  // $controller->getAlluser();
  // $controller->addusers(array("name" => "pipoo", "password" => "484484848"));

  switch ($method){
    case 'GET': if ($endpoint === '/user') {
      $users = $usersOBJ->getAllUser();
      echo json_encode($users);
    }elseif(preg_match('/^\/user\/(\d+)$/',$endpoint,$matches)){
      $userid = $matches[1];
      $user = $usersOBJ->getUserByID($userid);
      echo json_encode($user);
    }
    break;
    case 'POST': if ($endpoint === '/user') {
      $data = json_decode(file_get_contents("php://input"), true);
      $user = $usersOBJ->addusers($data);
      echo json_encode($user);
    }
    break;
    case 'PUT': if (preg_match('/^\/user\/(\d+)$/',$endpoint,$matches)){
      $userid = $matches[1];
      $data = json_decode(file_get_contents("php://input"), true);
      $user = $usersOBJ->updateUser($userid, $data);
      echo json_encode($user);
    }
    break;
    case 'DELETE': if (preg_match('/^\/user\/(\d+)$/',$endpoint,$matches)){
      $userid = $matches[1];
      $user = $usersOBJ->deleteUser($userid);
      echo json_encode($user);
    }
    break;
  }

?>

