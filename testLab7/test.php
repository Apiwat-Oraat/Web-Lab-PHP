<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="header">
    <h1>Test Lab 7</h1>
    <p>Web Programming</p>
  </div>


  <div class="test">
    <div class="form-container">
      <div class="form">
        <form action="" method="post">
          <h2>Student Information</h2>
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
    </div>

    <div class="table-container">
      <?php
      $filename = "students.csv";
      $file = fopen($filename, "r");

      $lineone = true;
      ?>
      <table>
        <caption>Students</caption>
        <thead>
          <?php
          if ($file) {
            while (($line = fgets($file)) !== false) {
              $data = explode(",", $line);

              if ($lineone) {
                $lineone = false;
                foreach ($data as $key => $value) {
                  echo "<th>$value</th>";
                }
                echo "<th>Total</th>";
                echo "<th>Average</th>";
                echo "</thead>";
              } else {
                echo "<tbody>";
                foreach ($data as $key => $value) {
                  echo "<td>$value</td>";
                }
                $total = array_sum($data);
                $average = $total / count($data);
                echo "<td>$total</td>";
                echo "<td>$average</td>";
                echo "</tbody>";
              }
            }
          }
          ?>

      </table>

    </div>
  </div>


  
  <div class="footer">
    <h1>Footer</h1>
    <p>Web Programming</p>
  </div>
</body>

</html>