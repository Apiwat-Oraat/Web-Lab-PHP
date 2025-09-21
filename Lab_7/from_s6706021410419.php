<?php
require_once "lab7_002.php";
$db = new database('customer', 'Admin_Apiwat', '4n*jR!)yuXLesg)S');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['create'])) {
    $db->insert([
      "name" => $_POST['name'],
      "password" => md5($_POST['password']) // เข้ารหัสก่อนบันทึก
    ]);
  } elseif (isset($_POST['update'])) {
    $db->update(
      [
        "name" => $_POST['name'], 
        "password" => md5($_POST['password']) // เข้ารหัสก่อนอัปเดต
      ],
      ["id" => $_POST['id']]
    );
  } elseif (isset($_POST['delete'])) {
    $db->delete(["id" => $_POST['id']]);
  }
}




$users = $db->select();


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <h2>User Form</h2>
  <form action="Lab7_001.php" method="post">
    <label>ID</label>
    <input type="text" name="id" value="<?= isset($user['id']) ? $user['id'] : '' ?>"><br><br>

    <label>Username</label>
    <input type="text" name="name" value="<?= isset($user['name']) ? $user['name'] : '' ?>"><br><br>

    <label>Password</label>
    <input type="password" name="password" value="<?= isset($user['password']) ? $user['password'] : '' ?>"><br><br>

    <button type="submit" name="create">Create</button>
    <button type="submit" name="update">Update</button>
    <button type="submit" name="delete">Delete</button>
  </form>
  <hr>


  <hr>

  <h2>ALL Users</h2>
  <table border="1" cellpadding="8" cellspacing="0" width="50%">
    <tr bgcolor="lightblue" align="center">
      <th>ID</th>
      <th>Username</th>
      <th>Password</th>
    </tr>
    <?php foreach ($users as $user) { ?>
      <tr align="center">
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['password']) ?></td>
      </tr>
    <?php } ?>
  </table>
</body>

</html>