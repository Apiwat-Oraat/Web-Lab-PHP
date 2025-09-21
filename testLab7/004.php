<?php
require_once "db_Empolyees.php";

$db = new db_Empolyees('employees', 'Admin_pipo', 'TrhWY0r_KXVSvAD-');
$editMode = false;
$editUser = [
  'employee_id' => '',
  'first_name' => '',
  'last_name' => '',
  'birth_date' => '',
  'email' => '',
  'phone_number' => ''
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['create'])) {
    $db->insert([
      "first_name" => $_POST['first_name'],
      "last_name" => $_POST['last_name'],
      "birth_date" => $_POST['birth_date'],
      "email" => $_POST['email'],
      "phone_number" => $_POST['phone_number']
    ]);
    header("Location: 004.php");
    exit;
  } elseif (isset($_POST['update'])) {
    $db->update([
      "first_name" => $_POST['first_name'],
      "last_name" => $_POST['last_name'],
      "birth_date" => $_POST['birth_date'],
      "email" => $_POST['email'],
      "phone_number" => $_POST['phone_number']
    ], ["employee_id" => $_POST['employee_id']]);
    header("Location: 004.php");
    exit;
  } elseif (isset($_POST['delete'])) {
    $db->delete(["employee_id" => $_POST['employee_id']]);
    header("Location: 004.php");
    exit;
  }
}

// ✅ ตรวจสอบการแก้ไขด้วย GET
if (isset($_GET['edit'])) {
  $userId = $_GET['edit'];
  $results = $db->select(["employee_id" => $userId]);
  if (!empty($results)) {
    $editMode = true;
    $editUser = $results[0];
  }
}

// ✅ ดึงข้อมูลพนักงานทั้งหมด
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
<div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px; ">

    <div>
      <h2><?= $editMode ? 'Edit User' : 'Create User'; ?></h2>
      <form action="" method="post">
        <label>ID:</label>
        <input type="text" name="employee_id"
          value="<?= htmlspecialchars($editUser['employee_id']) ?>"
          <?= $editMode ? 'readonly' : '' ?> enddeclare><br><br>

        <label>Name:</label>
        <input type="text" name="first_name"
          value="<?= htmlspecialchars($editUser['first_name']) ?>"><br><br>

        <label>Surname:</label>
        <input type="text" name="last_name"
          value="<?= htmlspecialchars($editUser['last_name']) ?>"><br><br>

        <label>Birth Date:</label>
        <input type="date" name="birth_date"
          value="<?= htmlspecialchars($editUser['birth_date']) ?>"><br><br>

        <label>Email:</label>
        <input type="email" name="email"
          value="<?= htmlspecialchars($editUser['email']) ?>"><br><br>

        <label>Phone Number:</label>
        <input type="tel" name="phone_number"
          value="<?= htmlspecialchars($editUser['phone_number']) ?>"><br><br>

        <?php if ($editMode): ?>
          <button type="submit" name="update" onclick="return confirm('Update this user?')">Update</button>
          <a href="004.php">Cancel</a>
        <?php else: ?>
          <button type="submit" name="create">Create</button>
        <?php endif; ?>
      </form>

    </div>
    <div>
      <h2>Employee List</h2>
      <table border="1" cellpadding="8" cellspacing="0" width="100%" height="50%">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Surname</th>
          <th>Birth Date</th>
          <th>Email</th>
          <th>Phone Number</th>
          <th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><?= htmlspecialchars($user['employee_id']) ?></td>
            <td><?= htmlspecialchars($user['first_name']) ?></td>
            <td><?= htmlspecialchars($user['last_name']) ?></td>
            <td><?= htmlspecialchars($user['birth_date']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['phone_number']) ?></td>
            <td>
              <a href="?edit=<?= $user['employee_id'] ?>">Edit</a>
              <form action="" method="post" style="display:inline">
                <input type="hidden" name="employee_id" value="<?= htmlspecialchars($user['employee_id']) ?>">
                <button type="submit" name="delete"
                  onclick="return confirm('Delete this user?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <hr>

</body>

</html>