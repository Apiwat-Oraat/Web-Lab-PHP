<?php 
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['create'])) {
    $db->insert([
      "name" => $_POST['name'],
      "password" => $_POST['password']
    ]);
  } elseif (isset($_POST['update'])) {
    $db->update(
      ["name" => $_POST['name'], 
      "password" => $_POST['password']],
      ["id" => $_POST['id']]
    );
  } elseif (isset($_POST['delete'])) {
    $db->delete(["id" => $_POST['id']]);
  }
}


$users = $db->select();
?>