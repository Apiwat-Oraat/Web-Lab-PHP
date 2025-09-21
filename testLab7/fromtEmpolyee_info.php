<?php
require_once "db_Empolyees.php";
$db = new db_Empolyees('employees', 'Admin_pipo', 'TrhWY0r_KXVSvAD-');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['submit'])) {
    $db->insert([
      "first_name" => $_POST['first_name'],
      "last_name" => $_POST['last_name'],
      "birth_date" => $_POST['birth_date'],
      "email" => $_POST['email'],
      "phone_number" => $_POST['phone_number']
    ]);
  } elseif (isset($_POST['update'])) {
    $db->update(
      [
        "first_name" => $_POST['first_name'],
        "last_name" => $_POST['last_name'],
        "birth_date" => $_POST['birth_date'],
        "email" => $_POST['email'],
        "phone_number" => $_POST['phone_number']
      ],
      ["employee_id" => $_POST['employee_id']]
    );
  } elseif (isset($_POST['delete'])) {
    $db->delete(["employee_id" => $_POST['employee_id']]);
  }
}
$employeeData = $db->select();
//test insert
// $db->insert([
//   "first_name" => "pipoo",
//   "last_name" => "test",
//   "birth_date" => "2000-01-19",
//   "email" => "pipoo@eeee.com",
//   "phone_number" => "123456789"
// ]);
// --------------------------------


//test update
// $db->update([
//   "first_name" => "test",
//   "last_name" => "test",
//   "birth_date" => "2000-01-01",
//   "email" => "pipoo@pipoo.com"
// ],
// [
//   "employee_id" => 1
// ]);
// --------------------------------

// test Delete 
//  $db->delete([
//   "employee_id" => 1
//  ])


// testselect
// $where = [
//     'last_name' => 'test'
// ];
// $results = $db->select($where);
// var_dump($results);


// test select without where
// $results = $db->select([
//   "employee_id" => 4

// ]);
// var_dump($results);
// --------------------------------

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <title>Employee Form</title>
    <style>
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      
      }

      body {
        font-family: Arial, sans-serif;
        background-color: #f7f9fc;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
      }

      .form-container {
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.08);
        width: 450px;
        
      }

      h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #0faaf8ff;
      }

      label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
        font-size: 14px;
      }

      input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color 0.2s;
      }

      input[type="text"]:focus {
        border-color: #0faaf8ff;
        outline: none;
      }

      .form-group {
        margin-bottom: 15px;
      }

      button {
        width: 100%;
        padding: 10px;
        background: #0faaf8ff;
        border: none;
        border-radius: 6px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.2s;
      }

      button:hover {
        background: #0faaf8ff;
      }

      .container{
        display: flex;
        flex-direction: row ;
        margin-top: 35px;
        
      }

      .table-container {
        margin-left: 20px;
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.08);
        width: 100%;
      }

      button {
        margin-top: 10px;
        width: 100%;
        padding: 10px;
        background: #0faaf8ff;
        border: none;
        border-radius: 6px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.2s;
      }
    </style>
  </head>

  <body>
    <div class="container">
      <div class="form-container">
        <h2>Employee Form</h2>
        <form action="" method="post">
          <div class="form-group">
            <label>Employee ID</label>
            <input type="text" name="employee_id" value="<?= isset($employeeData['employee_id']) ? $employeeData['employee_id'] : '' ?>">
          </div>
          <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?= isset($employeeData['first_name']) ? $employeeData['first_name'] : '' ?>">
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?= isset($employeeData['last_name']) ? $employeeData['last_name'] : '' ?>">
          </div>
          <div class="form-group">
            <label>Birth Date
            <input type="text" name="birth_date" value="<?= isset($employeeData['birth_date']) ? $employeeData['birth_date'] : '' ?>">
            </label>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" value="<?= isset($employeeData['email']) ? $employeeData['email'] : '' ?>">
          </div>
          <div class="form-group">
            <label>Phone Number
            <input type="text" name="phone_number" value="<?= isset($employeeData['phone_number']) ? $employeeData['phone_number'] : '' ?>">
            </label>
          </div>
          <button type="submit" name="submit">Submit</button>
          <button type="submit" name="delete">Delete</button>
          <button type="submit" name="update">Update</button>
        </form>
      </div>


      <div class="table-container">
        <h2 align="center">Employee Data</h2>
        <table border="1" cellpadding="8" cellspacing="0" width="100%" align="center">
          <tr bgcolor="#0faaf8ff;" align="center">
            <th>Employee ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Birth Date</th>
            <th>Email</th>
            <th>Phon Number</th>
          </tr>
          <?php foreach ($employeeData as $employeeData) { ?>
            <tr align="center">
              <td><?= htmlspecialchars($employeeData['employee_id']) ?></td>
              <td><?= htmlspecialchars($employeeData['first_name']) ?></td>
              <td><?= htmlspecialchars($employeeData['last_name']) ?></td>
              <td><?= htmlspecialchars($employeeData['birth_date']) ?></td>
              <td><?= htmlspecialchars($employeeData['email']) ?></td>
              <td><?= htmlspecialchars($employeeData['phone_number']) ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    </div>


  </body>

  </html>