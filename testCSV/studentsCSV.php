<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <Style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 20px;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 20px;
    }

    th,
    td {
      border: 1px solid black;
      padding: 8px;
      text-align: center;
    }

    caption {
      font-weight: bold;
      margin-bottom: 10px;
      font-size: 1.5em;
    }
  </Style>
</head>

<body>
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

</body>

</html>