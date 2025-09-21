<pre>
<?php
function calGrade($score)
{
  if ($score >= 90) return "A";
  elseif ($score >= 85) return "B+";
  elseif ($score >= 80) return "B";
  elseif ($score >= 75) return "C+";
  elseif ($score >= 70) return "C";
  elseif ($score >= 65) return "D+";
  elseif ($score >= 60) return "D";
  else return "F";
}

$filename = "Book2.csv";
$file = fopen($filename, "r");
$allData = array();

if ($file) {
  while (($line = fgets($file)) !== false) {
    $lineData = explode(",", trim($line));
    $allData[] = $lineData;
  }
  fclose($file);
  print_r($allData[0]);
  echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";

  // หัวตาราง
  if (count($allData) > 0) {
    echo "<thead><tr style='background-color: #f29a9aff;'>";
    foreach ($allData[0] as $header) {
      echo "<th>" . $header . "</th>";
    }
    echo "<th>Grade</th>"; // เพิ่มหัวคอลัมน์ Grade
    echo "</tr></thead>";
  }

  // ข้อมูล
  echo "<tbody>";
  $val1;
  $val2;
  $val3;
  for ($i = 1; $i < count($allData); $i++) {
    echo "<tr>";
    foreach ($allData[$i] as $cell) {
      echo "<td>" . $cell . "</td>";
      $val1 = $allData[$i][2];
      $val2 = $allData[$i][3];
      $val3 = $allData[$i][4];
    }
    // echo "<td>" . $val1 . "</td>";
    // echo "<td>" . $val2 . "</td>";
    // echo "<td>" . $val3 . "</td>";
    // คำนวณเกรด
    $score = intval($val1) + intval($val2) + intval($val3);
    $val1 + $val2 + $val3;


    $grade = calGrade($score);

    echo "<td>$grade</td>";
    echo "</tr>";
  }
  echo "</tbody>";
  echo "</table>";
} else {
  echo "ไม่พบไฟล์";
}
?>
</pre>