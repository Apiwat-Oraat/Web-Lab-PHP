<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <Style>
    
    th {
      border: 1px solid black;
      padding: 5px;
      background-color: #f2f2f2;
    }
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }
    table {
      border-collapse: collapse;
      width: 100%;
    }
    td {
      border: 1px solid black;
      padding: 5px;
      text-align: center;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
  </Style>
</head>

<body>
  <h1>CSV Data</h1>
  <table>
  <?php
  $filename = "Book3.csv";
  $file = fopen($filename, "r");

  $readline1 = true;

  if ($file) {
    # code...
    while (($line = fgets($file)) !== false) {
      $data = explode(",", $line);

      if ($readline1) {
        $readline1 = false;
        foreach ($data as $key => $value){
          echo "<th>$value</th>";
        }
        echo "<th>Total</th>";
        echo "<th>Grade</th>";
      }
      else {
        echo "<tr>";
        foreach ($data as $key => $value) {
          echo "<td>$value</td>";
        } 
        
        $total = $data[2] + $data[3] + $data[4];

        echo "<td>$total</td>";
        echo "<td>" . calgrade($total) . "</td>";
        echo "</tr>";
      }

    }
  }

  function calgrade($score) {
    if ($score >= 80) {
      return "A";
    } elseif ($score >= 75) {
      return "B+";
    } elseif ($score >= 70) {
      return "B";
    } elseif ($score >= 65) {
      return "C+";
    } elseif ($score >= 60) {
      return "C";
    } elseif ($score >= 55) {
      return "D+";
    } elseif ($score >= 50) {
      return "D";
    } else {
      return "F";
    }
  }
  ?>
  <br>
<!--   
  </table>
  <table border="1">
  <tr>
    <th>ชื่อ</th>
    <th>อายุ</th>
    <th>เพศ</th>
  </tr>
  <tr>
    <td colspan="2">สมชาย - รวม 2 คอลัมน์</td>
    <td>ชาย</td>
  </tr>
</table>

<br>
<table border="1">
  <tr>
    <th rowspan="2">ชื่อ</th>
    <th>วิชา</th>
    <th>คะแนน</th>
  </tr>
  <tr>
    <td>คณิตศาสตร์</td>
    <td>80</td>
  </tr>
  <tr>
    <td>สมชาย</td>
    <td>ภาษาอังกฤษ</td>
    <td>75</td>
  </tr>
</table>

<br>
<table border="1">
  <tr>
    <th rowspan="2" colspan="2">หัวตารางใหญ่</th>
    <th>ข้อมูล A</th>
  </tr>
  <tr>
    <th>ข้อมูล B</th>
  </tr>
</table> -->




</body>

</html>